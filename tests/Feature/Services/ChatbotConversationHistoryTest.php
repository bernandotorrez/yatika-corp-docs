<?php

use App\Models\ChatConversation;
use App\Models\ChatMessage;
use App\Models\User;
use App\Services\ChatbotService;
use App\Services\Interfaces\EmbeddingServiceInterface;
use App\Services\Interfaces\RBACServiceInterface;
use App\Services\Interfaces\VectorSearchServiceInterface;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->service = new ChatbotService(
        Mockery::mock(EmbeddingServiceInterface::class),
        Mockery::mock(VectorSearchServiceInterface::class),
        Mockery::mock(RBACServiceInterface::class),
    );
    $this->user = User::factory()->create();
    $this->sessionId = 'test-session-' . uniqid();
});

describe('storeMessage', function () {
    it('creates a conversation and stores a message', function () {
        $this->service->storeMessage($this->sessionId, $this->user->id, 'user', 'Hello chatbot');

        $conversation = ChatConversation::where('session_id', $this->sessionId)->first();
        expect($conversation)->not->toBeNull();
        expect($conversation->user_id)->toBe($this->user->id);
        expect($conversation->messages()->count())->toBe(1);

        $message = $conversation->messages()->first();
        expect($message->role)->toBe('user');
        expect($message->content)->toBe('Hello chatbot');
        expect($message->metadata)->toBeNull();
    });

    it('reuses existing conversation for same session_id', function () {
        $this->service->storeMessage($this->sessionId, $this->user->id, 'user', 'First message');
        $this->service->storeMessage($this->sessionId, $this->user->id, 'assistant', 'Response');

        expect(ChatConversation::where('session_id', $this->sessionId)->count())->toBe(1);

        $conversation = ChatConversation::where('session_id', $this->sessionId)->first();
        expect($conversation->messages()->count())->toBe(2);
    });

    it('stores metadata when provided', function () {
        $metadata = ['results' => [['doc_id' => 1, 'score' => 0.85]]];
        $this->service->storeMessage($this->sessionId, $this->user->id, 'assistant', 'Found documents', $metadata);

        $message = ChatConversation::where('session_id', $this->sessionId)->first()->messages()->first();
        expect($message->metadata)->toBe($metadata);
    });
});

describe('enforceMessageLimit', function () {
    it('does not delete messages when count is within limit', function () {
        // Store 50 messages (exactly at limit)
        for ($i = 1; $i <= 50; $i++) {
            $this->service->storeMessage($this->sessionId, $this->user->id, 'user', "Message $i");
        }

        $conversation = ChatConversation::where('session_id', $this->sessionId)->first();
        expect($conversation->messages()->count())->toBe(50);
    });

    it('discards oldest messages when exceeding 50 limit', function () {
        // Store 52 messages
        for ($i = 1; $i <= 52; $i++) {
            $this->service->storeMessage($this->sessionId, $this->user->id, 'user', "Message $i");
        }

        $conversation = ChatConversation::where('session_id', $this->sessionId)->first();
        expect($conversation->messages()->count())->toBe(50);

        // The oldest 2 messages should be gone; remaining starts from "Message 3"
        $oldest = $conversation->messages()->orderBy('created_at', 'asc')->first();
        expect($oldest->content)->toBe('Message 3');
    });
});

describe('getHistory', function () {
    it('returns empty array for non-existent session', function () {
        $history = $this->service->getHistory('non-existent-session');
        expect($history)->toBe([]);
    });

    it('returns messages ordered by created_at ascending', function () {
        $this->service->storeMessage($this->sessionId, $this->user->id, 'user', 'First');
        $this->service->storeMessage($this->sessionId, $this->user->id, 'assistant', 'Second');
        $this->service->storeMessage($this->sessionId, $this->user->id, 'user', 'Third');

        $history = $this->service->getHistory($this->sessionId);

        expect($history)->toHaveCount(3);
        expect($history[0]['content'])->toBe('First');
        expect($history[0]['role'])->toBe('user');
        expect($history[1]['content'])->toBe('Second');
        expect($history[1]['role'])->toBe('assistant');
        expect($history[2]['content'])->toBe('Third');
    });

    it('returns at most the specified limit of messages', function () {
        for ($i = 1; $i <= 10; $i++) {
            $this->service->storeMessage($this->sessionId, $this->user->id, 'user', "Message $i");
        }

        $history = $this->service->getHistory($this->sessionId, 5);
        expect($history)->toHaveCount(5);
    });

    it('includes all required fields in response', function () {
        $this->service->storeMessage($this->sessionId, $this->user->id, 'user', 'Test message');

        $history = $this->service->getHistory($this->sessionId);

        expect($history[0])->toHaveKeys(['role', 'content', 'metadata', 'created_at']);
    });
});
