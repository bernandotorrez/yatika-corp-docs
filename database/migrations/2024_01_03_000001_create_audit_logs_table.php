<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('user_name')->comment('Snapshot nama user saat event');
            $table->string('action')->comment('create, update, delete, approve, reject, login, logout, toggle, deactivate');
            $table->string('entity_type')->comment('Nama model/entitas: Document, Company, Role, DisciplineCode, dll.');
            $table->unsignedBigInteger('entity_id')->nullable()->comment('ID record yang diubah');
            $table->string('description')->comment('Ringkasan aksi dalam bahasa manusia');
            $table->json('old_values')->nullable()->comment('Nilai sebelum perubahan');
            $table->json('new_values')->nullable()->comment('Nilai setelah perubahan');
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};
