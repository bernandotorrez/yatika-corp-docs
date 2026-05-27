<?php

namespace App\Exceptions;

use Illuminate\Http\JsonResponse;
use RuntimeException;

class EmbeddingException extends RuntimeException
{
    private string $type;

    public function __construct(string $message, string $type = 'embedding_error')
    {
        parent::__construct($message);
        $this->type = $type;
    }

    public function retryAvailable(): bool
    {
        return true;
    }

    public function render(): JsonResponse
    {
        return response()->json([
            'success' => false,
            'type' => $this->type,
            'message' => $this->getMessage(),
            'retry_available' => $this->retryAvailable(),
        ], 500);
    }
}
