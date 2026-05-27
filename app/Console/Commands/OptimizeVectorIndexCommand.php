<?php

namespace App\Console\Commands;

use App\Services\Interfaces\VectorSearchServiceInterface;
use Illuminate\Console\Command;

class OptimizeVectorIndexCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'chatbot:optimize-index';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Optimize the vector search index based on current chunk count (IVFFlat/HNSW)';

    /**
     * Execute the console command.
     */
    public function handle(VectorSearchServiceInterface $vectorSearchService): int
    {
        $this->info('Starting vector index optimization...');

        try {
            $vectorSearchService->optimizeIndex();
            $this->info('Vector index optimization completed successfully.');

            return self::SUCCESS;
        } catch (\Throwable $e) {
            $this->error('Vector index optimization failed: ' . $e->getMessage());

            return self::FAILURE;
        }
    }
}
