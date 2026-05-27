<?php

namespace App\Repositories\Interfaces;

use App\Models\User;
use Illuminate\Support\Collection;

interface UserRepositoryInterface
{
    /**
     * Find a user by their ID.
     */
    public function findById(int $id): ?User;

    /**
     * Find users by their associated origin code.
     */
    public function findByOriginCode(string $code): Collection;
}
