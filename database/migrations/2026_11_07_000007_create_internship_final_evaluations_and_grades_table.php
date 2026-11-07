<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations for Gate 05 Closing the Loop (Evaluasi 360 & Konversi Transkrip 20 SKS SIAKAD).
     */
    public function up(): void
    {
        Schema::create('internship_final_evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('application_log_id')->unique()->constrained('application_logs')->cascadeOnDelete();
            
            // Evaluasi Mentor Industri (Bobot 60%)
            $table->foreignId('mentor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('mentor_technical_score', 5, 2)->nullable();
            $table->decimal('mentor_problem_solving_score', 5, 2)->nullable();
            $table->decimal('mentor_discipline_score', 5, 2)->nullable();
            $table->decimal('mentor_communication_score', 5, 2)->nullable();
            $table->decimal('mentor_score', 5, 2)->nullable(); // Nilai Komposit Mentor (NM)
            $table->text('mentor_notes')->nullable();
            $table->boolean('mentor_return_offer')->default(false); // Rekomendasi Perekrutan / Golden Ticket
            $table->timestamp('mentor_submitted_at')->nullable();

            // Evaluasi Dosen Pembimbing ITB/Kampus (Bobot 40%)
            $table->foreignId('supervisor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('supervisor_report_score', 5, 2)->nullable();
            $table->decimal('supervisor_cpl_score', 5, 2)->nullable();
            $table->decimal('supervisor_logbook_score', 5, 2)->nullable();
            $table->decimal('supervisor_score', 5, 2)->nullable(); // Nilai Komposit Dosen (ND)
            $table->text('supervisor_notes')->nullable();
            $table->timestamp('supervisor_validated_at')->nullable();

            // Nilai Akhir Komposit 360 & Transkrip Resmi
            $table->decimal('final_score', 5, 2)->nullable(); // NA = (0.60 * NM) + (0.40 * ND)
            $table->string('final_grade_letter', 5)->nullable(); // A, AB, B, BC, C, D, E
            $table->decimal('final_grade_point', 4, 2)->nullable(); // 4.00, 3.50, dll.
            $table->string('status')->default('draft'); // draft, submitted_mentor, finalized
            $table->string('official_transcript_number')->nullable()->unique();
            $table->string('transcript_seal_sha256')->nullable();

            $table->timestamps();
        });

        Schema::create('academic_grade_conversions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('internship_final_evaluation_id')->constrained('internship_final_evaluations')->cascadeOnDelete();
            $table->foreignId('application_log_id')->constrained('application_logs')->cascadeOnDelete();
            $table->string('course_code', 20); // e.g. IF4091
            $table->string('course_name', 255); // e.g. Proyek Rekayasa Perangkat Lunak Industri
            $table->integer('sks')->default(4); // Bobot SKS
            $table->decimal('numerical_score', 5, 2); // 0.00 - 100.00
            $table->string('grade_letter', 5); // A, AB, B, dll.
            $table->decimal('grade_point', 4, 2); // 4.00, 3.50, dll.
            $table->text('cpl_description')->nullable(); // Capaian Pembelajaran Lulusan
            $table->string('hash_sha256')->nullable(); // Segel integritas tiap mata kuliah

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('academic_grade_conversions');
        Schema::dropIfExists('internship_final_evaluations');
    }
};
