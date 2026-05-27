<?php

namespace App\Repositories;

use App\Models\Company;
use App\Repositories\Interfaces\CompanyRepositoryInterface;
use Illuminate\Support\Collection;

class CompanyRepository implements CompanyRepositoryInterface
{
    /**
     * Find a company by its origin code.
     */
    public function findByOriginCode(string $code): ?Company
    {
        return Company::where('origin_code', $code)->first();
    }

    /**
     * Get all active companies.
     */
    public function getActive(): Collection
    {
        return Company::where('status', 'active')->get();
    }

    /**
     * Create a new company.
     */
    public function create(array $data): Company
    {
        return Company::create($data);
    }

    /**
     * Deactivate a company by its ID.
     */
    public function deactivate(int $id): bool
    {
        return Company::where('id', $id)->update(['status' => 'inactive']) > 0;
    }
}
