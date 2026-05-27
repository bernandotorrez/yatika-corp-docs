<?php

namespace App\Services\Interfaces;

interface EmbeddingServiceInterface
{
    /**
     * Generate embedding vector for a text string.
     *
     * @param string $text
     * @return array<float> Vector of 3072 dimensions
     * @throws \App\Exceptions\EmbeddingException
     */
    public function generateEmbedding(string $text): array;

    /**
     * Process embedding for a specific chunk.
     *
     * @param int $chunkId
     * @return void
     */
    public function processChunkEmbedding(int $chunkId): void;

    /**
     * Retry failed embeddings via scheduled job.
     *
     * @return int Number of chunks retried
     */
    public function retryPendingEmbeddings(): int;
}
