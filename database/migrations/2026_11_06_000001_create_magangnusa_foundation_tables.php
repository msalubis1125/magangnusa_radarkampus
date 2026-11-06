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
        // 1. Tambah role & status pada users
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('mahasiswa')->after('email');
            $table->boolean('is_active')->default(true)->after('role');
            $table->string('phone')->nullable()->after('is_active');
        });

        // 2. Institusi / Perguruan Tinggi
        Schema::create('institutions', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->unique(); // e.g. UIN-SUSKA
            $table->string('type')->default('universitas'); // universitas, institut, politeknik
            $table->string('partnership_status')->default('terverifikasi'); // terverifikasi, belum_diketahui, kedaluwarsa
            $table->text('address')->nullable();
            $table->string('website')->nullable();
            $table->string('contact_email')->nullable();
            $table->boolean('is_simulation')->default(true); // Label data sintetis
            $table->timestamps();
        });

        // 3. Program Studi
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('institution_id')->constrained('institutions')->cascadeOnDelete();
            $table->string('name'); // e.g. Sistem Informasi
            $table->string('code')->nullable(); // e.g. SI
            $table->string('degree_level')->default('S1'); // S1, D4, D3
            $table->string('faculty')->nullable(); // Fakultas Sains dan Teknologi
            $table->boolean('is_active')->default(true);
            $table->boolean('is_simulation')->default(true);
            $table->timestamps();
        });

        // 4. Perusahaan / Mitra Industri
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('industry')->nullable(); // e.g. Teknologi Informasi & Perangkat Lunak
            $table->text('description')->nullable();
            $table->string('partnership_status')->default('terverifikasi'); // terverifikasi, belum_diketahui, kedaluwarsa
            $table->string('website')->nullable();
            $table->string('contact_person')->nullable();
            $table->string('contact_email')->nullable();
            $table->string('contact_phone')->nullable();
            $table->boolean('is_simulation')->default(true);
            $table->timestamps();
        });

        // 5. Keanggotaan & Cakupan Wewenang (Memberships)
        Schema::create('memberships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('role'); // mahasiswa, admin_prodi, perusahaan, admin_sistem
            $table->foreignId('institution_id')->nullable()->constrained('institutions')->nullOnDelete();
            $table->foreignId('program_id')->nullable()->constrained('programs')->nullOnDelete();
            $table->foreignId('company_id')->nullable()->constrained('companies')->nullOnDelete();
            $table->string('status')->default('active'); // active, inactive, pending
            $table->timestamps();
        });

        // 6. Profil Minimum Mahasiswa (Student Profiles)
        Schema::create('student_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->foreignId('program_id')->nullable()->constrained('programs')->nullOnDelete();
            $table->string('nim')->unique();
            $table->unsignedSmallInteger('semester')->default(5);
            $table->unsignedSmallInteger('sks_completed')->default(90);
            $table->decimal('gpa', 3, 2)->default(3.50);
            $table->string('academic_status')->default('aktif'); // aktif, cuti, lulus
            $table->text('notes')->nullable();
            $table->boolean('is_simulation')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_profiles');
        Schema::dropIfExists('memberships');
        Schema::dropIfExists('companies');
        Schema::dropIfExists('programs');
        Schema::dropIfExists('institutions');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'is_active', 'phone']);
        });
    }
};
