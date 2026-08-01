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
        Schema::create('document_requests', function (Blueprint $table) {

            $table->id();

            // Project
            $table->foreignId('project_id')
                ->constrained('projects')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            // Pemohon
            $table->foreignId('pemohon_id')
                ->constrained('users')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            // Nomor Permohonan
            $table->string('request_number', 50)->unique();

            // Judul
            $table->string('title');

            // Deskripsi
            $table->text('description')->nullable();

            // Status Workflow
            $table->enum('status', [
                'draft',
                'submitted',
                'revision',
                'approved',
                'rejected',
            ])->default('draft');

            // Jumlah revisi
            $table->unsignedInteger('revision_count')->default(0);

            // Tanggal Workflow
            $table->timestamp('submitted_at')->nullable();

            $table->timestamp('approved_at')->nullable();

            $table->timestamp('rejected_at')->nullable();

            $table->timestamps();

            // Index
            $table->index('status');
            $table->index('project_id');
            $table->index('pemohon_id');
            $table->index('submitted_at');

        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('document_requests');
    }
};
