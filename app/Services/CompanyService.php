<?php

namespace App\Services;

use App\Exceptions\InvalidOriginCodeException;
use App\Exceptions\MaxSubsidiariesReachedException;
use App\Models\Company;
use App\Repositories\Interfaces\CompanyRepositoryInterface;
use App\Services\Interfaces\CompanyServiceInterface;

class CompanyService implements CompanyServiceInterface
{
    private const MAX_SUBSIDIARIES = 50;

    public function __construct(
        private readonly CompanyRepositoryInterface $companyRepository
    ) {}

    /**
     * Register a new subsidiary company.
     *
     * @throws InvalidOriginCodeException
     * @throws MaxSubsidiariesReachedException
     * @throws \InvalidArgumentException
     */
    public function register(string $originCode, string $name): Company
    {
        // Validate origin code format: 2-4 uppercase letters
        if (!preg_match('/^[A-Z]{2,4}$/', $originCode)) {
            throw new InvalidOriginCodeException($originCode);
        }

        // Validate uniqueness
        if ($this->companyRepository->findByOriginCode($originCode) !== null) {
            throw new \InvalidArgumentException(
                "Origin code '{$originCode}' is already registered."
            );
        }

        // Check max subsidiaries limit
        $totalCompanies = Company::count();
        if ($totalCompanies >= self::MAX_SUBSIDIARIES) {
            throw new MaxSubsidiariesReachedException(self::MAX_SUBSIDIARIES);
        }

        return $this->companyRepository->create([
            'origin_code' => $originCode,
            'legal_name' => $name,
            'status' => 'active',
        ]);
    }

    /**
     * Deactivate a subsidiary company.
     */
    public function deactivate(int $companyId): void
    {
        $this->companyRepository->deactivate($companyId);
    }

    /**
     * Check if a company with the given origin code is active.
     */
    public function isActive(string $originCode): bool
    {
        $company = $this->companyRepository->findByOriginCode($originCode);

        if ($company === null) {
            return false;
        }

        return $company->status === 'active';
    }
}
