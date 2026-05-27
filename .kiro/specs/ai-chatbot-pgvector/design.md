# Design Document: AI Chatbot with pgvector

## Overview

This design covers the AI Chatbot feature for the Yatika Corp Document Management System, enabling natural language document search powered by PostgreSQL's pgvector extension. The system processes uploaded documents through a pipeline of text extraction → chunking → embedding → vector storage, then provides a conversational chatbot interface for semantic document search.

The architecture integrates with the existing Laravel repository pattern, MinIO file storage, and RBAC system. It introduces new services for chunking, embedding generation, and chatbot interaction, all communicating through Laravel's queue system for async processing.

Key design decisions:
- **PostgreSQL + pgvector** over dedicated vector databases (Pinecone, Weaviate) to keep infrastructure simple and leverage existing relational data
- **Async pipeline** via Laravel Jobs to avoid blocking document uploads
- **text-embedding-3-large** (3072 dimensions) for high-quality embeddings via ai.sumopod.com
- **Cosine similarity** with 0.7 threshold for relevance filtering
- **IVFFlat/HNSW adaptive indexing** based on dataset size

## Architecture

```mermaid
flowchart TB
    subgraph Client
        UI[Chat Interface]
    end

    subgraph Laravel Application
        CC[ChatbotController]
        CS[ChatbotService]
        DP[DocumentProcessorService]
        CK[ChunkingService]
        ES[EmbeddingService]
        VS[VectorSearchService]
    end

    subgraph Queue Workers
        PJ[ProcessDocumentJob]
        EJ[GenerateEmbeddingJob]
        RJ[RetryEmbeddingJob]
    end

    subgraph External Services
        AI[ai.sumopod.com API]
        MN[MinIO Storage]
    end

    subgraph Database
        PG[(PostgreSQL + pgvector)]
    end

    UI -->|POST /api/chat| CC
    CC --> CS
    CS -->|generate query embedding| ES
    CS -->|similarity search| VS
    VS -->|vector query| PG

    DP -->|dispatch| PJ
    PJ -->|extract text| MN
    PJ -->|chunk text| CK
    CK -->|store chunks| PG
    PJ -->|dispatch per chunk| EJ
    EJ -->|call embedding API| AI
    EJ -->|store vector| PG

    RJ -->|scheduled retry| EJ
```

### Component Interaction Flow

```mermaid
sequenceDiagram
    participant U as User
    participant DC as DocumentController
    participant DP as DocumentProcessorService
    participant Q as Queue
    participant CK as ChunkingService
    participant ES as EmbeddingService
    participant AI as ai.sumopod.com
    participant DB as PostgreSQL

    U->>DC: Upload document
    DC->>DP: triggerProcessing(document)
    DP->>DB: Set status = "processing"
    DP->>Q: Dispatch ProcessDocumentJob
    Q->>CK: chunk(document)
    CK->>DB: Store chunks (transaction)
    loop For each chunk
        Q->>ES: generateEmbedding(chunk)
        ES->>AI: POST /v1/embeddings
        AI-->>ES: vector[3072]
        ES->>DB: Store vector
    end
    ES->>DB: Set status = "indexed"
```

## Components and Interfaces

### New Services

#### ChunkingServiceInterface

```php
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
```

#### EmbeddingServiceInterface

```php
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
```

#### VectorSearchServiceInterface

```php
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
```

#### ChatbotServiceInterface

```php
<?php

namespace App\Services\Interfaces;

interface ChatbotServiceInterface
{
    /**
     * Process a chat message and return search results or guidance.
     *
     * @param string $message User message (1-1000 chars)
     * @param string $sessionId Conversation session identifier
     * @param int $userId Authenticated user ID
     * @return array{type: string, message: string, results?: array, language: string}
     * @throws \App\Exceptions\ChatbotException
     */
    public function processMessage(string $message, string $sessionId, int $userId): array;

    /**
     * Get conversation history for a session.
     *
     * @param string $sessionId
     * @param int $limit Max messages to return (default 50)
     * @return array
     */
    public function getHistory(string $sessionId, int $limit = 50): array;
}
```

#### DocumentProcessorServiceInterface

```php
<?php

namespace App\Services\Interfaces;

interface DocumentProcessorServiceInterface
{
    /**
     * Trigger async processing pipeline for a document.
     *
     * @param int $documentId
     * @return void
     */
    public function triggerProcessing(int $documentId): void;

    /**
     * Retry processing for a failed document from the failed stage.
     *
     * @param int $documentId
     * @return void
     */
    public function retryProcessing(int $documentId): void;
}
```

### New Controllers

#### ChatbotController

```php
// POST /api/chat - Send message
// GET /api/chat/history/{sessionId} - Get conversation history
```

### New Jobs

| Job | Queue | Purpose |
|-----|-------|---------|
| ProcessDocumentJob | document-processing | Orchestrates text extraction + chunking |
| GenerateEmbeddingJob | embeddings | Generates embedding for a single chunk |
| RetryEmbeddingJob | embeddings | Scheduled retry for pending_embedding chunks |

