<?php

namespace App\ValueObjects;

use Illuminate\Support\Collection;

/**
 * Value object encapsulating paginated results with metadata.
 */
class PaginatedResult
{
    public readonly Collection $items;
    public readonly int $totalCount;
    public readonly int $totalPages;
    public readonly int $currentPage;
    public readonly int $perPage;

    public function __construct(
        Collection $items,
        int $totalCount,
        int $currentPage,
        int $perPage,
    ) {
        $this->items = $items;
        $this->totalCount = $totalCount;
        $this->currentPage = $currentPage;
        $this->perPage = $perPage;
        $this->totalPages = $perPage > 0 ? (int) ceil($totalCount / $perPage) : 0;
    }

    /**
     * Convert to array representation suitable for JSON responses.
     *
     * @return array<string, mixed>
     */
    public function toArray(): array
    {
        return [
            'items' => $this->items->toArray(),
            'total_count' => $this->totalCount,
            'total_pages' => $this->totalPages,
            'current_page' => $this->currentPage,
            'per_page' => $this->perPage,
        ];
    }
}
