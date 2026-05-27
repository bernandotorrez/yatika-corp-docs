<?php

namespace App\Services\Interfaces;

use App\Models\Company;

interface CompanyServiceInterface
{
    /**
     * Register a new subsidiary company.
     */
    public function register(string $originCode, string $name): Company;

    /**
     * Deactivate a subsidiary company.
     */
    public function deactivate(int $companyId): void;

    /**
     * Check if a company with the given origin code is active.
     */
    public function isActive(string $originCode): bool;
}
