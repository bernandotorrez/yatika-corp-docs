# Implementation Plan: AI Chatbot with pgvector

## Overview

This implementation plan covers the AI Chatbot feature for the Yatika Corp Document Management System. The approach is incremental: starting with database migration and pgvector setup, then building the processing pipeline (chunking → embedding → vector storage), followed by the chatbot interface and search functionality, and finally index optimization. Each task builds on previous steps to ensure no orphaned code.

## Tasks

- [x] 1. Database migration to PostgreSQL and pgvector setup
  - [x] 1.1 Update Laravel database configuration for PostgreSQL
    - Modify `config/database.php` to add PostgreSQL connection settings
    - Update `.env.example` with PostgreSQL environment variables (DB_CONNECTION, DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD)
    - Ensure existing MySQL migrations are compatible with PostgreSQL syntax
    - _Requirements: 1.1, 1.4_

  - [x] 1.2 Create migration to enable pgvector extension
    - Create a new migration that runs `CREATE EXTENSION IF NOT EXISTS vector`
    - Verify extension activation with a post-migration check
    - _Requirements: 1.3_

  - [x] 1.3 Create migration for `document_chunks` table
    - Create table with columns: id, document_id (FK → documents), sequence_number, total_chunks, content, token_count, embedding_status (default 'pending'), embedding (vector(3072)), embedding_attempts (default 0), last_embedding_attempt_at, timestamps
    - Add indexes: idx_chunks_document_id, idx_chunks_embedding_status
    - _Requirements: 1.1, 2.3, 3.2, 3.3_

  - [x] 1.4 Create migration for `chat_conversations` and `chat_messages` tables
    - Create `chat_conversations` with: id, session_id (unique), user_id (FK → users), timestamps
    - Create `chat_messages` with: id, conversation_id (FK → chat_conversations), role (varchar(10)), content (text), metadata (jsonb), created_at
    - Add indexes: idx_messages_conversation_id, idx_messages_created_at
    - _Requirements: 6.1, 6.2_

  - [x] 1.5 Create migration to add processing columns to `documents` table
    - Add columns: processing_status (varchar(20)), processing_failed_stage (varchar(30)), processing_error (text), processed_at (timestamp)
    - _Requirements: 4.2, 4.3, 4.4_

- [x] 2. Eloquent models and repository layer
  - [x] 2.1 Create DocumentChunk model
    - Create `app/Models/DocumentChunk.php` with fillable fields, casts, and `document()` BelongsTo relationship
    - Add `chunks()` HasMany relationship to existing Document model
    - _Requirements: 2.3, 3.2_

  - [x] 2.2 Create ChatConversation and ChatMessage models
    - Create `app/Models/ChatConversation.php` with fillable fields, `messages()` HasMany, and `user()` BelongsTo relationships
    - Create `app/Models/ChatMessage.php` with fillable fields, metadata cast to array, and `conversation()` BelongsTo relationship
    - _Requirements: 6.1, 6.2_

- [x] 3. Checkpoint - Ensure migrations run and models are correct
  - Ensure all tests pass, ask the user if questions arise.

