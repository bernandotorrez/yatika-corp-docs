<?php

use App\Exceptions\MaxRolesExceededException;
use App\Exceptions\RoleInUseException;
use App\Exceptions\SystemRoleProtectionException;
use App\Models\Company;
use App\Models\Role;
use App\Models\User;
use App\Repositories\RoleRepository;
use App\Services\RBACService;

uses(Tests\TestCase::class);
uses(Illuminate\Foundation\Testing\RefreshDatabase::class);

beforeEach(function () {
    $this->repository = new RoleRepository();
    $this->service = new RBACService($this->repository);
});

describe('createRole', function () {
    it('creates a custom role with valid permissions', function () {
        $permissions = [
            'upload' => ['YTKC', 'NSTT'],
            'view' => ['*'],
        ];

        $role = $this->service->createRole('Document Editor', $permissions);

        expect($role)->toBeInstanceOf(Role::class);
        expect($role->name)->toBe('Document Editor');
        expect($role->is_system)->toBeFalse();
        expect($role->permissions)->toBe($permissions);
    });

    it('creates a role with all valid actions', function () {
        $permissions = [
            'upload' => ['YTKC'],
            'view' => ['*'],
            'download' => ['YTKC', 'NSTT'],
            'approve' => ['YTKC'],
            'delete' => ['YTKC'],
        ];

        $role = $this->service->createRole('Full Access', $permissions);

        expect($role->permissions)->toBe($permissions);
    });

    it('throws InvalidArgumentException for empty permissions', function () {
        $this->service->createRole('Empty Role', []);
    })->throws(InvalidArgumentException::class, 'Permissions must not be empty');

    it('throws InvalidArgumentException for invalid action', function () {
        $this->service->createRole('Bad Role', [
            'invalid_action' => ['YTKC'],
        ]);
    })->throws(InvalidArgumentException::class, 'Invalid action');

    it('throws InvalidArgumentException for non-array origin codes', function () {
        $this->service->createRole('Bad Role', [
            'view' => 'YTKC',
        ]);
    })->throws(InvalidArgumentException::class, 'must be an array');

    it('throws InvalidArgumentException for non-string origin code values', function () {
        $this->service->createRole('Bad Role', [
            'view' => [123],
        ]);
    })->throws(InvalidArgumentException::class, 'must be a string');
});

describe('updateRole', function () {
    it('updates a custom role name and permissions', function () {
        $role = Role::create([
            'name' => 'Old Name',
            'is_system' => false,
            'permissions' => ['view' => ['YTKC']],
        ]);

        $updated = $this->service->updateRole($role->id, [
            'name' => 'New Name',
            'permissions' => ['view' => ['*'], 'upload' => ['YTKC']],
        ]);

        expect($updated->name)->toBe('New Name');
        expect($updated->permissions)->toBe(['view' => ['*'], 'upload' => ['YTKC']]);
    });

    it('allows updating system role without reducing permissions', function () {
        $role = Role::create([
            'name' => 'System Admin',
            'is_system' => true,
            'permissions' => [
                'upload' => ['*'],
                'view' => ['*'],
                'download' => ['*'],
                'approve' => ['*'],
                'delete' => ['*'],
            ],
        ]);

        $updated = $this->service->updateRole($role->id, [
            'permissions' => [
                'upload' => ['*'],
                'view' => ['*'],
                'download' => ['*'],
                'approve' => ['*'],
                'delete' => ['*'],
            ],
        ]);

        expect($updated->permissions)->toHaveKey('upload');
    });

    it('throws SystemRoleProtectionException when reducing system role permissions', function () {
        $role = Role::create([
            'name' => 'System Admin',
            'is_system' => true,
            'permissions' => [
                'upload' => ['*'],
                'view' => ['*'],
                'download' => ['*'],
                'approve' => ['*'],
                'delete' => ['*'],
            ],
        ]);

        $this->service->updateRole($role->id, [
            'permissions' => [
                'upload' => ['YTKC'],
                'view' => ['*'],
                'download' => ['*'],
                'approve' => ['*'],
                'delete' => ['*'],
            ],
        ]);
    })->throws(SystemRoleProtectionException::class);

    it('throws InvalidArgumentException for invalid permissions on update', function () {
        $role = Role::create([
            'name' => 'Custom',
            'is_system' => false,
            'permissions' => ['view' => ['YTKC']],
        ]);

        $this->service->updateRole($role->id, [
            'permissions' => ['bad_action' => ['YTKC']],
        ]);
    })->throws(InvalidArgumentException::class);
});

describe('deleteRole', function () {
    it('deletes a custom role with no assigned users', function () {
        $role = Role::create([
            'name' => 'Deletable',
            'is_system' => false,
            'permissions' => ['view' => ['YTKC']],
        ]);

        $this->service->deleteRole($role->id);

        expect(Role::find($role->id))->toBeNull();
    });

    it('throws SystemRoleProtectionException when deleting a system role', function () {
        $role = Role::create([
            'name' => 'System Admin',
            'is_system' => true,
            'permissions' => ['view' => ['*']],
        ]);

        $this->service->deleteRole($role->id);
    })->throws(SystemRoleProtectionException::class);

    it('throws RoleInUseException when deleting a role assigned to users', function () {
        $company = Company::create([
            'origin_code' => 'YTKC',
            'legal_name' => 'PT Yatika Corp',
            'status' => 'active',
        ]);

        $role = Role::create([
            'name' => 'In Use Role',
            'is_system' => false,
            'permissions' => ['view' => ['YTKC']],
        ]);

        $user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
        ]);

        $user->roles()->attach($role->id, ['company_id' => $company->id]);

        $this->service->deleteRole($role->id);
    })->throws(RoleInUseException::class);
});

describe('assignRoleToUser', function () {
    it('assigns a role to a user', function () {
        $company = Company::create([
            'origin_code' => 'YTKC',
            'legal_name' => 'PT Yatika Corp',
            'status' => 'active',
        ]);

        $role = Role::create([
            'name' => 'Viewer',
            'is_system' => false,
            'permissions' => ['view' => ['YTKC']],
        ]);

        $user = User::create([
            'name' => 'Test User',
            'email' => 'assign@example.com',
            'password' => 'password',
        ]);

        $this->service->assignRoleToUser($user, $role->id, $company->id);

        expect($user->roles()->count())->toBe(1);
        expect($user->roles->first()->id)->toBe($role->id);
    });

    it('throws MaxRolesExceededException when user has 10 roles', function () {
        $company = Company::create([
            'origin_code' => 'YTKC',
            'legal_name' => 'PT Yatika Corp',
            'status' => 'active',
        ]);

        $user = User::create([
            'name' => 'Test User',
            'email' => 'maxroles@example.com',
            'password' => 'password',
        ]);

        // Assign 10 roles
        for ($i = 1; $i <= 10; $i++) {
            $role = Role::create([
                'name' => "Role {$i}",
                'is_system' => false,
                'permissions' => ['view' => ['YTKC']],
            ]);
            $user->roles()->attach($role->id, ['company_id' => $company->id]);
        }

        $extraRole = Role::create([
            'name' => 'Extra Role',
            'is_system' => false,
            'permissions' => ['view' => ['YTKC']],
        ]);

        $this->service->assignRoleToUser($user, $extraRole->id, $company->id);
    })->throws(MaxRolesExceededException::class);
});
