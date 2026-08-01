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
        Schema::create('approval_logs', function (Blueprint $table) {

            $table->id();

            // Permohonan yang mengalami perubahan status
            $table->foreignId('document_request_id')
                ->constrained('document_requests')
                ->cascadeOnDelete();

            // User yang melakukan perubahan
            $table->foreignId('user_id')
                ->constrained('users')
                ->restrictOnDelete();

            // Status sebelum perubahan
            $table->string('old_status', 30);

            // Status setelah perubahan
            $table->string('new_status', 30);

            // Catatan / keterangan perubahan
            $table->text('description')->nullable();

            // Informasi request
            $table->ipAddress('ip_address')->nullable();

            $table->text('user_agent')->nullable();

            // Waktu log dibuat
            $table->timestamp('created_at')->useCurrent();

            // Index
            $table->index([
                'document_request_id',
                'created_at'
            ]);

            $table->index('user_id');
            $table->index('new_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('approval_logs');
    }
};
