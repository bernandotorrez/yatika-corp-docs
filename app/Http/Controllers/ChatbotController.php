<?php

namespace App\Http\Controllers;

use App\Services\Interfaces\ChatbotServiceInterface;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ChatbotController extends Controller
{
    public function __construct(
        private readonly ChatbotServiceInterface $chatbotService,
    ) {}

    /**
     * Process a chat message and return response.
     */
    public function sendMessage(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'message' => 'required|string|max:1000',
            'session_id' => 'required|string',
        ]);

        $result = $this->chatbotService->processMessage(
            $validated['message'],
            $validated['session_id'],
            auth()->id(),
        );

        return response()->json([
            'success' => true,
            'data' => $result,
        ]);
    }

    /**
     * Get conversation history for a session.
     */
    public function history(string $sessionId): JsonResponse
    {
        $history = $this->chatbotService->getHistory($sessionId);

        return response()->json([
            'success' => true,
            'data' => $history,
        ]);
    }
}
