<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Enable the pgvector extension for vector embedding storage and similarity search.
     */
    public function up(): void
    {
        // pgvector extension is only available on PostgreSQL
        if (DB::connection()->getDriverName() !== 'pgsql') {
            return;
        }

        DB::statement('CREATE EXTENSION IF NOT EXISTS vector');

        // Verify the extension was activated successfully
        $result = DB::select("SELECT extname FROM pg_extension WHERE extname = 'vector'");

        if (empty($result)) {
            throw new \RuntimeException(
                'Failed to enable pgvector extension. Ensure pgvector is installed on the PostgreSQL server.'
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement('DROP EXTENSION IF EXISTS vector');
    }
};
