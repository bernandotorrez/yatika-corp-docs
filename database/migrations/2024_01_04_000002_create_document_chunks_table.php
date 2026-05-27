<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Create the document_chunks table for storing chunked document content
     * and their vector embeddings for similarity search.
     */
    public function up(): void
    {
        Schema::create('document_chunks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_id')->constrained('documents')->onDelete('cascade');
            $table->integer('sequence_number');
            $table->integer('total_chunks');
            $table->text('content');
            $table->integer('token_count');
            $table->string('embedding_status', 20)->default('pending');
            $table->integer('embedding_attempts')->default(0);
            $table->timestamp('last_embedding_attempt_at')->nullable();
            $table->timestamps();

            // Indexes
            $table->index('document_id', 'idx_chunks_document_id');
            $table->index('embedding_status', 'idx_chunks_embedding_status');
        });

        // Add the vector(3072) column using raw SQL since Laravel doesn't support pgvector types natively
        if (DB::connection()->getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE document_chunks ADD COLUMN embedding vector(3072)');
        } else {
            // For non-PostgreSQL (e.g., SQLite in tests), use a text column as placeholder
            Schema::table('document_chunks', function (Blueprint $table) {
                $table->text('embedding')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('document_chunks');
    }
};
