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
        // 1. Kumpulan Aturan Akademik (Academic Rule Sets)
        Schema::create('academic_rule_sets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->constrained('programs')->cascadeOnDelete();
            $table->string('version'); // Contoh: 2026.1 atau Kurikulum 2024 v1.0
            $table->string('status')->default('disahkan'); // disahkan, draf, kedaluwarsa
            $table->date('effective_date');
            $table->foreignId('approved_by_user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->text('notes')->nullable();
            $table->boolean('is_simulation')->default(true);
            $table->timestamps();
        });

        // 2. Butir Aturan Akademik Terstruktur (Academic Rules)
        Schema::create('academic_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_rule_set_id')->constrained('academic_rule_sets')->cascadeOnDelete();
            $table->string('rule_type'); // sks_minimum, semester_minimum, gpa_minimum, academic_status
            $table->string('label'); // Contoh: Minimal SKS Kumulatif Lulus
            $table->string('operator')->default('>='); // >=, <=, ==, !=
            $table->string('expected_value'); // 90, 5, 3.00, aktif
            $table->boolean('is_mandatory')->default(true);
            $table->string('source_reference')->nullable(); // Bab 3 Hal 14 Buku Pedoman Magang FST
            $table->timestamps();
        });

        // 3. Catatan Evaluasi Kelayakan Historis (Eligibility Evaluations)
        Schema::create('eligibility_evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('opportunity_id')->constrained('opportunities')->cascadeOnDelete();
            $table->foreignId('academic_rule_set_id')->nullable()->constrained('academic_rule_sets')->nullOnDelete();
            $table->string('rule_version');
            $table->string('overall_result'); // eligible_on_record, not_eligible_on_record, needs_confirmation
            $table->text('overall_summary');
            $table->json('profile_snapshot'); // Rekam snapshot nilai profil saat evaluasi dijalankan
            $table->timestamp('evaluated_at');
            $table->timestamps();
        });

        // 4. Rincian Evaluasi per Butir Syarat (Eligibility Evaluation Items)
        Schema::create('eligibility_evaluation_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('eligibility_evaluation_id')->constrained('eligibility_evaluations')->cascadeOnDelete();
            $table->foreignId('academic_rule_id')->nullable()->constrained('academic_rules')->nullOnDelete();
            $table->string('rule_type');
            $table->string('rule_label');
            $table->string('operator');
            $table->string('expected_value');
            $table->string('actual_value')->nullable();
            $table->boolean('is_mandatory')->default(true);
            $table->string('result'); // pass, fail, unknown
            $table->text('reason'); // Alasan deterministik
            $table->string('source_reference')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('eligibility_evaluation_items');
        Schema::dropIfExists('eligibility_evaluations');
        Schema::dropIfExists('academic_rules');
        Schema::dropIfExists('academic_rule_sets');
    }
};
