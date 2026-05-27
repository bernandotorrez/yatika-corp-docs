<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            // Add foreign key columns (nullable to allow migration on existing data)
            $table->foreignId('discipline_code_id')->nullable()->after('document_category')->constrained('discipline_codes');
            $table->foreignId('document_type_code_id')->nullable()->after('discipline_code_id')->constrained('document_type_codes');
            $table->foreignId('system_area_code_id')->nullable()->after('system_area_code')->constrained('system_area_codes');
        });
    }

    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->dropConstrainedForeignId('discipline_code_id');
            $table->dropConstrainedForeignId('document_type_code_id');
            $table->dropConstrainedForeignId('system_area_code_id');
        });
    }
};
