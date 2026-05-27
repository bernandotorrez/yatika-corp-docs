<?php

namespace App\Repositories;

use App\Models\Company;
use App\Models\User;
use App\Repositories\Interfaces\UserRepositoryInterface;
use Illuminate\Support\Collection;

class UserRepository implements UserRepositoryInterface
{
    /**
     * Find a user by their ID.
     */
    public function findById(int $id): ?User
    {
        return User::find($id);
    }

    /**
     * Find users by their associated origin code.
     *
     * Returns users who have a role assignment scoped to the company with the given origin code.
     */
    public function findByOriginCode(string $code): Collection
    {
        $company = Company::where('origin_code', $code)->first();

        if (!$company) {
            return collect();
        }

        return User::whereExists(function ($query) use ($company) {
            $query->select(\Illuminate\Support\Facades\DB::raw(1))
                ->from('role_user')
                ->whereColumn('role_user.user_id', 'users.id')
                ->where('role_user.company_id', $company->id);
        })->get();
    }
}
