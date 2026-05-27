<?php

namespace App\Services;

use App\Repositories\Interfaces\DocumentRepositoryInterface;
use App\Services\Interfaces\RBACServiceInterface;
use App\Services\Interfaces\SearchServiceInterface;
use App\ValueObjects\PaginatedResult;
use App\ValueObjects\PaginationParams;
use App\ValueObjects\SearchFilters;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use InvalidArgumentException;

class SearchService implements SearchServiceInterface
{
    public function __construct(
        private readonly DocumentRepositoryInterface $documentRepository,
        private readonly RBACServiceInterface $rbacService,
    ) {}

    /**
     * Search documents with filters and pagination.
     *
     * Applies RBAC scoping to limit results to user's permitted Origin_Codes.
     * All filters are combined with AND logic.
     * Validates date range (start <= end).
     *
     * @param array $filters Raw filter parameters
     * @param array $pagination Raw pagination parameters
     * @return LengthAwarePaginator
     *
     * @throws InvalidArgumentException If date range is invalid
     */
    public function search(array $filters, array $pagination): LengthAwarePaginator
    {
        // Build pagination params
        $paginationParams = PaginationParams::fromArray($pagination);

        // Get RBAC-scoped origin codes for the current user
        $user = auth()->user();
        $allowedOriginCodes = [];

        if ($user) {
            $allowedOriginCodes = $this->rbacService->getVisibleOriginCodes($user);
        }

        // Build search filters with RBAC scoping
        $searchFilters = SearchFilters::fromArray($filters, $allowedOriginCodes);

        // Delegate to repository for query execution
        return $this->documentRepository->findByFilters(
            $this->buildFilterArray($searchFilters),
            [
                'page' => $paginationParams->page,
                'per_page' => $paginationParams->perPage,
            ]
        );
    }

    /**
     * Search documents returning a PaginatedResult value object.
     *
     * @param SearchFilters $filters
     * @param PaginationParams $pagination
     * @return PaginatedResult
     */
    public function searchWithValueObjects(SearchFilters $filters, PaginationParams $pagination): PaginatedResult
    {
        $paginator = $this->documentRepository->findByFilters(
            $this->buildFilterArray($filters),
            [
                'page' => $pagination->page,
                'per_page' => $pagination->perPage,
            ]
        );

        return new PaginatedResult(
            items: Collection::make($paginator->items()),
            totalCount: $paginator->total(),
            currentPage: $paginator->currentPage(),
            perPage: $paginator->perPage(),
        );
    }

    /**
     * Build the filter array for the repository from a SearchFilters value object.
     *
     * @param SearchFilters $filters
     * @return array<string, mixed>
     */
    private function buildFilterArray(SearchFilters $filters): array
    {
        $filterArray = [];

        if ($filters->disciplineCode !== null) {
            $filterArray['discipline_code'] = $filters->disciplineCode;
        }

        if ($filters->documentTypeCode !== null) {
            $filterArray['document_type_code'] = $filters->documentTypeCode;
        }

        if ($filters->originCode !== null) {
            $filterArray['origin_code'] = $filters->originCode;
        }

        if ($filters->dateFrom !== null) {
            $filterArray['date_from'] = $filters->dateFrom;
        }

        if ($filters->dateTo !== null) {
            $filterArray['date_to'] = $filters->dateTo;
        }

        if ($filters->status !== null) {
            $filterArray['status'] = $filters->status;
        }

        if ($filters->uploadedBy !== null) {
            $filterArray['uploaded_by'] = $filters->uploadedBy;
        }

        // Apply RBAC scoping - restrict to allowed origin codes
        if (!empty($filters->allowedOriginCodes) && !in_array('*', $filters->allowedOriginCodes, true)) {
            $filterArray['allowed_origin_codes'] = $filters->allowedOriginCodes;
        }

        return $filterArray;
    }
}
