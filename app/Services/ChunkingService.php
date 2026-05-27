<?php

namespace App\Services;

use App\Exceptions\ChunkingException;
use App\Models\Document;
use App\Models\DocumentChunk;
use App\Services\Interfaces\ChunkingServiceInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class ChunkingService implements ChunkingServiceInterface
{
    /**
     * Chunk a document's text content into smaller pieces.
     *
     * Reads the document from MinIO, splits its text into chunks,
     * stores the chunks in a database transaction, and handles errors
     * by marking the document as "chunking_failed".
     *
     * @param Document $document
     * @return Collection<DocumentChunk>
     * @throws ChunkingException
     */
    public function chunkDocument(Document $document): Collection
    {
        // Set 60-second timeout
        $previousTimeLimit = ini_get('max_execution_time');
        set_time_limit(60);

        try {
            // Read document content from MinIO
            $content = $this->readDocumentContent($document);

            // Validate content is not empty
            if (empty(trim($content))) {
                $this->markDocumentFailed($document, 'Document content is empty (0 bytes)');
                throw new ChunkingException(
                    "Document {$document->id} content is empty or unreadable",
                    'empty_document'
                );
            }

            // Split text into chunks
            $chunks = $this->splitText($content);

            if (empty($chunks)) {
                $this->markDocumentFailed($document, 'Chunking produced no chunks');
                throw new ChunkingException(
                    "Document {$document->id} produced no chunks after splitting",
                    'no_chunks'
                );
            }

            // Store chunks in a database transaction
            $storedChunks = DB::transaction(function () use ($document, $chunks) {
                // Delete any existing chunks for this document (in case of retry)
                DocumentChunk::where('document_id', $document->id)->delete();

                $stored = collect();

                foreach ($chunks as $chunk) {
                    $documentChunk = DocumentChunk::create([
                        'document_id' => $document->id,
                        'sequence_number' => $chunk['sequence'],
                        'total_chunks' => $chunk['total'],
                        'content' => $chunk['text'],
                        'token_count' => $this->estimateTokenCount($chunk['text']),
                        'embedding_status' => 'pending',
                    ]);

                    $stored->push($documentChunk);
                }

                return $stored;
            });

            return $storedChunks;
        } catch (ChunkingException $e) {
            throw $e;
        } catch (\Throwable $e) {
            // Rollback any partial chunks and mark document as failed
            DB::rollBack();
            $this->markDocumentFailed($document, $e->getMessage());

            Log::error('Chunking failed for document', [
                'document_id' => $document->id,
                'error' => $e->getMessage(),
            ]);

            throw new ChunkingException(
                "Chunking failed for document {$document->id}: {$e->getMessage()}",
                'chunking_error'
            );
        } finally {
            // Restore previous time limit
            set_time_limit((int) $previousTimeLimit);
        }
    }

    /**
     * Split text into chunks with specified token size and overlap.
     *
     * Uses character-based approximation: 1 token ≈ 4 characters.
     *
     * @param string $text
     * @param int $maxTokens Maximum tokens per chunk (default 1000)
     * @param int $overlap Token overlap between consecutive chunks (default 200)
     * @return array<array{text: string, sequence: int, total: int}>
     */
    public function splitText(string $text, int $maxTokens = 1000, int $overlap = 200): array
    {
        if (empty(trim($text))) {
            return [];
        }

        $maxChars = $maxTokens * 4; // 1 token ≈ 4 characters
        $overlapChars = $overlap * 4;
        $textLength = mb_strlen($text);

        $chunks = [];
        $start = 0;

        while ($start < $textLength) {
            $end = min($start + $maxChars, $textLength);

            // Try to break at a word boundary if we're not at the end
            if ($end < $textLength) {
                $breakPoint = $this->findWordBoundary($text, $start, $end);
                if ($breakPoint > $start) {
                    $end = $breakPoint;
                }
            }

            $chunkText = mb_substr($text, $start, $end - $start);

            if (!empty(trim($chunkText))) {
                $chunks[] = $chunkText;
            }

            // Move start position forward by (chunk size - overlap)
            $step = $end - $start - $overlapChars;
            if ($step <= 0) {
                // Prevent infinite loop: always advance at least 1 character
                $start = $end;
            } else {
                $start += $step;
            }
        }

        // Build result with sequence metadata
        $total = count($chunks);
        $result = [];

        foreach ($chunks as $index => $chunkText) {
            $result[] = [
                'text' => $chunkText,
                'sequence' => $index + 1,
                'total' => $total,
            ];
        }

        return $result;
    }

    /**
     * Read document content from MinIO storage.
     *
     * @param Document $document
     * @return string
     * @throws ChunkingException
     */
    private function readDocumentContent(Document $document): string
    {
        try {
            $content = Storage::disk('minio')->get($document->file_path);

            if ($content === null) {
                $this->markDocumentFailed($document, 'File not found in MinIO storage');
                throw new ChunkingException(
                    "Document {$document->id} file not found at path: {$document->file_path}",
                    'file_not_found'
                );
            }

            return $content;
        } catch (ChunkingException $e) {
            throw $e;
        } catch (\Throwable $e) {
            $this->markDocumentFailed($document, "Cannot read file: {$e->getMessage()}");
            throw new ChunkingException(
                "Cannot read document {$document->id} from MinIO: {$e->getMessage()}",
                'file_unreadable'
            );
        }
    }

    /**
     * Mark a document as chunking_failed.
     *
     * @param Document $document
     * @param string $reason
     * @return void
     */
    private function markDocumentFailed(Document $document, string $reason): void
    {
        try {
            $document->update([
                'processing_status' => 'chunking_failed',
                'processing_failed_stage' => 'chunking',
                'processing_error' => $reason,
            ]);
        } catch (\Throwable $e) {
            Log::error('Failed to update document status', [
                'document_id' => $document->id,
                'error' => $e->getMessage(),
            ]);
        }

        Log::error('Document chunking failed', [
            'document_id' => $document->id,
            'reason' => $reason,
        ]);
    }

    /**
     * Find the nearest word boundary before the end position.
     *
     * @param string $text
     * @param int $start
     * @param int $end
     * @return int
     */
    private function findWordBoundary(string $text, int $start, int $end): int
    {
        // Look backwards from end for a whitespace character
        $searchFrom = $end;
        $minPosition = $start + (int) (($end - $start) * 0.8); // Don't go back more than 20%

        while ($searchFrom > $minPosition) {
            $char = mb_substr($text, $searchFrom - 1, 1);
            if (preg_match('/\s/', $char)) {
                return $searchFrom;
            }
            $searchFrom--;
        }

        // No word boundary found within acceptable range, use the original end
        return $end;
    }

    /**
     * Estimate token count for a text string.
     * Approximation: 1 token ≈ 4 characters.
     *
     * @param string $text
     * @return int
     */
    private function estimateTokenCount(string $text): int
    {
        return (int) ceil(mb_strlen($text) / 4);
    }
}
