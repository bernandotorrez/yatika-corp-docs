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
