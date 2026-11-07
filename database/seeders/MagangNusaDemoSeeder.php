<?php

namespace Database\Seeders;

use App\Models\AcademicGradeConversion;
use App\Models\AcademicRule;
use App\Models\AcademicRuleSet;
use App\Models\ApplicationLog;
use App\Models\AuditLog;
use App\Models\Company;
use App\Models\EmployerRequirement;
use App\Models\Institution;
use App\Models\InternshipFinalEvaluation;
use App\Models\InternshipLogbook;
use App\Models\Membership;
use App\Models\Opportunity;
use App\Models\Program;
use App\Models\SavedOpportunity;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class MagangNusaDemoSeeder extends Seeder
{
    /**
     * Jalankan seed data simulasi berlabel untuk ekosistem magang ITB & pilot awal MAGANGNUSA.
     */
    public function run(): void
    {
        $password = Hash::make('password');

        // 1. Institusi Target Utama: Institut Teknologi Bandung (ITB)
        $itb = Institution::updateOrCreate(
            ['code' => 'ITB'],
            [
                'name' => 'Institut Teknologi Bandung [DATA SIMULASI]',
                'type' => 'universitas',
                'partnership_status' => Institution::STATUS_VERIFIED,
                'address' => 'Jl. Ganesha No. 10, Lebak Siliwangi, Coblong, Kota Bandung, Jawa Barat 40132',
                'website' => 'https://itb.ac.id',
                'contact_email' => 'stei@itb.ac.id',
                'logo_path' => 'images/academic/itb.svg',
                'brand_color' => '#022B5E',
                'official_seal_text' => 'SEKOLAH TEKNIK ELEKTRO DAN INFORMATIKA (STEI)',
                'rector_sk_reference' => 'Peraturan Rektor ITB No. 12/IT1.A/PER/2024 tentang Ekuivalensi 20 SKS MBKM',
                'is_simulation' => true,
            ]
        );

        $uinSuska = Institution::updateOrCreate(
            ['code' => 'UIN-SUSKA'],
            [
                'name' => 'Universitas Islam Negeri Sultan Syarif Kasim Riau [DATA SIMULASI]',
                'type' => 'universitas',
                'partnership_status' => Institution::STATUS_VERIFIED,
                'address' => 'Jl. H.R. Soebrantas Km. 15 No. 155, Tuah Madani, Pekanbaru, Riau',
                'website' => 'https://uin-suska.ac.id',
                'contact_email' => 'si@uin-suska.ac.id',
                'logo_path' => 'images/academic/uin-suska.svg',
                'brand_color' => '#065F46',
                'official_seal_text' => 'FAKULTAS SAINS DAN TEKNOLOGI',
                'rector_sk_reference' => 'Keputusan Rektor UIN Sultan Syarif Kasim Riau No. 45/R/2024 tentang Ekuivalensi MBKM',
                'is_simulation' => true,
            ]
        );

        $kampusPembanding = Institution::updateOrCreate(
            ['code' => 'POLI-SINTETIK'],
            [
                'name' => 'Politeknik Teknologi Simulasi Indonesia [DATA SIMULASI]',
                'type' => 'politeknik',
                'partnership_status' => Institution::STATUS_UNKNOWN,
                'address' => 'Kawasan Industri Simulasi No. 42',
                'website' => 'https://poltek-simulasi.example.id',
                'contact_email' => 'kerjasama@poltek-simulasi.example.id',
                'logo_path' => 'images/academic/kemendikbud.svg',
                'brand_color' => '#0C5FA5',
                'official_seal_text' => 'JURUSAN TEKNIK INFORMATIKA DAN KOMPUTER',
                'rector_sk_reference' => 'Pedoman Standar Nasional Pendidikan Tinggi Kemendikbudristek No. 53/2023',
                'is_simulation' => true,
            ]
        );

        // 2. Program Studi STEI ITB & UIN Suska
        $prodiIF_ITB = Program::updateOrCreate(
            [
                'institution_id' => $itb->id,
                'code' => 'IF-ITB',
            ],
            [
                'name' => 'Teknik Informatika (S1) [DATA SIMULASI]',
                'degree_level' => 'S1',
                'faculty' => 'Sekolah Teknik Elektro dan Informatika (STEI)',
                'is_active' => true,
                'is_simulation' => true,
            ]
        );

        $prodiSTI_ITB = Program::updateOrCreate(
            [
                'institution_id' => $itb->id,
                'code' => 'STI-ITB',
            ],
            [
                'name' => 'Sistem dan Teknologi Informasi (S1) [DATA SIMULASI]',
                'degree_level' => 'S1',
                'faculty' => 'Sekolah Teknik Elektro dan Informatika (STEI)',
                'is_active' => true,
                'is_simulation' => true,
            ]
        );

        $prodiSI = Program::updateOrCreate(
            [
                'institution_id' => $uinSuska->id,
                'code' => 'SI-UIN',
            ],
            [
                'name' => 'Sistem Informasi (S1) [DATA SIMULASI]',
                'degree_level' => 'S1',
                'faculty' => 'Fakultas Sains dan Teknologi',
                'is_active' => true,
                'is_simulation' => true,
            ]
        );

        $prodiTIF = Program::updateOrCreate(
            [
                'institution_id' => $uinSuska->id,
                'code' => 'TIF-UIN',
            ],
            [
                'name' => 'Teknik Informatika (S1) [DATA SIMULASI]',
                'degree_level' => 'S1',
                'faculty' => 'Fakultas Sains dan Teknologi',
                'is_active' => true,
                'is_simulation' => true,
            ]
        );

        // Program Studi Non-IT untuk Bukti Skala Nasional Multi-Jurusan
        $prodiManajemen = Program::updateOrCreate(
            [
                'institution_id' => $itb->id,
                'code' => 'MN-ITB',
            ],
            [
                'name' => 'Manajemen Bisnis (S1) [DATA SIMULASI]',
                'degree_level' => 'S1',
                'faculty' => 'Sekolah Bisnis dan Manajemen (SBM)',
                'is_active' => true,
                'is_simulation' => true,
            ]
        );

        $prodiDKV = Program::updateOrCreate(
            [
                'institution_id' => $itb->id,
                'code' => 'DKV-ITB',
            ],
            [
                'name' => 'Desain Komunikasi Visual (S1) [DATA SIMULASI]',
                'degree_level' => 'S1',
                'faculty' => 'Fakultas Seni Rupa dan Desain (FSRD)',
                'is_active' => true,
                'is_simulation' => true,
            ]
        );

        $prodiIlkom = Program::updateOrCreate(
            [
                'institution_id' => $uinSuska->id,
                'code' => 'ILKOM-UIN',
            ],
            [
                'name' => 'Ilmu Komunikasi (S1) [DATA SIMULASI]',
                'degree_level' => 'S1',
                'faculty' => 'Fakultas Dakwah dan Komunikasi',
                'is_active' => true,
                'is_simulation' => true,
            ]
        );

        $prodiAkuntansi = Program::updateOrCreate(
            [
                'institution_id' => $uinSuska->id,
                'code' => 'AKT-UIN',
            ],
            [
                'name' => 'Akuntansi (S1) [DATA SIMULASI]',
                'degree_level' => 'S1',
                'faculty' => 'Fakultas Ekonomi dan Ilmu Sosial',
                'is_active' => true,
                'is_simulation' => true,
            ]
        );

        // 3. Perusahaan Mitra
        $ptNusantara = Company::updateOrCreate(
            ['name' => 'PT Teknologi Nusantara Solusi [DATA SIMULASI]'],
            [
                'industry' => 'Teknologi Informasi & Perangkat Lunak',
                'description' => 'Perusahaan pengembangan solusi digital enterprise dan sistem automasi industri mitra resmi STEI ITB.',
                'partnership_status' => Company::STATUS_VERIFIED,
                'website' => 'https://tekno-nusantara.example.id',
                'latitude' => -6.890479,
                'longitude' => 107.610332,
                'city' => 'Bandung',
                'contact_person' => 'Budi Santoso',
                'contact_email' => 'hr@tekno-nusantara.example.id',
                'contact_phone' => '0812-3456-7890',
                'is_simulation' => true,
            ]
        );

        $ptDataRekayasa = Company::updateOrCreate(
            ['name' => 'PT Data Rekayasa Digital [DATA SIMULASI]'],
            [
                'industry' => 'Rekayasa Data & Layanan Komputasi Awan',
                'description' => 'Mitra penyedia analitik data dan platform data science terapan.',
                'partnership_status' => Company::STATUS_UNKNOWN,
                'website' => 'https://datarekayasa.example.id',
                'latitude' => -6.208763,
                'longitude' => 106.845599,
                'city' => 'Jakarta Selatan',
                'contact_person' => 'Siti Rahma',
                'contact_email' => 'partnership@datarekayasa.example.id',
                'contact_phone' => '0813-9876-5432',
                'is_simulation' => true,
            ]
        );

        // 4. Akun Pengguna ITB & Akun Demo

        // A. Akun Mahasiswa ITB (NIM: 13521001)
        $userMahasiswaITB = User::updateOrCreate(
            ['email' => '13521001@mahasiswa.itb.ac.id'],
            [
                'name' => 'Ahmad Fauzan [DATA SIMULASI]',
                'password' => $password,
                'role' => User::ROLE_MAHASISWA,
                'is_active' => true,
                'phone' => '0812-7000-1351',
            ]
        );

        Membership::updateOrCreate(
            [
                'user_id' => $userMahasiswaITB->id,
                'role' => User::ROLE_MAHASISWA,
            ],
            [
                'institution_id' => $itb->id,
                'program_id' => $prodiIF_ITB->id,
                'status' => Membership::STATUS_ACTIVE,
            ]
        );

        StudentProfile::updateOrCreate(
            ['user_id' => $userMahasiswaITB->id],
            [
                'program_id' => $prodiIF_ITB->id,
                'nim' => '13521001',
                'semester' => 5,
                'sks_completed' => 94,
                'gpa' => 3.65,
                'academic_status' => 'aktif',
                'notes' => 'Mahasiswa Teknik Informatika STEI ITB peminatan Software Engineering MBKM 20 SKS.',
                'is_simulation' => true,
            ]
        );

        // Akun Mahasiswa Legacy untuk kompatibilitas test lama
        $userMahasiswa = User::updateOrCreate(
            ['email' => 'mahasiswa@demo.magangnusa.id'],
            [
                'name' => 'Fulan Mahasiswa [DATA SIMULASI]',
                'password' => $password,
                'role' => User::ROLE_MAHASISWA,
                'is_active' => true,
                'phone' => '0812-7000-0001',
            ]
        );

        Membership::updateOrCreate(
            [
                'user_id' => $userMahasiswa->id,
                'role' => User::ROLE_MAHASISWA,
            ],
            [
                'institution_id' => $uinSuska->id,
                'program_id' => $prodiSI->id,
                'status' => Membership::STATUS_ACTIVE,
            ]
        );

        StudentProfile::updateOrCreate(
            ['user_id' => $userMahasiswa->id],
            [
                'program_id' => $prodiSI->id,
                'nim' => '12250110001',
                'semester' => 5,
                'sks_completed' => 94,
                'gpa' => 3.65,
                'academic_status' => 'aktif',
                'notes' => 'Telah menyelesaikan mata kuliah prasyarat magang/PKL Sistem Informasi.',
                'is_simulation' => true,
            ]
        );

        // B. Akun Dosen Pembimbing ITB
        $userDosenITB = User::updateOrCreate(
            ['email' => 'pembimbing@itb.ac.id'],
            [
                'name' => 'Dr. Eng. Dosen Pembimbing, S.T., M.T. [DATA SIMULASI]',
                'password' => $password,
                'role' => User::ROLE_DOSEN,
                'is_active' => true,
                'phone' => '0812-7000-1355',
            ]
        );

        Membership::updateOrCreate(
            [
                'user_id' => $userDosenITB->id,
                'role' => User::ROLE_DOSEN,
            ],
            [
                'institution_id' => $itb->id,
                'program_id' => $prodiIF_ITB->id,
                'status' => Membership::STATUS_ACTIVE,
            ]
        );

        // C. Akun Admin Prodi STEI ITB & Legacy
        $userAdminProdiITB = User::updateOrCreate(
            ['email' => 'prodi-stei@itb.ac.id'],
            [
                'name' => 'Koordinator Magang STEI ITB [DATA SIMULASI]',
                'password' => $password,
                'role' => User::ROLE_ADMIN_PRODI,
                'is_active' => true,
                'phone' => '0812-7000-1359',
            ]
        );

        Membership::updateOrCreate(
            [
                'user_id' => $userAdminProdiITB->id,
                'role' => User::ROLE_ADMIN_PRODI,
            ],
            [
                'institution_id' => $itb->id,
                'program_id' => $prodiIF_ITB->id,
                'status' => Membership::STATUS_ACTIVE,
            ]
        );

        $userAdminProdi = User::updateOrCreate(
            ['email' => 'adminprodi@demo.magangnusa.id'],
            [
                'name' => 'Dr. Ahmad Pengelola, M.Kom [DATA SIMULASI]',
                'password' => $password,
                'role' => User::ROLE_ADMIN_PRODI,
                'is_active' => true,
                'phone' => '0812-7000-0002',
            ]
        );

        Membership::updateOrCreate(
            [
                'user_id' => $userAdminProdi->id,
                'role' => User::ROLE_ADMIN_PRODI,
            ],
            [
                'institution_id' => $uinSuska->id,
                'program_id' => $prodiSI->id,
                'status' => Membership::STATUS_ACTIVE,
            ]
        );

        // D. Akun Perusahaan (hr@tekno-nusantara.example.id & legacy)
        $userPerusahaanITB = User::updateOrCreate(
            ['email' => 'hr@tekno-nusantara.example.id'],
            [
                'name' => 'Budi Santoso (HR Lead) [DATA SIMULASI]',
                'password' => $password,
                'role' => User::ROLE_PERUSAHAAN,
                'is_active' => true,
                'phone' => '0812-7000-0003',
            ]
        );

        Membership::updateOrCreate(
            [
                'user_id' => $userPerusahaanITB->id,
                'role' => User::ROLE_PERUSAHAAN,
            ],
            [
                'company_id' => $ptNusantara->id,
                'status' => Membership::STATUS_ACTIVE,
            ]
        );

        $userPerusahaan = User::updateOrCreate(
            ['email' => 'perusahaan@demo.magangnusa.id'],
            [
                'name' => 'Budi Santoso (HR Lead Demo) [DATA SIMULASI]',
                'password' => $password,
                'role' => User::ROLE_PERUSAHAAN,
                'is_active' => true,
                'phone' => '0812-7000-0003',
            ]
        );

        Membership::updateOrCreate(
            [
                'user_id' => $userPerusahaan->id,
                'role' => User::ROLE_PERUSAHAAN,
            ],
            [
                'company_id' => $ptNusantara->id,
                'status' => Membership::STATUS_ACTIVE,
            ]
        );

        // E. Akun Admin Sistem
        $userAdminSistemITB = User::updateOrCreate(
            ['email' => 'admin@itb.ac.id'],
            [
                'name' => 'Administrator MAGANGNUSA ITB [DATA SIMULASI]',
                'password' => $password,
                'role' => User::ROLE_ADMIN_SISTEM,
                'is_active' => true,
                'phone' => '0812-7000-0004',
            ]
        );

        Membership::updateOrCreate(
            [
                'user_id' => $userAdminSistemITB->id,
                'role' => User::ROLE_ADMIN_SISTEM,
            ],
            [
                'status' => Membership::STATUS_ACTIVE,
            ]
        );

        $userAdminSistem = User::updateOrCreate(
            ['email' => 'admin@demo.magangnusa.id'],
            [
                'name' => 'Administrator Platform MAGANGNUSA [DATA SIMULASI]',
                'password' => $password,
                'role' => User::ROLE_ADMIN_SISTEM,
                'is_active' => true,
                'phone' => '0812-7000-0004',
            ]
        );

        Membership::updateOrCreate(
            [
                'user_id' => $userAdminSistem->id,
                'role' => User::ROLE_ADMIN_SISTEM,
            ],
            [
                'status' => Membership::STATUS_ACTIVE,
            ]
        );

        // 5. Aturan Akademik (Rule Sets) untuk STEI ITB & UIN Suska
        $ruleSetITB = AcademicRuleSet::updateOrCreate(
            [
                'program_id' => $prodiIF_ITB->id,
                'version' => '2026.1 - Kurikulum MBKM IF ITB',
            ],
            [
                'status' => AcademicRuleSet::STATUS_APPROVED,
                'effective_date' => '2026-01-01',
                'approved_by_user_id' => $userAdminProdiITB->id,
                'notes' => 'Aturan akademik kelayakan magang 20 SKS MBKM Program Studi Teknik Informatika STEI ITB.',
                'is_simulation' => true,
            ]
        );

        $ruleSetITB->rules()->delete();
        $ruleSetITB->rules()->createMany([
            [
                'rule_type' => AcademicRule::TYPE_SKS_MIN,
                'label' => 'SKS Kumulatif Lulus Minimal',
                'operator' => '>=',
                'expected_value' => '90',
                'is_mandatory' => true,
                'source_reference' => 'Buku Panduan Akademik STEI ITB 2026, Bab 4',
            ],
            [
                'rule_type' => AcademicRule::TYPE_SEMESTER_MIN,
                'label' => 'Semester Aktif Perkuliahan Minimal',
                'operator' => '>=',
                'expected_value' => '5',
                'is_mandatory' => true,
                'source_reference' => 'Buku Panduan Akademik STEI ITB 2026, Bab 4',
            ],
            [
                'rule_type' => AcademicRule::TYPE_GPA_MIN,
                'label' => 'Indeks Prestasi Kumulatif (IPK) Minimal',
                'operator' => '>=',
                'expected_value' => '3.00',
                'is_mandatory' => true,
                'source_reference' => 'Buku Panduan Akademik STEI ITB 2026, Bab 4',
            ],
            [
                'rule_type' => AcademicRule::TYPE_ACADEMIC_STATUS,
                'label' => 'Status Kemahasiswaan Aktif',
                'operator' => '==',
                'expected_value' => 'aktif',
                'is_mandatory' => true,
                'source_reference' => 'SIAKAD ITB',
            ],
        ]);

        $ruleSetSI = AcademicRuleSet::updateOrCreate(
            [
                'program_id' => $prodiSI->id,
                'version' => '2026.1 - Pilot SI UIN Suska',
            ],
            [
                'status' => AcademicRuleSet::STATUS_APPROVED,
                'effective_date' => '2026-01-01',
                'approved_by_user_id' => $userAdminProdi->id,
                'notes' => 'Aturan akademik kelayakan magang resmi kurikulum MBKM Sistem Informasi UIN Suska Riau.',
                'is_simulation' => true,
            ]
        );

        $ruleSetSI->rules()->delete();
        $ruleSetSI->rules()->createMany([
            [
                'rule_type' => AcademicRule::TYPE_SKS_MIN,
                'label' => 'SKS Kumulatif Lulus Minimal',
                'operator' => '>=',
                'expected_value' => '90',
                'is_mandatory' => true,
                'source_reference' => 'Buku Pedoman PKL/Magang FST UIN Suska Riau 2026, Bab 3 Hal 14',
            ],
            [
                'rule_type' => AcademicRule::TYPE_SEMESTER_MIN,
                'label' => 'Semester Aktif Perkuliahan Minimal',
                'operator' => '>=',
                'expected_value' => '5',
                'is_mandatory' => true,
                'source_reference' => 'Buku Pedoman PKL/Magang FST UIN Suska Riau 2026, Bab 3 Hal 14',
            ],
            [
                'rule_type' => AcademicRule::TYPE_GPA_MIN,
                'label' => 'Indeks Prestasi Kumulatif (IPK) Minimal',
                'operator' => '>=',
                'expected_value' => '3.00',
                'is_mandatory' => true,
                'source_reference' => 'Buku Pedoman PKL/Magang FST UIN Suska Riau 2026, Bab 3 Hal 14',
            ],
            [
                'rule_type' => AcademicRule::TYPE_ACADEMIC_STATUS,
                'label' => 'Status Kemahasiswaan Aktif',
                'operator' => '==',
                'expected_value' => 'aktif',
                'is_mandatory' => true,
                'source_reference' => 'Sistem Informasi Akademik UIN Suska',
            ],
        ]);

        // 6. Peluang Magang Sintetis
        
        // Lowongan 1: Backend Developer di PT Tekno Nusantara (Aktif, Terverifikasi, Hybrid)
        $oppBackend = Opportunity::updateOrCreate(
            ['slug' => 'junior-backend-developer-laravel-2026'],
            [
                'company_id' => $ptNusantara->id,
                'title' => 'Junior Backend Developer (PHP & Laravel) [DATA SIMULASI]',
                'description' => "Bergabunglah dengan tim engineering kami untuk membangun servis backend skala enterprise. Anda akan terlibat dalam pembuatan modul REST API, optimasi query basis data relasional, dan integrasi modul pembayaran di bawah bimbingan Software Architect senior.",
                'work_mode' => Opportunity::WORK_MODE_HYBRID,
                'location' => 'Bandung (Dago) & Hybrid Remote',
                'latitude' => -6.890479,
                'longitude' => 107.610332,
                'quota' => 2,
                'official_application_url' => 'https://careers.tekno-nusantara.example.id/internships/backend-2026',
                'status' => Opportunity::STATUS_ACTIVE,
                'application_deadline' => now()->addDays(28)->toDateString(),
                'source_note' => 'Surat Kerja Sama Kemitraan FST UIN Suska & STEI ITB No. 042/IT1.C01/KS/2026',
                'contact_email' => 'internship@tekno-nusantara.example.id',
                'is_simulation' => true,
            ]
        );
        $oppBackend->programs()->sync([
            $prodiIF_ITB->id => [
                'verification_status' => 'disetujui',
                'verified_by_user_id' => $userAdminProdiITB->id,
                'verification_notes' => 'Disetujui untuk ekuivalensi 20 SKS MBKM STEI ITB.',
                'verified_at' => now()->subDays(3),
                'academic_credits' => 20,
            ],
            $prodiSTI_ITB->id => [
                'verification_status' => 'disetujui',
                'verified_by_user_id' => $userAdminProdiITB->id,
                'verification_notes' => 'Disetujui untuk ekuivalensi 20 SKS MBKM STI ITB.',
                'verified_at' => now()->subDays(3),
                'academic_credits' => 20,
            ],
            $prodiSI->id => [
                'verification_status' => 'disetujui',
                'verified_by_user_id' => $userAdminProdi->id,
                'verification_notes' => 'Disetujui untuk profil kompetensi Rekayasa Perangkat Lunak Prodi SI UIN Suska.',
                'verified_at' => now()->subDays(3),
                'academic_credits' => 20,
            ],
            $prodiTIF->id => [
                'verification_status' => 'disetujui',
                'verified_by_user_id' => null,
                'verification_notes' => 'Disetujui bersama.',
                'verified_at' => now()->subDays(3),
                'academic_credits' => 20,
            ],
        ]);

        $oppBackend->employerRequirements()->delete();
        $oppBackend->employerRequirements()->createMany([
            [
                'title' => 'Kemampuan Dasar PHP & OOP',
                'description' => 'Memahami konsep pemrograman berorientasi objek dan sintaks dasar PHP modern (v8+).',
                'is_mandatory' => true,
            ],
            [
                'title' => 'Arsitektur Framework MVC / Laravel',
                'description' => 'Pernah membuat proyek mini menggunakan Laravel (Routing, Controller, Eloquent ORM, Blade/Livewire).',
                'is_mandatory' => true,
            ],
            [
                'title' => 'Database SQL Relasional',
                'description' => 'Memahami desain skema tabel, normalisasi, dan penulisan query dasar MySQL atau PostgreSQL.',
                'is_mandatory' => true,
            ],
            [
                'title' => 'Version Control (Git)',
                'description' => 'Mampu melakukan commit, branching, pull request, dan resolve konflik dasar menggunakan Git.',
                'is_mandatory' => false,
            ],
        ]);

        // Lowongan 2: System Analyst di PT Tekno Nusantara (Aktif, Terverifikasi, WFO)
        $oppAnalyst = Opportunity::updateOrCreate(
            ['slug' => 'system-analyst-business-process-intern-2026'],
            [
                'company_id' => $ptNusantara->id,
                'title' => 'System Analyst & Business Process Intern [DATA SIMULASI]',
                'description' => "Bertanggung jawab menjembatani kebutuhan proses bisnis stakeholder dan tim developer teknis. Peserta magang akan menyusun diagram alir proses (BPMN), use case UML, spesifikasi basis data, serta menyusun Software Requirements Specification (SRS).",
                'work_mode' => Opportunity::WORK_MODE_WFO,
                'location' => 'Bandung (Gedung Pasupati Tech)',
                'latitude' => -6.903890,
                'longitude' => 107.618610,
                'quota' => 3,
                'official_application_url' => 'https://careers.tekno-nusantara.example.id/internships/system-analyst-2026',
                'status' => Opportunity::STATUS_ACTIVE,
                'application_deadline' => now()->addDays(40)->toDateString(),
                'source_note' => 'MoU Kerjasama Kemitraan STEI ITB No. 11/MoU/ITB/2026',
                'contact_email' => 'analyst.hiring@tekno-nusantara.example.id',
                'is_simulation' => true,
            ]
        );
        $oppAnalyst->programs()->sync([
            $prodiIF_ITB->id => [
                'verification_status' => 'disetujui',
                'verified_by_user_id' => $userAdminProdiITB->id,
                'verification_notes' => 'Disetujui 20 SKS.',
                'verified_at' => now()->subDays(2),
                'academic_credits' => 20,
            ],
            $prodiSI->id => [
                'verification_status' => 'menunggu',
                'verified_by_user_id' => null,
                'verification_notes' => null,
                'verified_at' => null,
                'academic_credits' => null,
            ],
        ]);

        $oppAnalyst->employerRequirements()->delete();
        $oppAnalyst->employerRequirements()->createMany([
            [
                'title' => 'Pemodelan Proses Bisnis (BPMN / Flowchart)',
                'description' => 'Mampu memetakan rantai nilai dan alur operasional sistem menggunakan standar BPMN.',
                'is_mandatory' => true,
            ],
            [
                'title' => 'Penyusunan Diagram UML',
                'description' => 'Memahami perancangan Use Case, Activity Diagram, Sequence Diagram, dan Class Diagram.',
                'is_mandatory' => true,
            ],
            [
                'title' => 'Dokumentasi Sistem (SRS / PRD)',
                'description' => 'Memiliki kemampuan menulis deskripsi fungsionalitas dan non-fungsionalitas sistem secara terstruktur.',
                'is_mandatory' => true,
            ],
        ]);

        // Lowongan 3: Data Analyst di PT Data Rekayasa Digital
        $oppData = Opportunity::updateOrCreate(
            ['slug' => 'data-analyst-business-intelligence-intern-2026'],
            [
                'company_id' => $ptDataRekayasa->id,
                'title' => 'Data Analyst & Business Intelligence Intern [DATA SIMULASI]',
                'description' => "Peluang riset data terbuka untuk menganalisis data logistik dan perilaku pengguna. Peserta akan membersihkan data mentah, menjalankan agregasi query analitik, dan membangun dashboard visual interaktif untuk manajemen.",
                'work_mode' => Opportunity::WORK_MODE_WFH,
                'location' => 'Pekanbaru (Tuah Madani) & Remote',
                'latitude' => 0.463280,
                'longitude' => 101.390010,
                'quota' => 2,
                'official_application_url' => 'https://datarekayasa.example.id/career/intern-bi-2026',
                'status' => Opportunity::STATUS_ACTIVE,
                'application_deadline' => now()->addDays(15)->toDateString(),
                'source_note' => 'Portal Terbuka Industri (Status Kemitraan Kampus: Belum Diketahui / Mandiri)',
                'contact_email' => 'data-intern@datarekayasa.example.id',
                'is_simulation' => true,
            ]
        );
        $oppData->programs()->sync([
            $prodiSI->id => [
                'verification_status' => 'menunggu',
                'verified_by_user_id' => null,
                'verification_notes' => null,
                'verified_at' => null,
                'academic_credits' => null,
            ],
        ]);

        // Lowongan 4: Lowongan Ditutup
        $oppClosed = Opportunity::updateOrCreate(
            ['slug' => 'fullstack-web-developer-intern-batch-1'],
            [
                'company_id' => $ptNusantara->id,
                'title' => 'Fullstack Web Developer Intern (Batch 1 Selesai) [DATA SIMULASI]',
                'description' => "Program magang intensif batch 1 telah berakhir. Peluang ini dipertahankan di database sebagai arsip rekam jejak transparansi.",
                'work_mode' => Opportunity::WORK_MODE_HYBRID,
                'location' => 'Bandung',
                'quota' => 1,
                'official_application_url' => 'https://careers.tekno-nusantara.example.id/archive/fullstack-batch-1',
                'status' => Opportunity::STATUS_CLOSED,
                'application_deadline' => now()->subDays(14)->toDateString(),
                'source_note' => 'Pengumuman Penutupan Batch 1 Tahun 2026',
                'contact_email' => 'recruitment@tekno-nusantara.example.id',
                'is_simulation' => true,
            ]
        );
        $oppClosed->programs()->sync([$prodiSI->id]);

        // Lowongan 5: Terbuka untuk Semua Jurusan (Lintas Disiplin Nasional)
        $oppGrowth = Opportunity::updateOrCreate(
            ['slug' => 'product-operations-growth-intern-2026'],
            [
                'company_id' => $ptNusantara->id,
                'title' => 'Product Operations & Digital Growth Intern (Semua Jurusan) [DATA SIMULASI]',
                'description' => "Posisi magang strategis terbuka untuk seluruh mahasiswa tanpa memandang jurusan (Teknik, Ekonomi, Komunikasi, Ilmu Sosial, Desain, dll). Berperan menganalisis adopsi pengguna, menyusun materi komunikasi produk, serta berkolaborasi lintas tim dalam operasional ekosistem digital nasional.",
                'work_mode' => Opportunity::WORK_MODE_HYBRID,
                'location' => 'Jakarta (SCBD Tech Hub) & Remote',
                'latitude' => -6.225580,
                'longitude' => 106.809750,
                'quota' => 5,
                'is_all_majors' => true,
                'official_application_url' => 'https://careers.tekno-nusantara.example.id/internships/growth-all-majors-2026',
                'status' => Opportunity::STATUS_ACTIVE,
                'application_deadline' => now()->addDays(35)->toDateString(),
                'source_note' => 'Program Magang Lintas Disiplin MBKM Nasional No. 89/MBKM/2026',
                'contact_email' => 'growth.intern@tekno-nusantara.example.id',
                'is_simulation' => true,
            ]
        );
        $oppGrowth->employerRequirements()->delete();
        $oppGrowth->employerRequirements()->createMany([
            [
                'title' => 'Komunikasi & Kolaborasi Antar-Tim',
                'description' => 'Mampu menyampaikan gagasan secara jelas, menyusun laporan tertulis, dan bekerja sama secara proaktif.',
                'is_mandatory' => true,
            ],
            [
                'title' => 'Kreativitas & Portofolio Proyek',
                'description' => 'Memiliki inisiatif pemecahan masalah serta portofolio kegiatan organisasi atau proyek akademik.',
                'is_mandatory' => true,
            ],
            [
                'title' => 'Familiaritas Alat Produktivitas Digital',
                'description' => 'Terbiasa menggunakan spreadsheet (Excel/Google Sheets), tools presentasi, dan media kolaborasi.',
                'is_mandatory' => false,
            ],
        ]);

        // Lowongan 6: Hub Logistik & Operasional Jawa Timur (Surabaya)
        $oppSurabaya = Opportunity::updateOrCreate(
            ['slug' => 'supply-chain-operations-intern-surabaya-2026'],
            [
                'company_id' => $ptDataRekayasa->id,
                'title' => 'Supply Chain & Regional Operations Intern [DATA SIMULASI]',
                'description' => "Penugasan magang industri di hub operasional wilayah timur. Terlibat dalam pengawasan jalur distribusi pergudangan cerdas, koordinasi mitra logistik regional, dan rekapitulasi data inventaris.",
                'work_mode' => Opportunity::WORK_MODE_HYBRID,
                'location' => 'Surabaya (Rungkut Industri)',
                'latitude' => -7.318420,
                'longitude' => 112.775830,
                'quota' => 3,
                'is_all_majors' => true,
                'official_application_url' => 'https://datarekayasa.example.id/career/intern-surabaya',
                'status' => Opportunity::STATUS_ACTIVE,
                'application_deadline' => now()->addDays(20)->toDateString(),
                'source_note' => 'Program Ekspansi MBKM Wilayah Timur No. 44/JATIM/2026',
                'contact_email' => 'surabaya.ops@datarekayasa.example.id',
                'is_simulation' => true,
            ]
        );

        // Lowongan 7: Creative Digital Designer di Yogyakarta
        $oppJogja = Opportunity::updateOrCreate(
            ['slug' => 'creative-ui-ux-designer-intern-yogyakarta-2026'],
            [
                'company_id' => $ptNusantara->id,
                'title' => 'Creative UI/UX & Graphic Designer Intern [DATA SIMULASI]',
                'description' => "Bergabung dengan creative studio kami di Yogyakarta untuk merancang antarmuka pengguna aplikasi mobile, design system token, ilustrasi digital, dan aset visual kampanye edukasi nasional.",
                'work_mode' => Opportunity::WORK_MODE_WFO,
                'location' => 'Yogyakarta (Kotabaru Creative Hub)',
                'latitude' => -7.787720,
                'longitude' => 110.370530,
                'quota' => 2,
                'is_all_majors' => false,
                'official_application_url' => 'https://careers.tekno-nusantara.example.id/internships/uiux-jogja-2026',
                'status' => Opportunity::STATUS_ACTIVE,
                'application_deadline' => now()->addDays(25)->toDateString(),
                'source_note' => 'Kerjasama Inkubator Kreatif Kampus No. 12/DIY/2026',
                'contact_email' => 'creative.jogja@tekno-nusantara.example.id',
                'is_simulation' => true,
            ]
        );
        $oppJogja->programs()->sync([$prodiDKV->id]);

        // 7. Reset data dinamis
        AuditLog::truncate();
        SavedOpportunity::truncate();
        AcademicGradeConversion::truncate();
        InternshipFinalEvaluation::truncate();
        InternshipLogbook::truncate();
        ApplicationLog::truncate();

        // 8. Seeding Data Pelacakan & Ekosistem Magang ITB
        
        // A. Mahasiswa ITB - Lamaran 1 (STATUS: DISAHKAN DOSEN & SURAT TUGAS DIGITAL TERBIT)
        $aiMilestonesSample = [
            [
                'phase' => 'Fase 1: Onboarding, Orientasi Arsitektur & Lingkungan Rekayasa',
                'weeks' => 'Minggu 1-4',
                'activities' => 'Pengenalan codebase repository GitLab enterprise, setup docker staging environment, code review standards, dan penguasaan domain bisnis sistem.',
                'deliverables' => 'Laporan audit arsitektur sistem awal, setup local environment siap pakai, dan kelulusan modul keamanan data perusahaan.',
            ],
            [
                'phase' => 'Fase 2: Implementasi Layanan Backend & Modul Basis Data',
                'weeks' => 'Minggu 5-10',
                'activities' => 'Pengembangan endpoint RESTful API terstandarisasi, migrasi skema tabel, indexing query kompleks, dan penulisan unit test otomatis.',
                'deliverables' => '4 Service API baru terintegrasi, dokumentasi OpenAPI/Swagger, serta 85% code coverage PHPUnit.',
            ],
            [
                'phase' => 'Fase 3: Integrasi Sistem Pihak Ketiga & Midterm Review MBKM',
                'weeks' => 'Minggu 11-16',
                'activities' => 'Integrasi gateway pembayaran dan webhook event-driven architecture, serta presentasi progres tengah semester ke Dosen Pembimbing ITB.',
                'deliverables' => 'Modul integrasi pembayaran live staging dan draf Laporan Kemajuan Magang STEI ITB.',
            ],
            [
                'phase' => 'Fase 4: Optimasi Performa, Stress Testing & Pipeline CI/CD',
                'weeks' => 'Minggu 17-20',
                'activities' => 'Caching Redis, query profiling, load testing dengan k6/JMeter, dan otomatisasi deployment pipeline.',
                'deliverables' => 'Laporan uji beban performa dan throughput 500 RPS dengan latency di bawah 200ms.',
            ],
            [
                'phase' => 'Fase 5: Final Handover, Diseminasi Ilmiah & Sidang Magang',
                'weeks' => 'Minggu 21-24',
                'activities' => 'Penyusunan dokumentasi teknis sistem lengkap, handover tugas ke tim internal, dan penyusunan naskah sidang magang 20 SKS.',
                'deliverables' => 'Buku Laporan Akhir Magang Resmi STEI ITB dan lembar penilaian industri dari mentor lapangan.',
            ],
        ];

        $appBackend = ApplicationLog::create([
            'user_id' => $userMahasiswaITB->id,
            'opportunity_id' => $oppBackend->id,
            'status' => ApplicationLog::STATUS_APPROVED_DOSEN,
            'applied_at' => now()->subDays(60),
            'interview_scheduled_at' => now()->subDays(55),
            'application_number' => 'ITB-APP-2611-A812',
            'partner_notes' => 'Kandidat lulus interview teknis algoritma dan arsitektur database dengan nilai memuaskan A.',
            'supervisor_id' => $userDosenITB->id,
            'supervisor_approved_at' => now()->subDays(50),
            'supervisor_notes' => 'Disetujui untuk ekuivalensi penuh 20 SKS MBKM Magang Industri STEI ITB.',
            'verification_token' => 'itb-letter-sample-token-2026',
            'official_letter_number' => 'No. 342/IT1.C01/PP/2026',
            'digital_seal_sha256' => hash('sha256', '1|No. 342/IT1.C01/PP/2026|13521001|1|1|2026-11-05T00:00:00+00:00|sample-key'),
            'schedule_ai_summary' => 'Jadwal 24 minggu terstruktur (960 jam) diselaraskan oleh Gemini AI Scheduler dengan beban 20 SKS MBKM STEI ITB dan kalender akademik semester ganjil.',
            'schedule_milestones' => $aiMilestonesSample,
            'notes' => 'Lamaran jalur resmi STEI ITB ke PT Teknologi Nusantara Solusi.',
            'external_application_url' => $oppBackend->official_application_url,
        ]);

        // Seeding 8 Minggu Logbook Realistis (Total: 320 Jam Terverifikasi & Tervalidasi 3-Pihak)
        $sampleLogsData = [
            [
                'week' => 1,
                'days_ago' => 49,
                'phase' => 'Fase 1: Onboarding, Orientasi Arsitektur & Lingkungan Rekayasa',
                'title' => 'Onboarding Teknis, Setup Docker Staging & Audit Arsitektur Awal',
                'desc' => 'Melakukan orientasi budaya engineering PT Teknologi Nusantara Solusi, instalasi docker-compose local environment, konfigurasi VPN internal, dan memahami standar clean architecture microservices.',
                'url' => 'https://github.com/magangnusa-demo/backend-service/pull/1',
                'tags' => ['Docker', 'Clean Architecture', 'Environment Setup'],
                'm_notes' => 'Ahmad menyelesaikan setup dan memahami guideline git flow dalam waktu kurang dari 2 hari. Sangat mandiri.',
                's_notes' => 'Tervalidasi CPL Pembelajaran Pemrograman & Lingkungan Rekayasa STEI ITB.',
            ],
            [
                'week' => 2,
                'days_ago' => 42,
                'phase' => 'Fase 1: Onboarding, Orientasi Arsitektur & Lingkungan Rekayasa',
                'title' => 'Analisis Skema Database & Kepatuhan Standar UU PDP No. 27/2022',
                'desc' => 'Mengkaji diagram ERD basis data PostgreSQL, melakukan identifikasi kolom PII (Personally Identifiable Information), serta menyusun dokumen audit kepatuhan enkripsi data at-rest.',
                'url' => 'https://github.com/magangnusa-demo/backend-service/pull/4',
                'tags' => ['PostgreSQL', 'UU PDP 2022', 'Data Modeling'],
                'm_notes' => 'Pemahaman regulasi UU PDP sangat baik dan rekomendasi enkripsi diadopsi langsung oleh tim security.',
                's_notes' => 'Tervalidasi CPL Etika Profesi & Keamanan Data Akademik.',
            ],
            [
                'week' => 3,
                'days_ago' => 35,
                'phase' => 'Fase 1: Onboarding, Orientasi Arsitektur & Lingkungan Rekayasa',
                'title' => 'Implementasi Service Layer Autentikasi OAuth2 & Role-Based Access Control',
                'desc' => 'Membangun middleware RBAC untuk memisahkan hak akses antara Administrator Sistem, Evaluator, dan Peserta Magang dengan JWT claim token.',
                'url' => 'https://github.com/magangnusa-demo/backend-service/pull/9',
                'tags' => ['OAuth2', 'RBAC', 'Middleware Security'],
                'm_notes' => 'Kode sangat modular, penamaan class konsisten dengan domain-driven design perusahaan.',
                's_notes' => 'Tervalidasi CPL Rekayasa Sistem Berorientasi Objek Lanjut.',
            ],
            [
                'week' => 4,
                'days_ago' => 28,
                'phase' => 'Fase 1: Onboarding, Orientasi Arsitektur & Lingkungan Rekayasa',
                'title' => 'Refactoring Skema Logging & Penerbitan Tamper-Evident SHA-256 Seals',
                'desc' => 'Mengintegrasikan fungsi kriptografi SHA-256 pada setiap mutasi data audit trail untuk menjamin keabsahan bukti pemagangan untuk pelaporan Super Tax Deduction PMK 128.',
                'url' => 'https://github.com/magangnusa-demo/backend-service/pull/15',
                'tags' => ['Cryptography', 'SHA-256', 'Audit Trail PMK 128'],
                'm_notes' => 'Fase 1 tuntas dengan hasil evaluasi sempurna (160 jam). Siap masuk sprint implementasi fitur inti.',
                's_notes' => 'Evaluasi Akhir Fase 1: Capaian Pembelajaran Lulusan terpenuhi 100%.',
            ],
            [
                'week' => 5,
                'days_ago' => 21,
                'phase' => 'Fase 2: Implementasi Layanan Backend & Modul Basis Data',
                'title' => 'Pengembangan RESTful API Integrasi Akademik SIAKAD Kampus',
                'desc' => 'Mengembangkan endpoint verifikasi data mahasiswa dengan signature header HMAC SHA-256 dan penanganan error failover sesuai standar interoperabilitas nasional.',
                'url' => 'https://github.com/magangnusa-demo/backend-service/pull/22',
                'tags' => ['REST API', 'HMAC SHA-256', 'SIAKAD Gateway'],
                'm_notes' => 'API contract testing berjalan lancar saat disimulasikan bersama mock server ITB.',
                's_notes' => 'Tervalidasi CPL Interoperabilitas & Komunikasi Antar Sistem Perangkat Lunak.',
            ],
            [
                'week' => 6,
                'days_ago' => 14,
                'phase' => 'Fase 2: Implementasi Layanan Backend & Modul Basis Data',
                'title' => 'Pembangunan Asynchronous Webhook Dispatcher untuk Enterprise ATS HRD',
                'desc' => 'Membuat asynchronous webhook worker untuk mengirim status seleksi pelamar dan Letter of Acceptance (LoA) secara otomatis dari ATS mitra industri.',
                'url' => 'https://github.com/magangnusa-demo/backend-service/pull/28',
                'tags' => ['Webhooks', 'Queue Worker', 'Event-Driven'],
                'm_notes' => 'Penanganan retry exponential backoff sangat stabil di bawah uji latensi simulasi.',
                's_notes' => 'Tervalidasi CPL Arsitektur Sistem Terdistribusi & Message Broker.',
            ],
            [
                'week' => 7,
                'days_ago' => 7,
                'phase' => 'Fase 2: Implementasi Layanan Backend & Modul Basis Data',
                'title' => 'Otomatisasi Automated Test Suite PHPUnit (Integrasi & Regression Test)',
                'desc' => 'Menulis unit dan feature tests untuk menguji alur integrasi end-to-end, memastikan zero failure pada regression test suite dan coverage di atas 85%.',
                'url' => 'https://github.com/magangnusa-demo/backend-service/pull/35',
                'tags' => ['PHPUnit', 'Automated Testing', 'CI/CD Pipeline'],
                'm_notes' => 'Test suite coverage modul mencapai 90%. Kualitas verifikasi kode sangat terjamin.',
                's_notes' => 'Tervalidasi CPL Penjaminan Mutu & Pengujian Perangkat Lunak (QA).',
            ],
            [
                'week' => 8,
                'days_ago' => 1,
                'phase' => 'Fase 2: Implementasi Layanan Backend & Modul Basis Data',
                'title' => 'Integrasi Dasbor Smart Schedule & Penghitungan Akumulasi 960 Jam MBKM',
                'desc' => 'Membangun tampilan visual radial gauge dan timeline 24 minggu untuk memantau ritme jam kerja magang mahasiswa berbasis ekuivalensi 20 SKS terstandarisasi.',
                'url' => 'https://github.com/magangnusa-demo/backend-service/pull/42',
                'tags' => ['Smart Schedule', 'Bento UI', 'MBKM 20 SKS'],
                'm_notes' => 'Akumulasi jam kerja tervalidasi mencapai 320 Jam (33.3%). Evaluasi tengah semester berjalan sangat mulus.',
                's_notes' => 'Validasi Dosen STEI ITB: Minggu ke-8 tuntas disahkan. Mahasiswa siap melanjutkan sprint Minggu ke-9.',
            ],
        ];

        foreach ($sampleLogsData as $item) {
            $log = InternshipLogbook::create([
                'application_log_id' => $appBackend->id,
                'week_number' => $item['week'],
                'activity_date' => now()->subDays($item['days_ago'])->toDateString(),
                'hours_spent' => 40,
                'phase_milestone' => $item['phase'],
                'activity_title' => $item['title'],
                'activity_description' => $item['desc'],
                'artifact_url' => $item['url'],
                'competency_tags' => $item['tags'],
                'mentor_status' => InternshipLogbook::MENTOR_STATUS_APPROVED,
                'mentor_rating' => 5,
                'mentor_feedback' => $item['m_notes'],
                'mentor_approved_at' => now()->subDays($item['days_ago'])->addHours(6),
                'supervisor_status' => InternshipLogbook::SUPERVISOR_STATUS_VALIDATED,
                'supervisor_feedback' => $item['s_notes'],
                'supervisor_validated_at' => now()->subDays($item['days_ago'])->addHours(12),
            ]);

            $log->update([
                'hash_sha256' => $log->computeSha256Seal(),
            ]);
        }

        // Gate 05: Evaluasi Mentor 360° Awal untuk Ahmad Fauzan di PT Teknologi Nusantara
        InternshipFinalEvaluation::create([
            'application_log_id' => $appBackend->id,
            'mentor_id' => $userPerusahaanITB->id,
            'mentor_technical_score' => 95.0,
            'mentor_problem_solving_score' => 92.0,
            'mentor_discipline_score' => 96.0,
            'mentor_communication_score' => 94.0,
            'mentor_score' => 94.25,
            'mentor_notes' => 'Ahmad menunjukkan etos kerja engineering yang prima, mampu menyelesaikan deliverable sprint tepat waktu, dan sangat adaptif terhadap arsitektur backend enterprise.',
            'mentor_return_offer' => true,
            'mentor_submitted_at' => now()->subDay(),
            'status' => InternshipFinalEvaluation::STATUS_SUBMITTED_MENTOR,
        ]);

        // B. Mahasiswa ITB - Lamaran 2 (STATUS: DITERIMA MITRA, MENUNGGU PERSETUJUAN DOSEN)
        ApplicationLog::create([
            'user_id' => $userMahasiswaITB->id,
            'opportunity_id' => $oppAnalyst->id,
            'status' => ApplicationLog::STATUS_DITERIMA,
            'applied_at' => now()->subDays(6),
            'interview_scheduled_at' => now()->subDays(3),
            'application_number' => 'ITB-APP-2611-B904',
            'partner_notes' => 'Kandidat memenuhi kualifikasi pemodelan proses bisnis BPMN dan diagram UML.',
            'verification_token' => 'itb-pending-dosen-token-2026',
            'schedule_ai_summary' => 'Jadwal analisis sistem 24 minggu diaudit oleh Gemini AI Scheduler, siap ditinjau dosen pembimbing.',
            'schedule_milestones' => $aiMilestonesSample,
            'notes' => 'Pendaftaran magang analis sistem.',
            'external_application_url' => $oppAnalyst->official_application_url,
        ]);

        // C. Legacy Mahasiswa Log & Simpanan
        SavedOpportunity::create([
            'user_id' => $userMahasiswa->id,
            'opportunity_id' => $oppAnalyst->id,
            'notes' => 'Lowongan analis sistem sangat cocok dengan fokus skripsi proses bisnis.',
        ]);

        ApplicationLog::create([
            'user_id' => $userMahasiswa->id,
            'opportunity_id' => $oppBackend->id,
            'status' => ApplicationLog::STATUS_PROSES,
            'applied_at' => now()->subDays(5),
            'application_number' => 'REG-TEKNO-2026-081',
            'notes' => 'Sudah submit CV, transkrip nilai, dan tautan GitHub. Menerima undangan interview teknis online.',
            'external_application_url' => 'https://tekno-nusantara.example.id/karir/junior-backend-intern',
        ]);

        // 9. Draf Aturan Akademik Hasil Ekstraksi Gemini AI
        $draftAiSet = AcademicRuleSet::create([
            'program_id' => $prodiIF_ITB->id,
            'version' => 'Draf AI - MBKM STEI ITB 2026.2 [SIMULASI]',
            'status' => AcademicRuleSet::STATUS_DRAFT,
            'effective_date' => now()->toDateString(),
            'approved_by_user_id' => null,
            'notes' => "[DOKUMEN SIMULASI RESMI] PANDUAN MBKM MAGANG INDUSTRI STEI ITB 2026\n\nPasal 4: Syarat Akademik Minimum\n1. Mahasiswa terdaftar sebagai mahasiswa aktif ITB.\n2. Telah menempuh minimal semester 5.\n3. Telah lulus sekurang-kurangnya 90 SKS kumulatif.\n4. Memiliki Indeks Prestasi Kumulatif (IPK) minimal 3.00.",
            'is_simulation' => true,
        ]);

        $draftAiSet->rules()->create([
            'rule_type' => AcademicRule::TYPE_SKS_MIN,
            'label' => 'SKS Kumulatif Lulus Minimal',
            'operator' => '>=',
            'expected_value' => '90',
            'is_mandatory' => true,
            'source_reference' => 'Buku Pedoman MBKM ITB Bab 3 Pasal 4 ayat 3',
        ]);

        $draftAiSet->rules()->create([
            'rule_type' => AcademicRule::TYPE_SEMESTER_MIN,
            'label' => 'Semester Aktif Perkuliahan Minimal',
            'operator' => '>=',
            'expected_value' => '5',
            'is_mandatory' => true,
            'source_reference' => 'Buku Pedoman MBKM ITB Bab 3 Pasal 4 ayat 2',
        ]);

        $draftAiSet->rules()->create([
            'rule_type' => AcademicRule::TYPE_GPA_MIN,
            'label' => 'Indeks Prestasi Kumulatif (IPK) Minimal',
            'operator' => '>=',
            'expected_value' => '3.00',
            'is_mandatory' => true,
            'source_reference' => 'Buku Pedoman MBKM ITB Bab 3 Pasal 4 ayat 4',
        ]);

        $draftAiSet->rules()->create([
            'rule_type' => AcademicRule::TYPE_ACADEMIC_STATUS,
            'label' => 'Status Kemahasiswaan Aktif',
            'operator' => '==',
            'expected_value' => 'aktif',
            'is_mandatory' => true,
            'source_reference' => 'Buku Pedoman MBKM ITB Bab 3 Pasal 4 ayat 1',
        ]);

        AuditLog::create([
            'user_id' => $userAdminProdiITB->id,
            'action' => 'ai_rule_draft_extracted',
            'auditable_type' => AcademicRuleSet::class,
            'auditable_id' => $draftAiSet->id,
            'description' => "Gemini AI Adapter mengekstrak kandidat aturan dari naskah pedoman MBKM STEI ITB (Status: DRAF, menunggu persetujuan koordinator magang)",
            'details' => ['rules_extracted' => 4, 'source_type' => 'gemini_adapter'],
            'ip_address' => '127.0.0.1',
            'created_at' => now()->subHours(2),
        ]);
    }
}