### Service Registration

New bindings in `RepositoryServiceProvider`:

```php
ChunkingServiceInterface::class => ChunkingService::class,
EmbeddingServiceInterface::class => EmbeddingService::class,
VectorSearchServiceInterface::class => VectorSearchService::class,
ChatbotServiceInterface::class => ChatbotService::class,
DocumentProcessorServiceInterface::class => DocumentProcessorService::class,
```

## Data Models

### New Tables

#### `document_chunks`

| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint | PK, auto-increment |
| document_id | bigint | FK → documents.id, NOT NULL |
| sequence_number | integer | NOT NULL |
| total_chunks | integer | NOT NULL |
| content | text | NOT NULL |
| token_count | integer | NOT NULL |
| embedding_status | varchar(20) | DEFAULT 'pending' |
| embedding | vector(3072) | NULLABLE (pgvector type) |
| embedding_attempts | integer | DEFAULT 0 |
| last_embedding_attempt_at | timestamp | NULLABLE |
| created_at | timestamp | |
| updated_at | timestamp | |

**Indexes:**
- `idx_chunks_document_id` on (document_id)
- `idx_chunks_embedding_status` on (embedding_status)
- `idx_chunks_embedding_vector` — IVFFlat or HNSW on (embedding) using cosine distance

**Embedding status values:** `pending`, `completed`, `skipped_embedding`, `pending_embedding`, `failed_embedding`

#### `chat_conversations`

| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint | PK, auto-increment |
| session_id | varchar(64) | UNIQUE, NOT NULL |
| user_id | bigint | FK → users.id, NOT NULL |
| created_at | timestamp | |
| updated_at | timestamp | |

#### `chat_messages`

| Column | Type | Constraints |
|--------|------|-------------|
| id | bigint | PK, auto-increment |
| conversation_id | bigint | FK → chat_conversations.id, NOT NULL |
| role | varchar(10) | NOT NULL ('user' or 'assistant') |
| content | text | NOT NULL |
| metadata | jsonb | NULLABLE (search results, etc.) |
| created_at | timestamp | |

**Indexes:**
- `idx_messages_conversation_id` on (conversation_id)
- `idx_messages_created_at` on (created_at)

### Modified Tables

#### `documents` — New columns

| Column | Type | Purpose |
|--------|------|---------|
| processing_status | varchar(20) | Pipeline status: null, processing, indexed, indexing_failed, chunking_failed |
| processing_failed_stage | varchar(30) | Stage where failure occurred |
| processing_error | text | Error message from failed stage |
| processed_at | timestamp | When indexing completed |

### Eloquent Models

```php
// App\Models\DocumentChunk
class DocumentChunk extends Model {
    protected $fillable = [
        'document_id', 'sequence_number', 'total_chunks',
        'content', 'token_count', 'embedding_status',
        'embedding', 'embedding_attempts', 'last_embedding_attempt_at'
    ];

    public function document(): BelongsTo { ... }
}

// App\Models\ChatConversation
class ChatConversation extends Model {
    protected $fillable = ['session_id', 'user_id'];
    public function messages(): HasMany { ... }
    public function user(): BelongsTo { ... }
}

// App\Models\ChatMessage
class ChatMessage extends Model {
    protected $fillable = ['conversation_id', 'role', 'content', 'metadata'];
    protected $casts = ['metadata' => 'array'];
    public function conversation(): BelongsTo { ... }
}
```

### Vector Search Query Pattern

```sql
-- Cosine similarity search with RBAC scoping
SELECT dc.id, dc.document_id, dc.content,
       1 - (dc.embedding <=> :query_vector) AS similarity
FROM document_chunks dc
JOIN documents d ON d.id = dc.document_id
WHERE dc.embedding_status = 'completed'
  AND d.origin_code = ANY(:allowed_origin_codes)
  AND 1 - (dc.embedding <=> :query_vector) >= :threshold
ORDER BY similarity DESC
LIMIT :limit;
```

## Correctness Properties

*A property is a characteristic or behavior that should hold true across all valid executions of a system — essentially, a formal statement about what the system should do. Properties serve as the bridge between human-readable specifications and machine-verifiable correctness guarantees.*

### Property 1: Chunking produces valid chunks with correct size and overlap

*For any* non-empty text input, the ChunkingService SHALL produce chunks where each chunk contains at most 1000 tokens, consecutive chunks overlap by exactly 200 tokens, every chunk has a correct sequence_number (1-based, sequential), and total_chunks equals the actual number of chunks produced.

**Validates: Requirements 2.1, 2.2**

### Property 2: Vector embedding dimension invariant

*For any* vector embedding stored in the Vector_Store, its dimension SHALL be exactly 3072.

**Validates: Requirements 3.3**

### Property 3: Whitespace-only text skips embedding

