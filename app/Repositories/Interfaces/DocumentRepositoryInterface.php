<?php

namespace App\Repositories\Interfaces;

use App\Models\Document;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

interface DocumentRepositoryInterface
{
    /**
     * Create a new document record.
     */
    public function create(array $data): Document;

    /**
     * Find a document by its ID.
     */
    public function findById(int $id): ?Document;

    /**
     * Find documents matching filters with pagination.
     */
    public function findByFilters(array $filters, array $pagination): LengthAwarePaginator;

    /**
     * Delete a document by its ID.
     */
    public function delete(int $id): bool;
}
