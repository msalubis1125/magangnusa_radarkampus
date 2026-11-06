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
        // 1. Peluang Tersimpan / Bookmark Mahasiswa
        Schema::create('saved_opportunities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('opportunity_id')->constrained('opportunities')->cascadeOnDelete();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'opportunity_id']);
        });

        // 2. Log Pelacakan Lamaran Mandiri Mahasiswa (Status Lamaran: belum_melamar, dicatat_mahasiswa, proses, selesai)
        Schema::create('application_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('opportunity_id')->constrained('opportunities')->cascadeOnDelete();
            $table->string('status')->default('belum_melamar'); // belum_melamar, dicatat_mahasiswa, proses, selesai
            $table->date('applied_at')->nullable();
            $table->string('application_number')->nullable(); // Nomor pendaftaran / ID tiket mitra
            $table->text('notes')->nullable(); // Catatan tindak lanjut pribadi mahasiswa
            $table->string('external_application_url')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'opportunity_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('application_logs');
        Schema::dropIfExists('saved_opportunities');
    }
};
