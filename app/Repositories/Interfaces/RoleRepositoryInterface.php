<?php

namespace App\Repositories\Interfaces;

use App\Models\Role;
use Illuminate\Support\Collection;

interface RoleRepositoryInterface
{
    /**
     * Find a role by its ID.
     */
    public function findById(int $id): Role;

    /**
     * Find roles assigned to a user.
     */
    public function findByUser(int $userId): Collection;

    /**
     * Create a new role.
     */
    public function create(array $data): Role;

    /**
     * Update an existing role.
     */
    public function update(int $id, array $data): Role;

    /**
     * Delete a role by its ID.
     */
    public function delete(int $id): bool;

    /**
     * Check if a role has any assigned users.
     */
    public function hasAssignedUsers(int $id): bool;
}