- [x] 4. Core service interfaces and implementations
  - [x] 4.1 Create service interfaces
    - Create `app/Services/Interfaces/ChunkingServiceInterface.php`
    - Create `app/Services/Interfaces/EmbeddingServiceInterface.php`
    - Create `app/Services/Interfaces/VectorSearchServiceInterface.php`
    - Create `app/Services/Interfaces/ChatbotServiceInterface.php`
    - Create `app/Services/Interfaces/DocumentProcessorServiceInterface.php`
    - Register all bindings in `RepositoryServiceProvider`
    - _Requirements: 2.1, 3.1, 5.1, 6.1, 4.1_

  - [x] 4.2 Implement ChunkingService
    - Create `app/Services/ChunkingService.php` implementing `ChunkingServiceInterface`
    - Implement `splitText()` with max 1000 tokens per chunk and 200 token overlap
    - Implement `chunkDocument()` that reads document content from MinIO, splits text, stores chunks in a database transaction, and updates document status
    - Handle empty/unreadable documents by marking as "chunking_failed"
    - Implement 60-second timeout with rollback on failure
    - _Requirements: 2.1, 2.2, 2.3, 2.4, 2.5_

  - [ ]* 4.3 Write property test for ChunkingService (Property 1)
    - **Property 1: Chunking produces valid chunks with correct size and overlap**
    - Test with random text strings (1–50,000 chars), verify each chunk ≤ 1000 tokens, overlap = 200 tokens, sequence numbers are correct and sequential, total_chunks matches actual count
    - **Validates: Requirements 2.1, 2.2**

  - [x] 4.4 Implement EmbeddingService
    - Create `app/Services/EmbeddingService.php` implementing `EmbeddingServiceInterface`
    - Implement `generateEmbedding()` that calls ai.sumopod.com POST /v1/embeddings with model text-embedding-3-large
    - Implement `processChunkEmbedding()` with whitespace check (skip if empty/whitespace-only), API call with 30s timeout, and retry logic (3 retries, exponential backoff 2s, 4s, 8s)
    - Implement `retryPendingEmbeddings()` for scheduled job (max 5 total attempts before failed_embedding)
    - _Requirements: 3.1, 3.2, 3.3, 3.4, 3.5, 3.6, 3.7_

  - [ ]* 4.5 Write property test for EmbeddingService - dimension invariant (Property 2)
    - **Property 2: Vector embedding dimension invariant**
    - Mock AI API returning vectors, verify stored dimension is exactly 3072
    - **Validates: Requirements 3.3**

  - [ ]* 4.6 Write property test for EmbeddingService - whitespace skip (Property 3)
    - **Property 3: Whitespace-only text skips embedding**
    - Generate whitespace-only strings (spaces, tabs, newlines, mixed, empty), verify no API call made and status = skipped_embedding
    - **Validates: Requirements 3.6**

  - [x] 4.7 Implement VectorSearchService
    - Create `app/Services/VectorSearchService.php` implementing `VectorSearchServiceInterface`
    - Implement `searchSimilar()` with cosine similarity query using pgvector `<=>` operator, RBAC scoping via allowed_origin_codes, threshold filtering (≥ 0.7), limit (max 10), descending order
    - Implement `optimizeIndex()` with adaptive strategy: IVFFlat for ≤ 50,000 chunks, HNSW (ef_construction=64, m=16) for > 50,000 chunks
    - Handle index rebuild failure by preserving existing index
    - _Requirements: 5.3, 7.1, 7.2, 7.3, 7.4, 7.5_

  - [ ]* 4.8 Write property test for VectorSearchService (Property 5)
    - **Property 5: Search results limit and ordering**
    - Generate random vectors and mock DB results with varying scores, verify results ≤ 10, all scores ≥ 0.7, descending order
    - **Validates: Requirements 5.3, 6.4**

- [x] 5. Checkpoint - Ensure core services work correctly
  - Ensure all tests pass, ask the user if questions arise.

- [x] 6. Document processing pipeline (Jobs)
  - [x] 6.1 Create ProcessDocumentJob
    - Create `app/Jobs/ProcessDocumentJob.php` on queue "document-processing"
    - Orchestrate: set status "processing" → extract text from MinIO → call ChunkingService → dispatch GenerateEmbeddingJob per chunk
    - Handle failures: set appropriate failed status and stage
    - _Requirements: 4.1, 4.2, 4.4_

  - [x] 6.2 Create GenerateEmbeddingJob
    - Create `app/Jobs/GenerateEmbeddingJob.php` on queue "embeddings"
    - Call EmbeddingService::processChunkEmbedding() for the given chunk
    - After last chunk completes, update document status to "indexed"
    - _Requirements: 4.3, 3.1, 3.2_

  - [x] 6.3 Create RetryEmbeddingJob (scheduled)
    - Create `app/Jobs/RetryEmbeddingJob.php` on queue "embeddings"
    - Call EmbeddingService::retryPendingEmbeddings() to process pending_embedding chunks
    - Register in Laravel scheduler (e.g., every 5 minutes)
    - _Requirements: 3.5, 3.7_

  - [x] 6.4 Integrate pipeline trigger into DocumentController
    - After successful document upload in existing DocumentController, dispatch ProcessDocumentJob
    - Implement retry endpoint for "indexing_failed" documents (restart from failed stage)
    - _Requirements: 4.1, 4.5_

  - [ ]* 6.5 Write unit tests for document processing pipeline
    - Test status transitions: processing → indexed, processing → indexing_failed, processing → chunking_failed
    - Test retry from failed stage behavior
    - Test file preservation in MinIO on failure
    - _Requirements: 4.2, 4.3, 4.4, 4.5_