*For any* chunk text that consists entirely of whitespace characters (spaces, tabs, newlines, or empty string), the EmbeddingService SHALL mark the chunk as skipped_embedding without making any API call to ai.sumopod.com.

**Validates: Requirements 3.6**

### Property 4: Chat message length validation

*For any* message that is empty, consists only of whitespace, or exceeds 500 characters, the ChatbotService SHALL reject the message and return an appropriate validation error without performing any vector search.

**Validates: Requirements 5.2, 6.7**

### Property 5: Search results limit and ordering

*For any* similarity search query, the VectorSearchService SHALL return at most 10 results, all with cosine similarity score ≥ 0.7, ordered by similarity score in descending order.

**Validates: Requirements 5.3, 6.4**

### Property 6: Search result response completeness

*For any* search result item returned by the ChatbotService, the response SHALL include document_number, title, download_link, discipline_code, document_type_code, and similarity_score (formatted to 2 decimal places in range 0.00–1.00).

**Validates: Requirements 5.4**

### Property 7: Conversation history bounded at 50 messages

*For any* chat session, the stored conversation history SHALL never exceed 50 messages. When a new message would cause the history to exceed 50, the oldest messages SHALL be discarded first.

**Validates: Requirements 6.2**

## Error Handling

### Pipeline Failure Strategy

| Stage | Error Action | Recovery |
|-------|-------------|----------|
| Text extraction | Mark as `indexing_failed`, log error, preserve file in MinIO | Manual retry from extraction stage |
| Chunking | Rollback all chunks (transaction), mark `chunking_failed` | Manual retry from chunking stage |
| Embedding (single chunk) | Mark chunk as `pending_embedding`, retry with exponential backoff | Scheduled job retries up to 5 times total |
| Embedding (all retries failed) | Mark chunk as `failed_embedding` permanently | Admin investigation required |
| Vector storage | Mark `indexing_failed`, preserve existing data | Manual retry |
| Index rebuild | Keep old index, log error | Auto-retry on next optimization cycle |

### Timeout Configuration

| Operation | Timeout | Retry Strategy |
|-----------|---------|---------------|
| PostgreSQL connection | 5 seconds | Log error with host details |
| AI API embedding call | 30 seconds | 3 retries, exponential backoff (2s, 4s, 8s) |
| Document chunking | 60 seconds | Mark as chunking_failed |
| Chat response | 5 seconds total | Return timeout error message |
| Chatbot processing | 30 seconds | Return error and ask user to retry |

### Error Response Format

```json
{
    "success": false,
    "type": "service_unavailable|validation_error|timeout",
    "message": "Human-readable error in detected language (ID/EN)",
    "retry_available": true
}
```

## Testing Strategy

### Property-Based Tests (PBT)

**Library:** [PHPUnit with `innmind/black-box`](https://github.com/Innmind/BlackBox) for property-based testing in PHP.

Each property test runs minimum 100 iterations with randomized inputs.

**Tag format:** `Feature: ai-chatbot-pgvector, Property {N}: {description}`

| Property | Test Target | Generator Strategy |
|----------|------------|-------------------|
| 1 | `ChunkingService::splitText()` | Random text strings (1–50,000 chars), verify chunk tokens ≤ 1000, overlap = 200, metadata correct |
| 2 | `EmbeddingService::generateEmbedding()` | Mock AI API returning vectors, verify stored dimension = 3072 |
| 3 | `EmbeddingService::processChunkEmbedding()` | Generate whitespace-only strings (spaces, tabs, \n, mixed), verify no API call + status = skipped |
| 4 | `ChatbotService::processMessage()` | Generate empty strings, whitespace strings, strings > 500 chars, verify rejection |
| 5 | `VectorSearchService::searchSimilar()` | Generate random vectors + mock DB results with varying scores, verify limit ≤ 10, all ≥ 0.7, descending order |
| 6 | `ChatbotService::processMessage()` | Generate valid queries with mock results, verify all required fields present in response |
| 7 | `ChatbotService::processMessage()` | Generate 51+ messages for a session, verify history never exceeds 50 |

### Unit Tests (Example-Based)

- ChunkingService: empty document handling, unsupported format, rollback on failure
- EmbeddingService: retry logic timing (2s, 4s, 8s), max 5 total attempts, pending → failed transition
- DocumentProcessorService: status transitions (processing → indexed, processing → indexing_failed)
- ChatbotService: bilingual response detection, non-search message guidance, service unavailability error
- VectorSearchService: no results above threshold message, index type selection (IVFFlat vs HNSW)

### Integration Tests

- Full pipeline: upload → chunking → embedding → search (end-to-end)
- PostgreSQL pgvector extension verification
- MinIO file preservation on pipeline failure
- RBAC-scoped vector search (user can only find documents within allowed origin codes)
- Vector index rebuild without service interruption

### Migration Tests

- Row count parity between MySQL and PostgreSQL
- Foreign key constraint verification
- Index existence verification
- pgvector extension activation
