<?php

namespace App\Services;

use App\Exceptions\EmbeddingException;
use App\Models\DocumentChunk;
use App\Services\Interfaces\EmbeddingServiceInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class EmbeddingService implements EmbeddingServiceInterface
{
    private const API_URL = 'https://ai.sumopod.com/v1/embeddings';
    private const MODEL = 'text-embedding-3-large';
    private const TIMEOUT_SECONDS = 30;
    private const MAX_RETRIES = 3;
    private const BASE_BACKOFF_SECONDS = 2;
    private const MAX_TOTAL_ATTEMPTS = 5;

    /**
     * Generate embedding vector for a text string.
     *
     * @param string $text
     * @return array<float> Vector of 3072 dimensions
     * @throws EmbeddingException
     */
    public function generateEmbedding(string $text): array
    {
        $apiKey = config('services.ai_api.key');

        if (empty($apiKey)) {
            throw new EmbeddingException('AI API key is not configured.', 'configuration_error');
        }

        $response = Http::timeout(self::TIMEOUT_SECONDS)
            ->withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
            ])
            ->post(self::API_URL, [
                'input' => $text,
                'model' => self::MODEL,
            ]);

        if ($response->failed()) {
            throw new EmbeddingException(
                'AI API request failed with status: ' . $response->status(),
                'service_unavailable'
            );
        }

        $data = $response->json();

        if (!isset($data['data'][0]['embedding']) || !is_array($data['data'][0]['embedding'])) {
            throw new EmbeddingException(
                'Invalid response format from AI API.',
                'embedding_error'
            );
        }

        return $data['data'][0]['embedding'];
    }

    /**
     * Process embedding for a specific chunk.
     *
     * Skips whitespace-only chunks, calls API with retry logic (3 retries, exponential backoff 2s, 4s, 8s).
     *
     * @param int $chunkId
     * @return void
     */
    public function processChunkEmbedding(int $chunkId): void
    {
        $chunk = DocumentChunk::findOrFail($chunkId);

        // Skip whitespace-only or empty content
        if (empty(trim($chunk->content))) {
            $chunk->update(['embedding_status' => 'skipped_embedding']);

            Log::info('Chunk skipped embedding due to empty/whitespace content.', [
                'chunk_id' => $chunkId,
                'document_id' => $chunk->document_id,
            ]);

            return;
        }

        $lastException = null;

        for ($attempt = 1; $attempt <= self::MAX_RETRIES; $attempt++) {
            try {
                $embedding = $this->generateEmbedding($chunk->content);

                // Store the vector embedding using DB::raw for pgvector
                $vectorString = '[' . implode(',', $embedding) . ']';

                $chunk->update([
                    'embedding' => DB::raw("'" . $vectorString . "'::vector"),
                    'embedding_status' => 'completed',
                    'embedding_attempts' => $chunk->embedding_attempts + $attempt,
                    'last_embedding_attempt_at' => now(),
                ]);

                Log::info('Chunk embedding generated successfully.', [
                    'chunk_id' => $chunkId,
                    'document_id' => $chunk->document_id,
                    'attempts' => $attempt,
                ]);

                return;
            } catch (\Exception $e) {
                $lastException = $e;

                Log::warning('Embedding attempt failed.', [
                    'chunk_id' => $chunkId,
                    'attempt' => $attempt,
                    'max_retries' => self::MAX_RETRIES,
                    'error' => $e->getMessage(),
                ]);

                if ($attempt < self::MAX_RETRIES) {
                    $backoffSeconds = self::BASE_BACKOFF_SECONDS * pow(2, $attempt - 1);
                    sleep($backoffSeconds);
                }
            }
        }

        // All retries failed — mark as pending_embedding for scheduled retry
        $chunk->update([
            'embedding_status' => 'pending_embedding',
            'embedding_attempts' => $chunk->embedding_attempts + self::MAX_RETRIES,
            'last_embedding_attempt_at' => now(),
        ]);

        Log::error('All embedding retries failed for chunk.', [
            'chunk_id' => $chunkId,
            'document_id' => $chunk->document_id,
            'total_attempts' => $chunk->embedding_attempts + self::MAX_RETRIES,
            'last_error' => $lastException?->getMessage(),
        ]);
    }

    /**
     * Retry failed embeddings via scheduled job.
     *
     * Processes chunks with status pending_embedding that have fewer than 5 total attempts.
     * Marks chunks as failed_embedding permanently after 5 total attempts.
     *
     * @return int Number of chunks retried
     */
    public function retryPendingEmbeddings(): int
    {
        $pendingChunks = DocumentChunk::where('embedding_status', 'pending_embedding')
            ->where('embedding_attempts', '<', self::MAX_TOTAL_ATTEMPTS)
            ->get();

        $retriedCount = 0;

        foreach ($pendingChunks as $chunk) {
            if ($chunk->embedding_attempts >= self::MAX_TOTAL_ATTEMPTS) {
                $chunk->update(['embedding_status' => 'failed_embedding']);

                Log::error('Chunk permanently marked as failed_embedding after max attempts.', [
                    'chunk_id' => $chunk->id,
                    'document_id' => $chunk->document_id,
                    'total_attempts' => $chunk->embedding_attempts,
                ]);

                continue;
            }

            try {
                $embedding = $this->generateEmbedding($chunk->content);

                $vectorString = '[' . implode(',', $embedding) . ']';

                $chunk->update([
                    'embedding' => DB::raw("'" . $vectorString . "'::vector"),
                    'embedding_status' => 'completed',
                    'embedding_attempts' => $chunk->embedding_attempts + 1,
                    'last_embedding_attempt_at' => now(),
                ]);

                Log::info('Pending chunk embedding retried successfully.', [
                    'chunk_id' => $chunk->id,
                    'document_id' => $chunk->document_id,
                ]);
            } catch (\Exception $e) {
                $newAttempts = $chunk->embedding_attempts + 1;
                $status = $newAttempts >= self::MAX_TOTAL_ATTEMPTS
                    ? 'failed_embedding'
                    : 'pending_embedding';

                $chunk->update([
                    'embedding_status' => $status,
                    'embedding_attempts' => $newAttempts,
                    'last_embedding_attempt_at' => now(),
                ]);

                Log::warning('Retry failed for pending chunk.', [
                    'chunk_id' => $chunk->id,
                    'document_id' => $chunk->document_id,
                    'new_attempts' => $newAttempts,
                    'status' => $status,
                    'error' => $e->getMessage(),
                ]);
            }

            $retriedCount++;
        }

        return $retriedCount;
    }
}
