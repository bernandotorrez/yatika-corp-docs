<?php

namespace App\Exceptions;

use Illuminate\Http\JsonResponse;
use RuntimeException;

class ChatbotException extends RuntimeException
{
    private string $type;
    private bool $retryable;

    public function __construct(string $message, string $type = 'service_unavailable', bool $retryAvailable = true)
    {
        parent::__construct($message);
        $this->type = $type;
        $this->retryable = $retryAvailable;
    }

    public function retryAvailable(): bool
    {
        return $this->retryable;
    }

    public function render(): JsonResponse
    {
        return response()->json([
            'success' => false,
            'type' => $this->type,
            'message' => $this->getMessage(),
            'retry_available' => $this->retryAvailable(),
        ], 503);
    }
}