- [x] 7. Chatbot service and controller
  - [x] 7.1 Implement ChatbotService
    - Create `app/Services/ChatbotService.php` implementing `ChatbotServiceInterface`
    - Implement `processMessage()`: validate length (1-500 chars, reject empty/whitespace-only), detect language (ID/EN), generate query embedding, perform vector search, format results with document_number, title, download_link, discipline_code, document_type_code, similarity_score (2 decimal places)
    - Handle non-search messages with usage guidance response
    - Handle no results above threshold with suggestion to try different keywords
    - Handle service unavailability with appropriate error message
    - Enforce 5-second response timeout
    - _Requirements: 5.1, 5.2, 5.3, 5.4, 5.5, 5.6, 5.7, 6.3, 6.5, 6.7_

  - [x] 7.2 Implement conversation history management
    - Store messages in chat_messages via ChatConversation model
    - Enforce 50-message limit per session (discard oldest when exceeded)
    - Implement `getHistory()` method returning last 50 messages
    - _Requirements: 6.2_

  - [ ]* 7.3 Write property test for ChatbotService - message validation (Property 4)
    - **Property 4: Chat message length validation**
    - Generate empty strings, whitespace-only strings, strings > 500 chars, verify rejection without vector search
    - **Validates: Requirements 5.2, 6.7**

  - [ ]* 7.4 Write property test for ChatbotService - response completeness (Property 6)
    - **Property 6: Search result response completeness**
    - Generate valid queries with mock results, verify all required fields present: document_number, title, download_link, discipline_code, document_type_code, similarity_score (0.00–1.00 format)
    - **Validates: Requirements 5.4**

  - [ ]* 7.5 Write property test for ChatbotService - history limit (Property 7)
    - **Property 7: Conversation history bounded at 50 messages**
    - Generate 51+ messages for a session, verify history never exceeds 50 messages
    - **Validates: Requirements 6.2**

  - [x] 7.6 Create ChatbotController
    - Create `app/Http/Controllers/ChatbotController.php`
    - Implement `POST /api/chat` endpoint: validate request, call ChatbotService::processMessage(), return response
    - Implement `GET /api/chat/history/{sessionId}` endpoint: call ChatbotService::getHistory()
    - Add routes to `routes/api.php` with auth middleware
    - _Requirements: 6.1, 5.1_

- [x] 8. Checkpoint - Ensure chatbot functionality works end-to-end
  - Ensure all tests pass, ask the user if questions arise.

- [x] 9. Vector index optimization
  - [x] 9.1 Implement adaptive vector indexing
    - In VectorSearchService::optimizeIndex(), implement IVFFlat index creation for ≤ 50,000 chunks
    - Implement HNSW index creation (ef_construction=64, m=16) for > 50,000 chunks
    - Verify search performance < 500ms after index creation before removing old index
    - Handle rebuild failure by preserving existing index and logging error
    - _Requirements: 7.1, 7.2, 7.3, 7.4, 7.5_

  - [x] 9.2 Create scheduled command for index optimization
    - Create an Artisan command `chatbot:optimize-index` that calls VectorSearchService::optimizeIndex()
    - Register in Laravel scheduler for periodic execution
    - _Requirements: 7.1, 7.3_

- [x] 10. Exception classes and error handling
  - [x] 10.1 Create custom exception classes
    - Create `app/Exceptions/ChunkingException.php`
    - Create `app/Exceptions/EmbeddingException.php`
    - Create `app/Exceptions/ChatbotException.php`
    - Implement structured error response format: `{success: false, type, message, retry_available}`
    - _Requirements: 2.4, 2.5, 3.4, 3.5, 5.6, 6.6_

- [x] 11. Final checkpoint - Ensure all tests pass
  - Ensure all tests pass, ask the user if questions arise.

## Notes

- Tasks marked with `*` are optional and can be skipped for faster MVP
- Each task references specific requirements for traceability
- Checkpoints ensure incremental validation
- Property tests validate universal correctness properties from the design document
- Unit tests validate specific examples and edge cases
- The implementation uses PHP/Laravel following the existing project patterns (repository pattern, service interfaces, job queues)
- pgvector extension must be installed on the PostgreSQL server before running migrations

## Task Dependency Graph

```json
{
  "waves": [
    { "id": 0, "tasks": ["1.1", "1.2"] },
    { "id": 1, "tasks": ["1.3", "1.4", "1.5"] },
    { "id": 2, "tasks": ["2.1", "2.2"] },
    { "id": 3, "tasks": ["4.1", "10.1"] },
    { "id": 4, "tasks": ["4.2", "4.4", "4.7"] },
    { "id": 5, "tasks": ["4.3", "4.5", "4.6", "4.8"] },
    { "id": 6, "tasks": ["6.1", "6.2", "6.3"] },
    { "id": 7, "tasks": ["6.4", "6.5"] },
    { "id": 8, "tasks": ["7.1", "7.2"] },
    { "id": 9, "tasks": ["7.3", "7.4", "7.5", "7.6"] },
    { "id": 10, "tasks": ["9.1"] },
    { "id": 11, "tasks": ["9.2"] }
  ]
}
```
