<?php

namespace App\Repositories;

use App\Models\Role;
use App\Repositories\Interfaces\RoleRepositoryInterface;
use Illuminate\Support\Collection;

class RoleRepository implements RoleRepositoryInterface
{
    /**
     * Find a role by its ID.
     */
    public function findById(int $id): Role
    {
        return Role::findOrFail($id);
    }

    /**
     * Find roles assigned to a user.
     */
    public function findByUser(int $userId): Collection
    {
        return Role::whereHas('users', function ($query) use ($userId) {
            $query->where('users.id', $userId);
        })->get();
    }

    /**
     * Create a new role.
     */
    public function create(array $data): Role
    {
        return Role::create($data);
    }

    /**
     * Update an existing role.
     */
    public function update(int $id, array $data): Role
    {
        $role = Role::findOrFail($id);
        $role->update($data);

        return $role->fresh();
    }

    /**
     * Delete a role by its ID.
     */
    public function delete(int $id): bool
    {
        $role = Role::findOrFail($id);

        return $role->delete();
    }

    /**
     * Check if a role has any assigned users.
     */
    public function hasAssignedUsers(int $id): bool
    {
        $role = Role::findOrFail($id);

        return $role->users()->exists();
    }
}
