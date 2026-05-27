<?php

namespace App\Repositories;

use App\Models\Document;
use App\Repositories\Interfaces\DocumentRepositoryInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class DocumentRepository implements DocumentRepositoryInterface
{
    /**
     * Create a new document record.
     */
    public function create(array $data): Document
    {
        return Document::create($data);
    }

    /**
     * Find a document by its ID.
     */
    public function findById(int $id): ?Document
    {
        return Document::find($id);
    }

    /**
     * Find documents matching filters with pagination.
     *
     * Supports filtering by:
     * - discipline_code: exact match
     * - document_type_code: exact match
     * - origin_code: exact match
     * - date_from: uploaded_at >= date
     * - date_to: uploaded_at <= date
     * - status: exact match (pending, approved)
     * - uploaded_by: exact match (user ID)
     * - allowed_origin_codes: RBAC scoping (document must have origin_code in this list)
     *
     * All filters are applied with AND logic.
     *
     * @param array<string, mixed> $filters
     * @param array<string, mixed> $pagination Must contain 'page' and 'per_page'
     * @return LengthAwarePaginator
     */
    public function findByFilters(array $filters, array $pagination): LengthAwarePaginator
    {
        $query = Document::query();

        // Exact match filters
        if (isset($filters['discipline_code'])) {
            $query->where('discipline_code', $filters['discipline_code']);
        }

        if (isset($filters['document_type_code'])) {
            $query->where('document_type_code', $filters['document_type_code']);
        }

        if (isset($filters['origin_code'])) {
            $query->where('origin_code', $filters['origin_code']);
        }

        if (isset($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (isset($filters['uploaded_by'])) {
            $query->where('uploaded_by', $filters['uploaded_by']);
        }

        // Document category filter (general / technical)
        if (!empty($filters['document_category'])) {
            $query->where('document_category', $filters['document_category']);
        }

        // Keyword search across document_number and title
        if (!empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('document_number', 'like', '%' . $search . '%')
                  ->orWhere('title', 'like', '%' . $search . '%');
            });
        }

        // Date range filters
        if (isset($filters['date_from'])) {
            $query->where('uploaded_at', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to'])) {
            $query->where('uploaded_at', '<=', $filters['date_to'] . ' 23:59:59');
        }

        // RBAC scoping - restrict results to allowed origin codes
        if (isset($filters['allowed_origin_codes']) && is_array($filters['allowed_origin_codes'])) {
            $query->whereIn('origin_code', $filters['allowed_origin_codes']);
        }

        // Order by most recent first
        $query->orderBy('uploaded_at', 'desc');

        $perPage = $pagination['per_page'] ?? 10;
        $page = $pagination['page'] ?? 1;

        return $query->paginate(
            perPage: $perPage,
            page: $page,
        );
    }

    /**
     * Delete a document by its ID.
     */
    public function delete(int $id): bool
    {
        $document = Document::find($id);

        if (!$document) {
            return false;
        }

        return $document->delete();
    }
}
