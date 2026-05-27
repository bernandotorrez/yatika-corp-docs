<?php

namespace App\ValueObjects;

use InvalidArgumentException;

/**
 * Value object encapsulating search filter parameters for document queries.
 */
class SearchFilters
{
    public function __construct(
        public readonly ?string $disciplineCode = null,
        public readonly ?string $documentTypeCode = null,
        public readonly ?string $originCode = null,
        public readonly ?string $dateFrom = null,
        public readonly ?string $dateTo = null,
        public readonly ?string $status = null,
        public readonly ?int $uploadedBy = null,
        public readonly array $allowedOriginCodes = [],
    ) {
        $this->validateDateRange();
    }

    /**
     * Create SearchFilters from an array of raw filter parameters.
     *
     * @param array<string, mixed> $filters
     * @param array<string> $allowedOriginCodes Origin codes permitted by RBAC
     * @return self
     */
    public static function fromArray(array $filters, array $allowedOriginCodes = []): self
    {
        return new self(
            disciplineCode: $filters['discipline_code'] ?? null,
            documentTypeCode: $filters['document_type_code'] ?? null,
            originCode: $filters['origin_code'] ?? null,
            dateFrom: $filters['date_from'] ?? null,
            dateTo: $filters['date_to'] ?? null,
            status: $filters['status'] ?? null,
            uploadedBy: isset($filters['uploaded_by']) ? (int) $filters['uploaded_by'] : null,
            allowedOriginCodes: $allowedOriginCodes,
        );
    }

    /**
     * Validate that start date is not after end date.
     *
     * @throws InvalidArgumentException
     */
    private function validateDateRange(): void
    {
        if ($this->dateFrom !== null && $this->dateTo !== null) {
            if ($this->dateFrom > $this->dateTo) {
                throw new InvalidArgumentException(
                    'Start date must not be after end date.'
                );
            }
        }
    }

    /**
     * Check if any filters are active.
     */
    public function hasActiveFilters(): bool
    {
        return $this->disciplineCode !== null
            || $this->documentTypeCode !== null
            || $this->originCode !== null
            || $this->dateFrom !== null
            || $this->dateTo !== null
            || $this->status !== null
            || $this->uploadedBy !== null;
    }
}
