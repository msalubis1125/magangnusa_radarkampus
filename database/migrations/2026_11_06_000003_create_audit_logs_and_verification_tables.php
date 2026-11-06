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
        // 1. Tambah kolom verifikasi prodi pada pivot opportunity_programs
        Schema::table('opportunity_programs', function (Blueprint $table) {
            $table->string('verification_status')->default('menunggu')->after('program_id'); // menunggu, disetujui, ditolak
            $table->foreignId('verified_by_user_id')->nullable()->after('verification_status')->constrained('users')->nullOnDelete();
            $table->text('verification_notes')->nullable()->after('verified_by_user_id');
            $table->timestamp('verified_at')->nullable()->after('verification_notes');
            $table->unsignedSmallInteger('academic_credits')->nullable()->after('verified_at'); // SKS konversi jika relevan
        });

        // 2. Tabel Audit Log untuk rekam jejak keputusan
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action'); // create_opportunity, update_opportunity, verify_opportunity, reject_opportunity
            $table->string('auditable_type');
            $table->unsignedBigInteger('auditable_id');
            $table->text('description')->nullable();
            $table->json('details')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audit_logs');

        Schema::table('opportunity_programs', function (Blueprint $table) {
            $table->dropForeign(['verified_by_user_id']);
            $table->dropColumn([
                'verification_status',
                'verified_by_user_id',
                'verification_notes',
                'verified_at',
                'academic_credits',
            ]);
        });
    }
};
