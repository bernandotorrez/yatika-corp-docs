<?php

namespace App\Services;

use App\Exceptions\MaxRolesExceededException;
use App\Exceptions\RoleInUseException;
use App\Exceptions\SystemRoleProtectionException;
use App\Models\Role;
use App\Models\User;
use App\Repositories\Interfaces\RoleRepositoryInterface;
use App\Services\Interfaces\RBACServiceInterface;
use App\ValueObjects\PermissionSet;
use InvalidArgumentException;

class RBACService implements RBACServiceInterface
{
    /**
     * Valid actions in the system.
     */
    public const VALID_ACTIONS = [
        'upload', 'view', 'download', 'approve', 'delete',
        'manage_roles', 'manage_companies', 'manage_master_data', 'view_audit_logs',
        'cross_subsidiary_view',
    ];

    /**
     * Maximum number of roles a user can have.
     */
    public const MAX_ROLES_PER_USER = 10;

    public function __construct(
        private readonly RoleRepositoryInterface $roleRepository
    ) {}

    /**
     * Check if a user has permission for an action on a resource (origin code).
     *
     * Uses union strategy: access granted if ANY assigned role permits the action.
     */
    public function checkPermission(User $user, string $action, ?string $originCode = null): bool
    {
        $permissionSet = $this->resolvePermissionSet($user);

        return $permissionSet->isAllowed($action, $originCode);
    }

    /**
     * Get all resolved permissions for a user.
     *
     * @return array<string, array<string>>
     */
    public function getUserPermissions(User $user): array
    {
        return $this->resolvePermissionSet($user)->toArray();
    }

    /**
     * Get the origin codes visible to a user based on their roles.
     *
     * Collects all origin codes from the 'view' permission across all roles.
     *
     * @return array<string>
     */
    public function getVisibleOriginCodes(User $user): array
    {
        $permissionSet = $this->resolvePermissionSet($user);

        return $permissionSet->getOriginCodesForAction('view');
    }

    /**
     * Resolve all permissions from all user roles into a single PermissionSet using union strategy.
     */
    private function resolvePermissionSet(User $user): PermissionSet
    {
        $roles = $this->roleRepository->findByUser($user->id);

        $permissionSet = new PermissionSet();

        foreach ($roles as $role) {
            $rolePermissions = $this->extractPermissionsFromRole($role);
            $permissionSet = $permissionSet->merge($rolePermissions);
        }

        return $permissionSet;
    }

    /**
     * Extract permissions from a role's JSON permissions field into a PermissionSet.
     * Handles both array-of-origin-codes format and boolean true/false format.
     */
    private function extractPermissionsFromRole(Role $role): PermissionSet
    {
        $permissions = $role->permissions ?? [];
        $normalized = [];

        foreach (self::VALID_ACTIONS as $action) {
            if (!isset($permissions[$action])) {
                continue;
            }

            $value = $permissions[$action];

            if (is_array($value) && !empty($value)) {
                // Standard format: array of origin codes
                $normalized[$action] = $value;
            } elseif ($value === true) {
                // Boolean true means globally allowed (wildcard)
                $normalized[$action] = ['*'];
            }
            // false or empty array = no permission, skip
        }

        return new PermissionSet($normalized);
    }

    /**
     * Check if assigning another role to a user would exceed the maximum.
     */
    public function canAssignRole(User $user): bool
    {
        $currentRoleCount = $this->roleRepository->findByUser($user->id)->count();

        return $currentRoleCount < self::MAX_ROLES_PER_USER;
    }

    /**
     * Check if a role is a system-defined admin role.
     */
    public function isSystemRole(Role $role): bool
    {
        return $role->is_system === true;
    }

    /**
     * Validate that a system admin role cannot be deleted.
     */
    public function canDeleteRole(Role $role): bool
    {
        if ($this->isSystemRole($role)) {
            return false;
        }

        return !$this->roleRepository->hasAssignedUsers($role->id);
    }

