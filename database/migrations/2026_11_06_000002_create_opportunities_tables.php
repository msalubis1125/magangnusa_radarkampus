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
        // 1. Peluang Magang (Opportunities)
        Schema::create('opportunities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('company_id')->constrained('companies')->cascadeOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description');
            $table->string('work_mode')->default('hybrid'); // wfo, wfh, hybrid
            $table->string('location')->default('Pekanbaru / Remote');
            $table->unsignedSmallInteger('quota')->default(1);
            $table->string('official_application_url'); // Tautan resmi pendaftaran
            $table->string('status')->default('aktif'); // aktif, ditutup, belum_diverifikasi, kedaluwarsa
            $table->date('application_deadline');
            $table->string('source_note')->nullable(); // Bukti / nomor surat / asal info lowongan
            $table->string('contact_email')->nullable();
            $table->boolean('is_simulation')->default(true);
            $table->timestamps();
        });

        // 2. Pivot Peluang & Program Studi yang Ditargetkan (Opportunity Programs)
        Schema::create('opportunity_programs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('opportunity_id')->constrained('opportunities')->cascadeOnDelete();
            $table->foreignId('program_id')->constrained('programs')->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['opportunity_id', 'program_id']);
        });

        // 3. Persyaratan Perusahaan (Employer Requirements - Terpisah dari syarat akademik kampus)
        Schema::create('employer_requirements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('opportunity_id')->constrained('opportunities')->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->boolean('is_mandatory')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employer_requirements');
        Schema::dropIfExists('opportunity_programs');
        Schema::dropIfExists('opportunities');
    }
};
