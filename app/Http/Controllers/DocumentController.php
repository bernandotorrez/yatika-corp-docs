<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDocumentRequest;
use App\Jobs\ProcessDocumentJob;
use App\Models\AIClassification;
use App\Services\AuditLogService;
use App\Services\Interfaces\AIClassificationServiceInterface;
use App\Services\Interfaces\DocumentServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DocumentController extends Controller
{
    public function __construct(
        private readonly DocumentServiceInterface $documentService,
        private readonly AIClassificationServiceInterface $aiClassificationService,
        private readonly AuditLogService $auditLogService,
    ) {}

    /**
     * List documents for the authenticated user with pagination.
     * Returns a Blade view for browser requests, JSON for AJAX/API requests.
     */
    public function index(Request $request): \Illuminate\Http\JsonResponse|\Illuminate\View\View
    {
        // Return the Blade view for normal browser navigation
        if (! $request->expectsJson() && ! $request->ajax()) {
            return view('documents.index');
        }

        try {
            $filters = $request->only(['status', 'discipline_code', 'document_type_code', 'origin_code', 'project_code', 'document_category', 'search']);            $pagination = $request->only(['page', 'per_page']);

            $documents = $this->documentService->listForUser(
                auth()->user(),
                $filters,
                $pagination,
            );

            return response()->json([
                'success' => true,
                'data' => $documents->items(),
                'meta' => [
                    'current_page' => $documents->currentPage(),
                    'last_page' => $documents->lastPage(),
                    'per_page' => $documents->perPage(),
                    'total' => $documents->total(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve documents.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Upload a new document and classify it via AI.
     */
    public function store(StoreDocumentRequest $request): JsonResponse
    {
        try {
            $document = $this->documentService->upload(
                $request->file('file'),
                $request->validated(),
            );

            // Classify the uploaded file content via AI
            $fileContent = Storage::disk('minio')->get($document->file_path);
            $classification = $this->aiClassificationService->classify($fileContent);

            AIClassification::create([
                'document_id' => $document->id,
                'suggested_discipline' => $classification['suggested_discipline'] ?? null,
                'suggested_type' => $classification['suggested_type'] ?? null,
                'extracted_metadata' => $classification['extracted_metadata'] ?? null,
                'user_action' => 'pending',
            ]);

            $document->load('aiClassification');

            $this->auditLogService->logCreate('Document', $document->id, "Uploaded document {$document->document_number}", [
                'document_number' => $document->document_number,
                'title' => $document->title,
                'category' => $document->document_category,
                'origin_code' => $document->origin_code,
            ]);

            // Dispatch async document processing pipeline (chunking + embedding)
            ProcessDocumentJob::dispatch($document->id);

            return response()->json([
                'success' => true,
                'message' => 'Document uploaded successfully.',
                'data' => $document,
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to upload document.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get a document by ID.
     * Returns a Blade view for browser requests, JSON for AJAX/API requests.
     */
    public function show(Request $request, int $id): JsonResponse|\Illuminate\View\View
    {
        // Return the Blade view for normal browser navigation
        if (! $request->expectsJson() && ! $request->ajax()) {
            return view('documents.show');
        }

        try {
            $document = $this->documentService->getById($id);

            if (!$document) {
                return response()->json([
                    'success' => false,
                    'message' => 'Document not found.',
                ], 404);
            }

            return response()->json([
                'success' => true,
                'data' => $document,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve document.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Delete a document.
     */
    public function destroy(int $id): JsonResponse
    {
        try {
            $document = $this->documentService->getById($id);
            $this->documentService->delete($id);

            if ($document) {
                $this->auditLogService->logDelete('Document', $id, "Deleted document {$document->document_number}", [
                    'document_number' => $document->document_number,
                    'title' => $document->title,
                ]);
            }

            return response()->json([
                'success' => true,
                'message' => 'Document deleted successfully.',
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete document.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Download a document file.
     */
    public function download(int $id): StreamedResponse|JsonResponse
    {
        try {
            $document = $this->documentService->getById($id);

            if (!$document) {
                return response()->json([
                    'success' => false,
                    'message' => 'Document not found.',
                ], 404);
            }

            $disk = Storage::disk('minio');

            if (!$disk->exists($document->file_path)) {
                return response()->json([
                    'success' => false,
                    'message' => 'File not found in storage.',
                ], 404);
            }

            return $disk->download(
                $document->file_path,
                $document->title ?? basename($document->file_path),
                ['Content-Type' => $document->file_mime_type],
            );
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to download document.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Retry processing for a document that failed indexing or chunking.
     */
    public function retryProcessing(int $id): JsonResponse
    {
        try {
            $document = $this->documentService->getById($id);

            if (!$document) {
                return response()->json([
                    'success' => false,
                    'message' => 'Document not found.',
                ], 404);
            }

            $retryableStatuses = ['indexing_failed', 'chunking_failed'];

            if (!in_array($document->processing_status, $retryableStatuses)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Document is not in a failed state. Only documents with status "indexing_failed" or "chunking_failed" can be retried.',
                ], 422);
            }

            ProcessDocumentJob::dispatch($document->id);

            return response()->json([
                'success' => true,
                'message' => 'Document processing has been restarted.',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retry document processing.',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