    /**
     * Validate that a system admin role's permissions cannot be reduced.
     *
     * @param array<string, array<string>> $newPermissions
     */
    public function canUpdateRolePermissions(Role $role, array $newPermissions): bool
    {
        if (!$this->isSystemRole($role)) {
            return true;
        }

        // Core document actions that system admin must retain full access to
        $coreActions = ['upload', 'view', 'download', 'approve', 'delete'];

        // System admin role must retain full access (wildcard on all core actions)
        foreach ($coreActions as $action) {
            if (!isset($newPermissions[$action]) || !in_array('*', $newPermissions[$action], true)) {
                return false;
            }
        }

        return true;
    }

    /**
     * Create a new custom role with validated permissions.
     *
     * @param string $name
     * @param array<string, array<string>> $permissions Per-action per-Origin_Code permissions
     * @return Role
     *
     * @throws InvalidArgumentException If permissions structure is invalid
     */
    public function createRole(string $name, array $permissions): Role
    {
        $this->validatePermissions($permissions);

        return $this->roleRepository->create([
            'name' => $name,
            'is_system' => false,
            'permissions' => $permissions,
        ]);
    }

    /**
     * Update an existing role.
     *
     * @param int $roleId
     * @param array<string, mixed> $data May contain 'name' and/or 'permissions'
     * @return Role
     *
     * @throws SystemRoleProtectionException If attempting to reduce system admin permissions
     * @throws InvalidArgumentException If permissions structure is invalid
     */
    public function updateRole(int $roleId, array $data): Role
    {
        $role = $this->roleRepository->findById($roleId);

        if (isset($data['permissions'])) {
            $this->validatePermissions($data['permissions']);

            if (!$this->canUpdateRolePermissions($role, $data['permissions'])) {
                throw new SystemRoleProtectionException(
                    'Cannot reduce permissions of a system-defined administrator role.'
                );
            }
        }

        return $this->roleRepository->update($roleId, $data);
    }

    /**
     * Delete a role if it is not a system role and has no assigned users.
     *
     * @param int $roleId
     * @return void
     *
     * @throws SystemRoleProtectionException If trying to delete a system role
     * @throws RoleInUseException If role is assigned to users
     */
    public function deleteRole(int $roleId): void
    {
        $role = $this->roleRepository->findById($roleId);

        if ($this->isSystemRole($role)) {
            throw new SystemRoleProtectionException(
                'Cannot delete a system-defined role.'
            );
        }

        if ($this->roleRepository->hasAssignedUsers($roleId)) {
            throw new RoleInUseException($role->name);
        }

        $this->roleRepository->delete($roleId);
    }

    /**
     * Assign a role to a user for a specific company, enforcing max roles limit.
     *
     * @param User $user
     * @param int $roleId
     * @param int $companyId
     * @return void
     *
     * @throws MaxRolesExceededException If user already has MAX_ROLES_PER_USER roles
     */
    public function assignRoleToUser(User $user, int $roleId, int $companyId): void
    {
        if (!$this->canAssignRole($user)) {
            throw new MaxRolesExceededException(self::MAX_ROLES_PER_USER);
        }

        $user->roles()->attach($roleId, ['company_id' => $companyId]);
    }

    /**
     * Validate the permissions structure.
     *
     * Each key must be a valid action and each value must be an array of origin codes (strings)
     * or a boolean (for admin-level actions like manage_roles).
     *
     * @param array<string, mixed> $permissions
     * @return void
     *
     * @throws InvalidArgumentException
     */
    private function validatePermissions(array $permissions): void
    {
        if (empty($permissions)) {
            throw new InvalidArgumentException('Permissions must not be empty.');
        }

        foreach ($permissions as $action => $value) {
            if (!in_array($action, self::VALID_ACTIONS, true)) {
                throw new InvalidArgumentException(
                    "Invalid action '{$action}'. Valid actions are: " . implode(', ', self::VALID_ACTIONS)
                );
            }

            // Boolean is valid for admin-level actions
            if (is_bool($value)) {
                continue;
            }

            if (!is_array($value)) {
                throw new InvalidArgumentException(
                    "Origin codes for action '{$action}' must be an array or boolean."
                );
            }

            foreach ($value as $code) {
                if (!is_string($code)) {
                    throw new InvalidArgumentException(
                        "Each origin code for action '{$action}' must be a string."
                    );
                }
            }
        }
    }
}
