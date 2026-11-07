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
        Schema::create('internship_logbooks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_log_id')->constrained('application_logs')->cascadeOnDelete();
            
            // Periode & Beban Jam Kerja
            $table->unsignedTinyInteger('week_number'); // Minggu ke-1 s.d. 24
            $table->date('activity_date');
            $table->unsignedSmallInteger('hours_spent')->default(40); // Beban jam riil (standar 40 jam/minggu)
            
            // Uraian Aktivitas & Penyelarasan Capaian Pembelajaran (CPL)
            $table->string('phase_milestone'); // Misal: "Fase 1: Onboarding & Arsitektur"
            $table->string('activity_title');
            $table->text('activity_description');
            $table->string('artifact_url')->nullable(); // Tautan PR GitHub / Figma / Dokumen Staging
            $table->json('competency_tags')->nullable(); // Tag kompetensi teknis (misal: ["REST API", "PostgreSQL", "Docker"])

            // Pihak 2: Verifikasi & Supervisi Mentor Industri
            $table->string('mentor_status')->default('pending'); // pending, approved, revision_requested
            $table->unsignedTinyInteger('mentor_rating')->nullable(); // 1 s.d. 5 Bintang
            $table->text('mentor_feedback')->nullable();
            $table->timestamp('mentor_approved_at')->nullable();

            // Pihak 3: Validasi Akademik Dosen Pembimbing Kampus
            $table->string('supervisor_status')->default('pending'); // pending, validated, flagged
            $table->text('supervisor_feedback')->nullable();
            $table->timestamp('supervisor_validated_at')->nullable();

            // Segel Integritas Kriptografis Tamper-Evident SHA-256
            $table->char('hash_sha256', 64)->nullable();

            $table->timestamps();

            // Index performa query
            $table->index(['application_log_id', 'week_number']);
            $table->index('mentor_status');
            $table->index('supervisor_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('internship_logbooks');
    }
};
