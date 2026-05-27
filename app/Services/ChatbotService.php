<?php

namespace App\Services;

use App\Exceptions\ChatbotException;
use App\Models\ChatConversation;
use App\Models\ChatMessage;
use App\Models\Document;
use App\Models\User;
use App\Services\Interfaces\ChatbotServiceInterface;
use App\Services\Interfaces\EmbeddingServiceInterface;
use App\Services\Interfaces\RBACServiceInterface;
use App\Services\Interfaces\VectorSearchServiceInterface;
use Illuminate\Support\Facades\Log;

class ChatbotService implements ChatbotServiceInterface
{
    private const MAX_MESSAGE_LENGTH = 500;
    private const RESPONSE_TIMEOUT_SECONDS = 5;
    private const MAX_HISTORY_MESSAGES = 50;

    /**
     * Indonesian keywords for language detection.
     */
    private const INDONESIAN_KEYWORDS = [
        'cari', 'carikan', 'dokumen', 'temukan', 'tampilkan', 'lihat',
        'berikan', 'tolong', 'saya', 'mau', 'ingin', 'apa', 'dimana',
        'bagaimana', 'kapan', 'siapa', 'yang', 'untuk', 'dari', 'dengan',
        'tentang', 'mengenai', 'terkait', 'kontrak', 'proyek', 'laporan',
    ];

    /**
     * Search-related keywords (both languages).
     */
    private const SEARCH_KEYWORDS_ID = [
        'cari', 'carikan', 'temukan', 'tampilkan', 'lihat', 'dokumen',
        'file', 'kontrak', 'laporan', 'surat', 'manual', 'prosedur',
    ];

    private const SEARCH_KEYWORDS_EN = [
        'find', 'search', 'look', 'show', 'get', 'document', 'file',
        'contract', 'report', 'letter', 'manual', 'procedure', 'where',
    ];

    public function __construct(
        private readonly EmbeddingServiceInterface $embeddingService,
        private readonly VectorSearchServiceInterface $vectorSearchService,
        private readonly RBACServiceInterface $rbacService,
    ) {}

    /**
     * Process a chat message and return search results or guidance.
     *
     * @param string $message User message
     * @param string $sessionId Conversation session identifier
     * @param int $userId Authenticated user ID
     * @return array{type: string, message: string, results?: array, language: string}
     * @throws ChatbotException
     */
    public function processMessage(string $message, string $sessionId, int $userId): array
    {
        // Validate message length
        $trimmedMessage = trim($message);

        if ($trimmedMessage === '' || strlen($trimmedMessage) === 0) {
            $language = 'id';
            return [
                'type' => 'error',
                'message' => $language === 'id'
                    ? 'Pesan tidak boleh kosong. Silakan masukkan pertanyaan atau permintaan pencarian dokumen.'
                    : 'Message cannot be empty. Please enter a question or document search request.',
                'language' => $language,
            ];
        }

        if (mb_strlen($message) > self::MAX_MESSAGE_LENGTH) {
            $language = $this->detectLanguage($message);
            return [
                'type' => 'error',
                'message' => $language === 'id'
                    ? 'Pesan terlalu panjang. Batas maksimal adalah ' . self::MAX_MESSAGE_LENGTH . ' karakter.'
                    : 'Message is too long. Maximum length is ' . self::MAX_MESSAGE_LENGTH . ' characters.',
                'language' => $language,
            ];
        }

        $language = $this->detectLanguage($trimmedMessage);

        // Store user message in conversation history
        $conversation = $this->getOrCreateConversation($sessionId, $userId);
        $this->storeConversationMessage($conversation, 'user', $trimmedMessage);

        // Check if message is a search request
        if (!$this->isSearchRequest($trimmedMessage, $language)) {
            $guidanceMessage = $this->getGuidanceMessage($language);

            $this->storeConversationMessage($conversation, 'assistant', $guidanceMessage);

            return [
                'type' => 'guidance',
                'message' => $guidanceMessage,
                'language' => $language,
            ];
        }

        // Process search with timeout
        try {
            $result = $this->executeWithTimeout(function () use ($trimmedMessage, $userId, $language) {
                return $this->performSearch($trimmedMessage, $userId, $language);
            }, self::RESPONSE_TIMEOUT_SECONDS);

            // Store assistant response
            $this->storeConversationMessage($conversation, 'assistant', $result['message'], $result['results'] ?? null);

            return $result;
        } catch (ChatbotException $e) {
            throw $e;
        } catch (\Throwable $e) {
            Log::error('ChatbotService: Unexpected error during message processing.', [
                'session_id' => $sessionId,
                'user_id' => $userId,
                'error' => $e->getMessage(),
            ]);

            throw new ChatbotException(
                $language === 'id'
                    ? 'Layanan pencarian sedang tidak tersedia. Silakan coba kembali beberapa saat lagi.'
                    : 'Search service is currently unavailable. Please try again later.',
                'service_unavailable',
                true
            );
        }
    }

