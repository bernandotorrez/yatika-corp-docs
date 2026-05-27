<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->string('document_number')->unique();
            $table->enum('document_category', ['general', 'technical']);
            $table->string('discipline_code');
            $table->string('document_type_code');
            $table->string('origin_code');
            $table->string('project_code')->nullable();
            $table->string('system_area_code')->nullable();
            $table->string('sequence_number', 3);
            $table->string('title');
            $table->string('file_path');
            $table->string('file_mime_type');
            $table->unsignedBigInteger('file_size_bytes');
            $table->enum('status', ['pending', 'approved'])->default('pending');
            $table->foreignId('uploaded_by')->constrained('users')->cascadeOnDelete();
            $table->timestamp('uploaded_at');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
