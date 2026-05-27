<?php

namespace App\Services\Interfaces;

use App\Models\Document;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;

interface DocumentServiceInterface
{
    /**
     * Upload a document file and create metadata record.
     */
    public function upload(UploadedFile $file, array $metadata): Document;

    /**
     * Delete a document and its associated file.
     */
    public function delete(int $documentId): void;

    /**
     * Get a document by its ID.
     */
    public function getById(int $documentId): ?Document;

    /**
     * List documents for a user with filters and pagination, respecting RBAC.
     */
    public function listForUser(User $user, array $filters, array $pagination): LengthAwarePaginator;
}
