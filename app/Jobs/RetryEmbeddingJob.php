<?php

namespace App\Jobs;

use App\Services\Interfaces\EmbeddingServiceInterface;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class RetryEmbeddingJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        $this->onQueue('embeddings');
    }

    /**
     * Execute the job.
     */
    public function handle(EmbeddingServiceInterface $embeddingService): void
    {
        Log::info('RetryEmbeddingJob started: processing pending embedding chunks.');

        $retriedCount = $embeddingService->retryPendingEmbeddings();

        Log::info('RetryEmbeddingJob completed.', [
            'chunks_retried' => $retriedCount,
        ]);
    }
}
