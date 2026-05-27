<?php

namespace App\Services\Interfaces;

use App\Models\User;

interface RBACServiceInterface
{
    /**
     * Check if a user has permission for an action on a resource.
     */
    public function checkPermission(User $user, string $action, ?string $originCode = null): bool;

    /**
     * Get all resolved permissions for a user.
     */
    public function getUserPermissions(User $user): array;

    /**
     * Get the origin codes visible to a user based on their roles.
     */
    public function getVisibleOriginCodes(User $user): array;
}
