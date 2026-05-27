<?php

namespace App\Jobs;

use App\Models\Document;
use App\Services\Interfaces\ChunkingServiceInterface;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessDocumentJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * The queue this job should be dispatched to.
     *
     * @var string
     */
    public $queue = 'document-processing';

    /**
     * The number of times the job may be attempted.
     *
     * @var int
     */
    public $tries = 1;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public readonly int $documentId
    ) {}

    /**
     * Execute the job.
     *
     * Orchestrates the document processing pipeline:
     * 1. Set status to "processing"
     * 2. Extract text from MinIO (handled by ChunkingService)
     * 3. Call ChunkingService to split document into chunks
     * 4. Dispatch GenerateEmbeddingJob for each chunk
     */
    public function handle(ChunkingServiceInterface $chunkingService): void
    {
        $document = Document::findOrFail($this->documentId);

        // Step 1: Set status to "processing"
        $document->update([
            'processing_status' => 'processing',
            'processing_failed_stage' => null,
            'processing_error' => null,
        ]);

        Log::info('Document processing started.', [
            'document_id' => $this->documentId,
        ]);

        try {
            // Step 2 & 3: Extract text from MinIO and chunk the document
            $chunks = $chunkingService->chunkDocument($document);

            // Step 4: Dispatch GenerateEmbeddingJob for each chunk
            foreach ($chunks as $chunk) {
                GenerateEmbeddingJob::dispatch($chunk->id, $this->documentId);
            }

            Log::info('Document chunking completed, embedding jobs dispatched.', [
                'document_id' => $this->documentId,
                'chunks_count' => $chunks->count(),
            ]);
        } catch (\Throwable $e) {
            $this->markAsFailed($document, $e);
        }
    }

    /**
     * Handle a job failure.
     */
    public function failed(?\Throwable $exception): void
    {
        $document = Document::find($this->documentId);

        if ($document) {
            $this->markAsFailed($document, $exception);
        }

        Log::error('ProcessDocumentJob failed.', [
            'document_id' => $this->documentId,
            'error' => $exception?->getMessage(),
        ]);
    }

    /**
     * Mark the document as failed with appropriate stage and error message.
     */
    private function markAsFailed(Document $document, ?\Throwable $exception): void
    {
        $stage = $this->determineFailedStage($exception);

        $document->update([
            'processing_status' => 'indexing_failed',
            'processing_failed_stage' => $stage,
            'processing_error' => $exception?->getMessage() ?? 'Unknown error',
        ]);

        Log::error('Document processing failed.', [
            'document_id' => $this->documentId,
            'stage' => $stage,
            'error' => $exception?->getMessage(),
        ]);
    }

    /**
     * Determine the failed stage based on the exception type and message.
     */
    private function determineFailedStage(?\Throwable $exception): string
    {
        if ($exception instanceof \App\Exceptions\ChunkingException) {
            $message = $exception->getMessage();

            // File-related errors indicate text extraction failure
            if (str_contains($message, 'file not found') || str_contains($message, 'Cannot read')) {
                return 'text_extraction';
            }

            return 'chunking';
        }

        return 'text_extraction';
    }
}
