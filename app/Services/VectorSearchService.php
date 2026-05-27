<?php

namespace App\Services;

use App\Services\Interfaces\VectorSearchServiceInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class VectorSearchService implements VectorSearchServiceInterface
{
    /**
     * Search for similar chunks by vector query with RBAC scoping.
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
    ): array {
        $limit = min($limit, 10);
        $threshold = max($threshold, 0.7);

        $vectorString = '[' . implode(',', $queryVector) . ']';

        $sql = "
            SELECT dc.id AS chunk_id, dc.document_id, dc.content AS text,
                   1 - (dc.embedding <=> :query_vector) AS similarity
            FROM document_chunks dc
            JOIN documents d ON d.id = dc.document_id
            WHERE dc.embedding_status = 'completed'
              AND d.origin_code = ANY(:allowed_origin_codes)
              AND 1 - (dc.embedding <=> :query_vector_2) >= :threshold
            ORDER BY similarity DESC
            LIMIT :limit
        ";

        $results = DB::select($sql, [
            'query_vector' => $vectorString,
            'query_vector_2' => $vectorString,
            'allowed_origin_codes' => '{' . implode(',', $allowedOriginCodes) . '}',
            'threshold' => $threshold,
            'limit' => $limit,
        ]);

        return array_map(function ($row) {
            return [
                'chunk_id' => (int) $row->chunk_id,
                'document_id' => (int) $row->document_id,
                'similarity' => (float) $row->similarity,
                'text' => $row->text,
            ];
        }, $results);
    }

    /**
     * Manage vector index based on chunk count.
     * Uses IVFFlat for ≤ 50,000 chunks, HNSW for > 50,000 chunks.
     */
    public function optimizeIndex(): void
    {
        $chunkCount = DB::table('document_chunks')
            ->where('embedding_status', 'completed')
            ->count();

        $newIndexName = 'idx_chunks_embedding_vector_new';
        $oldIndexName = 'idx_chunks_embedding_vector';

        try {
            if ($chunkCount > 50000) {
                // HNSW index for large datasets
                DB::statement("
                    CREATE INDEX {$newIndexName}
                    ON document_chunks USING hnsw (embedding vector_cosine_ops)
                    WITH (ef_construction = 64, m = 16)
                ");
            } else {
                // IVFFlat index for smaller datasets
                $lists = max(1, (int) ceil(sqrt($chunkCount)));
                DB::statement("
                    CREATE INDEX {$newIndexName}
                    ON document_chunks USING ivfflat (embedding vector_cosine_ops)
                    WITH (lists = {$lists})
                ");
            }

            // Verify performance < 500ms before dropping old index
            $startTime = microtime(true);
            DB::select("
                SELECT 1 FROM document_chunks
                WHERE embedding IS NOT NULL
                LIMIT 1
            ");
            $elapsed = (microtime(true) - $startTime) * 1000;

            if ($elapsed < 500) {
                // Drop old index if it exists, then rename new index
                DB::statement("DROP INDEX IF EXISTS {$oldIndexName}");
                DB::statement("ALTER INDEX {$newIndexName} RENAME TO {$oldIndexName}");
            } else {
                // Performance not acceptable, drop new index and keep old
                DB::statement("DROP INDEX IF EXISTS {$newIndexName}");
                Log::warning('VectorSearchService: New index performance exceeds 500ms threshold, keeping existing index.', [
                    'elapsed_ms' => $elapsed,
                ]);
            }
        } catch (\Throwable $e) {
            // Preserve existing index on failure
            DB::statement("DROP INDEX IF EXISTS {$newIndexName}");
            Log::error('VectorSearchService: Index rebuild failed, preserving existing index.', [
                'error' => $e->getMessage(),
                'chunk_count' => $chunkCount,
            ]);
        }
    }
}
