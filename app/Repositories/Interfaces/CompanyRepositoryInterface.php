<?php

namespace App\Repositories\Interfaces;

use App\Models\Company;
use Illuminate\Support\Collection;

interface CompanyRepositoryInterface
{
    /**
     * Find a company by its origin code.
     */
    public function findByOriginCode(string $code): ?Company;

    /**
     * Get all active companies.
     */
    public function getActive(): Collection;

    /**
     * Create a new company.
     */
    public function create(array $data): Company;

    /**
     * Deactivate a company by its ID.
     */
    public function deactivate(int $id): bool;
}