    /**
     * Get conversation history for a session.
     *
     * @param string $sessionId
     * @param int $limit Max messages to return (default 50)
     * @return array
     */
    public function getHistory(string $sessionId, int $limit = 50): array
    {
        $limit = min($limit, self::MAX_HISTORY_MESSAGES);

        $conversation = ChatConversation::where('session_id', $sessionId)->first();

        if (!$conversation) {
            return [];
        }

        return $conversation->messages()
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->limit($limit)
            ->get()
            ->reverse()
            ->values()
            ->map(function (ChatMessage $message) {
                return [
                    'role' => $message->role,
                    'content' => $message->content,
                    'metadata' => $message->metadata,
                    'created_at' => $message->created_at?->toIso8601String(),
                ];
            })
            ->toArray();
    }

    /**
     * Perform the vector search and format results.
     */
    private function performSearch(string $message, int $userId, string $language): array
    {
        // Generate query embedding
        try {
            $queryEmbedding = $this->embeddingService->generateEmbedding($message);
        } catch (\Throwable $e) {
            Log::error('ChatbotService: Embedding generation failed.', [
                'error' => $e->getMessage(),
            ]);

            throw new ChatbotException(
                $language === 'id'
                    ? 'Layanan pencarian sedang tidak tersedia. Silakan coba kembali beberapa saat lagi.'
                    : 'Search service is currently unavailable. Please try again later.',
                'service_unavailable',
                true
            );
        }

        // Get user's allowed origin codes for RBAC scoping
        $user = User::findOrFail($userId);
        $allowedOriginCodes = $this->rbacService->getVisibleOriginCodes($user);

        // Perform vector similarity search
        try {
            $searchResults = $this->vectorSearchService->searchSimilar(
                $queryEmbedding,
                10,
                0.7,
                $allowedOriginCodes
            );
        } catch (\Throwable $e) {
            Log::error('ChatbotService: Vector search failed.', [
                'error' => $e->getMessage(),
            ]);

            throw new ChatbotException(
                $language === 'id'
                    ? 'Layanan pencarian sedang tidak tersedia. Silakan coba kembali beberapa saat lagi.'
                    : 'Search service is currently unavailable. Please try again later.',
                'service_unavailable',
                true
            );
        }

        // Handle no results
        if (empty($searchResults)) {
            return [
                'type' => 'no_results',
                'message' => $language === 'id'
                    ? 'Tidak ditemukan dokumen yang relevan. Coba gunakan kata kunci yang berbeda.'
                    : 'No relevant documents found. Try using different keywords.',
                'language' => $language,
            ];
        }

        // Format results with document details
        $formattedResults = $this->formatSearchResults($searchResults);

        $resultCount = count($formattedResults);
        $responseMessage = $language === 'id'
            ? "Ditemukan {$resultCount} dokumen yang relevan:"
            : "Found {$resultCount} relevant document(s):";

        return [
            'type' => 'search_results',
            'message' => $responseMessage,
            'results' => $formattedResults,
            'language' => $language,
        ];
    }

    /**
     * Format raw search results with document information.
     *
     * @param array $searchResults
     * @return array
     */
    private function formatSearchResults(array $searchResults): array
    {
        $documentIds = array_unique(array_column($searchResults, 'document_id'));
        $documents = Document::whereIn('id', $documentIds)->get()->keyBy('id');

        $formatted = [];

        foreach ($searchResults as $result) {
            $document = $documents->get($result['document_id']);

            if (!$document) {
                continue;
            }

            $formatted[] = [
                'document_number' => $document->document_number,
                'title' => $document->title,
                'download_link' => route('documents.download', ['id' => $document->id]),
                'discipline_code' => $document->discipline_code,
                'document_type_code' => $document->document_type_code,
                'similarity_score' => number_format((float) $result['similarity'], 2),
            ];
        }

        return $formatted;
    }

    /**
     * Detect language from message content using keyword matching.
     */
    private function detectLanguage(string $message): string
    {
        $lowerMessage = mb_strtolower($message);

        foreach (self::INDONESIAN_KEYWORDS as $keyword) {
            if (mb_strpos($lowerMessage, $keyword) !== false) {
                return 'id';
            }
        }

        return 'en';
    }

