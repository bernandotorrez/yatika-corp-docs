<?php

namespace App\Services\Interfaces;

interface VectorSearchServiceInterface
{
    /**
     * Search for similar chunks by vector query.
     *
     * @param array<float> $queryVector
     * @param int $limit Maximum results (default 10)
     * @param float $threshold Minimum cosine similarity (default 0.7)
     * @param array<string> $allowedOriginCodes RBAC-scoped origin codes
     * @return array<array{chunk_id: int, document_id: int, similarity: float, text: string}>
     */
    public function searchSimilar(
        array $queryVector,
        int $limit = 10,
        float $threshold = 0.7,
        array $allowedOriginCodes = []
    ): array;

    /**
     * Manage vector index based on chunk count.
     *
     * @return void
     */
    public function optimizeIndex(): void;
}
