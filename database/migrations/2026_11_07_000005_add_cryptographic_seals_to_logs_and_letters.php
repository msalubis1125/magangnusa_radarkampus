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
        // 1. Tambah kolom segel kriptografis SHA-256 pada log audit (Tamper-Evident Ledger)
        Schema::table('audit_logs', function (Blueprint $table) {
            $table->string('hash_sha256', 64)->nullable()->after('ip_address');
        });

        // 2. Tambah kolom segel kriptografis SHA-256 pada application_logs (Legal Letter Seal)
        Schema::table('application_logs', function (Blueprint $table) {
            $table->string('digital_seal_sha256', 64)->nullable()->after('official_letter_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('application_logs', function (Blueprint $table) {
            $table->dropColumn('digital_seal_sha256');
        });

        Schema::table('audit_logs', function (Blueprint $table) {
            $table->dropColumn('hash_sha256');
        });
    }
};