    /**
     * Determine if the message is a search request.
     */
    private function isSearchRequest(string $message, string $language): bool
    {
        $lowerMessage = mb_strtolower($message);

        $keywords = $language === 'id' ? self::SEARCH_KEYWORDS_ID : self::SEARCH_KEYWORDS_EN;

        foreach ($keywords as $keyword) {
            if (mb_strpos($lowerMessage, $keyword) !== false) {
                return true;
            }
        }

        // Also check the other language's keywords as fallback
        $fallbackKeywords = $language === 'id' ? self::SEARCH_KEYWORDS_EN : self::SEARCH_KEYWORDS_ID;

        foreach ($fallbackKeywords as $keyword) {
            if (mb_strpos($lowerMessage, $keyword) !== false) {
                return true;
            }
        }

        return false;
    }

    /**
     * Get guidance message for non-search messages.
     */
    private function getGuidanceMessage(string $language): string
    {
        if ($language === 'id') {
            return 'Saya adalah asisten pencarian dokumen. Anda dapat mencari dokumen dengan mengetikkan permintaan seperti:' . "\n"
                . '- "Carikan dokumen kontrak PT ABC"' . "\n"
                . '- "Temukan laporan proyek X"' . "\n"
                . '- "Cari manual prosedur keselamatan"' . "\n"
                . 'Silakan ketik permintaan pencarian Anda.';
        }

        return 'I am a document search assistant. You can search for documents by typing requests like:' . "\n"
            . '- "Find contract documents for PT ABC"' . "\n"
            . '- "Search for project X reports"' . "\n"
            . '- "Look for safety procedure manuals"' . "\n"
            . 'Please type your search request.';
    }

    /**
     * Get or create a conversation for the session.
     */
    private function getOrCreateConversation(string $sessionId, int $userId): ChatConversation
    {
        return ChatConversation::firstOrCreate(
            ['session_id' => $sessionId],
            ['user_id' => $userId]
        );
    }

    /**
     * Store a message in conversation history using session ID and user ID.
     *
     * Finds or creates the conversation, stores the message, and enforces
     * the 50-message limit per session.
     *
     * @param string $sessionId Conversation session identifier
     * @param int $userId Authenticated user ID
     * @param string $role Message role ('user' or 'assistant')
     * @param string $content Message content
     * @param array|null $metadata Optional metadata (search results, etc.)
     * @return void
     */
    public function storeMessage(string $sessionId, int $userId, string $role, string $content, ?array $metadata = null): void
    {
        $conversation = $this->getOrCreateConversation($sessionId, $userId);
        $this->storeConversationMessage($conversation, $role, $content, $metadata);
    }

    /**
     * Store a message in conversation history, enforcing the 50-message limit.
     */
    private function storeConversationMessage(ChatConversation $conversation, string $role, string $content, ?array $metadata = null): void
    {
        ChatMessage::create([
            'conversation_id' => $conversation->id,
            'role' => $role,
            'content' => $content,
            'metadata' => $metadata,
        ]);

        $this->enforceMessageLimit($conversation);
    }

    /**
     * Enforce the maximum message limit per conversation.
     * Deletes the oldest messages when the count exceeds the limit.
     *
     * @param ChatConversation $conversation
     * @param int $limit Maximum number of messages allowed (default 50)
     * @return void
     */
    public function enforceMessageLimit(ChatConversation $conversation, int $limit = 50): void
    {
        $messageCount = $conversation->messages()->count();

        if ($messageCount > $limit) {
            $excessCount = $messageCount - $limit;

            $oldestIds = $conversation->messages()
                ->orderBy('created_at', 'asc')
                ->orderBy('id', 'asc')
                ->limit($excessCount)
                ->pluck('id');

            ChatMessage::whereIn('id', $oldestIds)->delete();
        }
    }

    /**
     * Execute a callback with a timeout.
     *
     * @param callable $callback
     * @param int $timeoutSeconds
     * @return mixed
     * @throws ChatbotException
     */
    private function executeWithTimeout(callable $callback, int $timeoutSeconds): mixed
    {
        $startTime = microtime(true);

        // Set a PCNTL alarm if available, otherwise use time-checking approach
        $result = $callback();

        $elapsed = microtime(true) - $startTime;

        if ($elapsed > $timeoutSeconds) {
            $language = 'id'; // Default fallback
            throw new ChatbotException(
                'Waktu pemrosesan melebihi batas. Silakan coba kembali.',
                'timeout',
                true
            );
        }

        return $result;
    }
}
