<?php

namespace App\Services;

use App\Exceptions\FileValidationException;
use App\Models\Document;
use App\Models\User;
use App\Repositories\Interfaces\DocumentRepositoryInterface;
use App\Services\Interfaces\DocumentServiceInterface;
use App\Services\Interfaces\NumberGeneratorServiceInterface;
use App\Services\Interfaces\RBACServiceInterface;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class DocumentService implements DocumentServiceInterface
{
    /**
     * Allowed MIME types for upload.
     */
    public const ALLOWED_MIME_TYPES = [
        'application/pdf',
        'application/msword',
        'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
        'image/jpeg',
        'image/png',
    ];

    /**
     * Maximum file size in bytes (50 MB).
     */
    public const MAX_FILE_SIZE_BYTES = 50 * 1024 * 1024;

    public function __construct(
        private DocumentRepositoryInterface $documentRepository,
        private NumberGeneratorServiceInterface $numberGeneratorService,
        private RBACServiceInterface $rbacService,
    ) {}

    /**
     * Upload a document file and create metadata record.
     */
    public function upload(UploadedFile $file, array $metadata): Document
    {
        $this->validateFile($file);

        /** @var User $user */
        $user = Auth::user();
        $originCode = $this->resolveUserOriginCode($user, $metadata);

        // Generate document number based on category
        $documentNumber = $this->generateDocumentNumber($metadata, $originCode);

        // Build storage key
        $extension = $file->getClientOriginalExtension();
        $storageKey = "documents/{$originCode}/{$documentNumber}.{$extension}";

        $path = null;

        DB::beginTransaction();
        try {
            $path = Storage::disk('minio')->put($storageKey, $file);

            $document = $this->documentRepository->create([
                'document_number' => $documentNumber,
                'document_category' => $metadata['document_category'],
                'discipline_code' => strtoupper($metadata['discipline_code']),
                'document_type_code' => strtoupper($metadata['document_type_code']),
                'origin_code' => $originCode,
                'project_code' => $metadata['project_code'] ?? null,
                'system_area_code' => $metadata['system_area_code'] ?? null,
                'sequence_number' => $this->extractSequenceNumber($documentNumber),
                'title' => $metadata['title'],
                'file_path' => $path ?: $storageKey,
                'file_mime_type' => $file->getMimeType(),
                'file_size_bytes' => $file->getSize(),
                'status' => 'pending',
                'uploaded_by' => $user->id,
                'uploaded_at' => now(),
            ]);

            DB::commit();

            return $document;
        } catch (\Exception $e) {
            DB::rollBack();
            if (isset($path) && $path) {
                Storage::disk('minio')->delete($path);
            }
            throw $e;
        }
    }

    /**
     * Delete a document and its associated file.
     */
    public function delete(int $documentId): void
    {
        $document = $this->documentRepository->findById($documentId);

        if ($document) {
            Storage::disk('minio')->delete($document->file_path);
            $this->documentRepository->delete($documentId);
        }
    }

    /**
     * Get a document by its ID.
     */
    public function getById(int $documentId): ?Document
    {
        return $this->documentRepository->findById($documentId);
    }

    /**
     * List documents for a user with filters and pagination, respecting RBAC.
     *
     * Scopes results to only documents whose Origin_Code is within the user's
     * permitted set of visible origin codes (Property 10: Origin_Code Document Visibility Scoping).
     */
    public function listForUser(User $user, array $filters, array $pagination): LengthAwarePaginator
    {
        // Get the user's visible origin codes via RBAC
        $allowedOriginCodes = $this->rbacService->getVisibleOriginCodes($user);

        // Add RBAC scoping to filters
        $filters['allowed_origin_codes'] = $allowedOriginCodes;

        return $this->documentRepository->findByFilters($filters, $pagination);
    }

    /**
     * Validate file MIME type and size.
     *
     * @throws FileValidationException
     */
    private function validateFile(UploadedFile $file): void
    {
        $mimeType = $file->getMimeType();

        if (!in_array($mimeType, self::ALLOWED_MIME_TYPES, true)) {
            throw FileValidationException::invalidMimeType($mimeType, self::ALLOWED_MIME_TYPES);
        }

        $fileSize = $file->getSize();

        if ($fileSize > self::MAX_FILE_SIZE_BYTES) {
            throw FileValidationException::fileTooLarge($fileSize, self::MAX_FILE_SIZE_BYTES);
        }
    }

    /**
     * Resolve the Origin_Code for the uploading user.
     * Uses the metadata origin_code if provided, otherwise derives from user's company assignment.
     */
    private function resolveUserOriginCode(User $user, array $metadata): string
    {
        if (!empty($metadata['origin_code'])) {
            return strtoupper($metadata['origin_code']);
        }

        // Get the user's primary company via role_user pivot
        $role = $user->roles()->first();

        if ($role && $role->pivot->company_id) {
            $company = \App\Models\Company::find($role->pivot->company_id);
            if ($company) {
                return $company->origin_code;
            }
        }

        throw new \RuntimeException('Unable to determine Origin_Code for user.');
    }

    /**
     * Generate a document number based on document category.
     */
    private function generateDocumentNumber(array $metadata, string $originCode): string
    {
        $discipline = strtoupper($metadata['discipline_code']);
        $type = strtoupper($metadata['document_type_code']);

        if ($metadata['document_category'] === 'technical') {
            return $this->numberGeneratorService->generateTechnicalNumber(
                $metadata['project_code'],
                $discipline,
                $type,
                $metadata['system_area_code'],
                $originCode
            );
        }

        return $this->numberGeneratorService->generateGeneralNumber($discipline, $type, $originCode);
    }

    /**
     * Extract the sequence number (last segment) from a document number.
     */
    private function extractSequenceNumber(string $documentNumber): string
    {
        $segments = explode('-', $documentNumber);

        return end($segments);
    }
}
