<?php

namespace App\Services\Interfaces;

use App\Models\Document;
use Illuminate\Support\Collection;

interface ChunkingServiceInterface
{
    /**
     * Chunk a document's text content into smaller pieces.
     *
     * @param Document $document
     * @return Collection<DocumentChunk> Collection of stored chunks
     * @throws \App\Exceptions\ChunkingException
     */
    public function chunkDocument(Document $document): Collection;

    /**
     * Split text into chunks with specified token size and overlap.
     *
     * @param string $text
     * @param int $maxTokens Maximum tokens per chunk (default 1000)
     * @param int $overlap Token overlap between consecutive chunks (default 200)
     * @return array<array{text: string, sequence: int, total: int}>
     */
    public function splitText(string $text, int $maxTokens = 1000, int $overlap = 200): array;
}
