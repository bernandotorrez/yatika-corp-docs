<?php

namespace App\Services\Interfaces;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface SearchServiceInterface
{
    /**
     * Search documents with filters and pagination.
     */
    public function search(array $filters, array $pagination): LengthAwarePaginator;
}
