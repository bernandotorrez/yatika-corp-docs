<?php

namespace App\Jobs;

use App\Models\Document;
use App\Models\DocumentChunk;
use App\Services\Interfaces\EmbeddingServiceInterface;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class GenerateEmbeddingJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public readonly int $chunkId,
        public readonly int $documentId,
    ) {
        $this->onQueue('embeddings');
    }

    /**
     * Execute the job.
     */
    public function handle(EmbeddingServiceInterface $embeddingService): void
    {
        $embeddingService->processChunkEmbedding($this->chunkId);

        $this->checkAndUpdateDocumentStatus();
    }

    /**
     * After processing, check if all chunks for the document are completed (or skipped).
     * If so, update document processing_status to "indexed" and set processed_at.
     */
    private function checkAndUpdateDocumentStatus(): void
    {
        $pendingChunks = DocumentChunk::where('document_id', $this->documentId)
            ->whereNotIn('embedding_status', ['completed', 'skipped_embedding'])
            ->count();

        if ($pendingChunks === 0) {
            Document::where('id', $this->documentId)->update([
                'processing_status' => 'indexed',
                'processed_at' => now(),
            ]);

            Log::info('All chunks processed. Document marked as indexed.', [
                'document_id' => $this->documentId,
            ]);
        }
    }
}
