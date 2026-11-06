<?php

namespace Database\Seeders;

use App\Models\AcademicRule;
use App\Models\AcademicRuleSet;
use App\Models\ApplicationLog;
use App\Models\AuditLog;
use App\Models\Company;
use App\Models\EmployerRequirement;
use App\Models\Institution;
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
     * Jalankan seed data simulasi berlabel untuk pilot awal MAGANGNUSA.
     */
    public function run(): void
    {
        $password = Hash::make('password');

        // 1. Institusi Pilot & Kampus Pembanding
        $uinSuska = Institution::updateOrCreate(
            ['code' => 'UIN-SUSKA'],
            [
                'name' => 'Universitas Islam Negeri Sultan Syarif Kasim Riau [DATA SIMULASI]',
                'type' => 'universitas',
                'partnership_status' => Institution::STATUS_VERIFIED,
                'address' => 'Jl. H.R. Soebrantas Km. 15 No. 155, Tuah Madani, Pekanbaru, Riau',
                'website' => 'https://uin-suska.ac.id',
                'contact_email' => 'si@uin-suska.ac.id',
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
                'is_simulation' => true,
            ]
        );

        // 2. Program Studi Pilot (Sistem Informasi UIN Suska)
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

        // 3. Perusahaan Mitra Pilot
        $ptNusantara = Company::updateOrCreate(
            ['name' => 'PT Teknologi Nusantara Solusi [DATA SIMULASI]'],
            [
                'industry' => 'Teknologi Informasi & Perangkat Lunak',
                'description' => 'Perusahaan pengembangan solusi digital enterprise dan sistem automasi industri.',
                'partnership_status' => Company::STATUS_VERIFIED,
                'website' => 'https://tekno-nusantara.example.id',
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
                'contact_person' => 'Siti Rahma',
                'contact_email' => 'partnership@datarekayasa.example.id',
                'contact_phone' => '0813-9876-5432',
                'is_simulation' => true,
            ]
        );

        // 4. Akun Demo Sintetis & Keanggotaan

        // A. Akun Mahasiswa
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

        // B. Akun Admin Prodi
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

        // Kumpulan Aturan Akademik Pilot untuk Prodi Sistem Informasi (Irisan 3)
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

        // C. Akun Perusahaan
        $userPerusahaan = User::updateOrCreate(
            ['email' => 'perusahaan@demo.magangnusa.id'],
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
                'user_id' => $userPerusahaan->id,
                'role' => User::ROLE_PERUSAHAAN,
            ],
            [
                'company_id' => $ptNusantara->id,
                'status' => Membership::STATUS_ACTIVE,
            ]
        );

        // D. Akun Admin Sistem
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

        // 5. Peluang Magang Sintetis & Persyaratan Perusahaan (Irisan 1)
        
        // Lowongan 1: Backend Developer di PT Tekno Nusantara (Aktif, Terverifikasi, Hybrid)
        $oppBackend = Opportunity::updateOrCreate(
            ['slug' => 'junior-backend-developer-laravel-2026'],
            [
                'company_id' => $ptNusantara->id,
                'title' => 'Junior Backend Developer (PHP & Laravel) [DATA SIMULASI]',
                'description' => "Bergabunglah dengan tim engineering kami untuk membangun servis backend skala enterprise. Anda akan terlibat dalam pembuatan modul REST API, optimasi query basis data relasional, dan integrasi modul pembayaran di bawah bimbingan Software Architect senior.",
                'work_mode' => Opportunity::WORK_MODE_HYBRID,
                'location' => 'Pekanbaru (Tuah Madani) & Remote',
                'quota' => 2,
                'official_application_url' => 'https://careers.tekno-nusantara.example.id/internships/backend-2026',
                'status' => Opportunity::STATUS_ACTIVE,
                'application_deadline' => now()->addDays(28)->toDateString(),
                'source_note' => 'Surat Kerja Sama Kemitraan FST UIN Suska No. 042/FST/KS/2026',
                'contact_email' => 'internship@tekno-nusantara.example.id',
                'is_simulation' => true,
            ]
        );
        $oppBackend->programs()->sync([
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
                'location' => 'Pekanbaru (Kawasan Industri Riau)',
                'quota' => 3,
                'official_application_url' => 'https://careers.tekno-nusantara.example.id/internships/system-analyst-2026',
                'status' => Opportunity::STATUS_ACTIVE,
                'application_deadline' => now()->addDays(40)->toDateString(),
                'source_note' => 'MoU Kerjasama Mitra Industri UIN Suska No. 11/MoU/2025',
                'contact_email' => 'analyst.hiring@tekno-nusantara.example.id',
                'is_simulation' => true,
            ]
        );
        $oppAnalyst->programs()->sync([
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

        // Lowongan 3: Data Analyst di PT Data Rekayasa Digital (Aktif, Status Mitra: Belum Diketahui, WFH)
        $oppData = Opportunity::updateOrCreate(
            ['slug' => 'data-analyst-business-intelligence-intern-2026'],
            [
                'company_id' => $ptDataRekayasa->id,
                'title' => 'Data Analyst & Business Intelligence Intern [DATA SIMULASI]',
                'description' => "Peluang riset data terbuka untuk menganalisis data logistik dan perilaku pengguna. Peserta akan membersihkan data mentah, menjalankan agregasi query analitik, dan membangun dashboard visual interaktif untuk manajemen.",
                'work_mode' => Opportunity::WORK_MODE_WFH,
                'location' => 'Remote (Seluruh Indonesia)',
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

        $oppData->employerRequirements()->delete();
        $oppData->employerRequirements()->createMany([
            [
                'title' => 'SQL Analitik Menengah',
                'description' => 'Mampu menggunakan aggregations, GROUP BY, subquery, dan Window Functions.',
                'is_mandatory' => true,
            ],
            [
                'title' => 'Dashboard Visualisasi Data',
                'description' => 'Familiar dengan alat seperti PowerBI, Tableau, Google Looker Studio, atau Metabase.',
                'is_mandatory' => true,
            ],
            [
                'title' => 'Analisis Statistik Dasar',
                'description' => 'Memahami metrik korelasi, mean/median, tren waktu, dan interpretasi grafik.',
                'is_mandatory' => false,
            ],
        ]);

        // Lowongan 4: Lowongan Ditutup (Status: Ditutup & Tenggat Kedaluwarsa)
        $oppClosed = Opportunity::updateOrCreate(
            ['slug' => 'fullstack-web-developer-intern-batch-1'],
            [
                'company_id' => $ptNusantara->id,
                'title' => 'Fullstack Web Developer Intern (Batch 1 Selesai) [DATA SIMULASI]',
                'description' => "Program magang intensif batch 1 telah berakhir. Peluang ini dipertahankan di database sebagai arsip rekam jejak transparansi.",
                'work_mode' => Opportunity::WORK_MODE_HYBRID,
                'location' => 'Pekanbaru',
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

        $oppClosed->employerRequirements()->delete();
        $oppClosed->employerRequirements()->create([
            'title' => 'HTML, CSS, JS Modern',
            'description' => 'Pengalaman membangun halaman landing responsif.',
            'is_mandatory' => true,
        ]);

        // 6. Rekam Jejak Audit Trail Awal (Section 8 Spesifikasi)
        AuditLog::truncate();
        SavedOpportunity::truncate();
        ApplicationLog::truncate();

        // 7. Data Simulasi Simpanan & Log Lamaran Mahasiswa (Irisan 4)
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

        AuditLog::create([
            'user_id' => $userPerusahaan->id,
            'action' => 'create_opportunity',
            'auditable_type' => Opportunity::class,
            'auditable_id' => $oppBackend->id,
            'description' => "PT Teknologi Nusantara Solusi mendaftarkan lowongan baru: {$oppBackend->title}",
            'details' => ['quota' => 2, 'mode' => 'hybrid'],
            'ip_address' => '127.0.0.1',
            'created_at' => now()->subDays(4),
        ]);

        AuditLog::create([
            'user_id' => $userAdminProdi->id,
            'action' => 'verify_opportunity',
            'auditable_type' => Opportunity::class,
            'auditable_id' => $oppBackend->id,
            'description' => "Admin Prodi SI UIN Suska menyetujui peluang: {$oppBackend->title} (20 SKS)",
            'details' => ['academic_credits' => 20, 'status' => 'disetujui'],
            'ip_address' => '127.0.0.1',
            'created_at' => now()->subDays(3),
        ]);

        AuditLog::create([
            'user_id' => $userPerusahaan->id,
            'action' => 'create_opportunity',
            'auditable_type' => Opportunity::class,
            'auditable_id' => $oppAnalyst->id,
            'description' => "PT Teknologi Nusantara Solusi mendaftarkan lowongan baru: {$oppAnalyst->title}",
            'details' => ['quota' => 3, 'mode' => 'wfo'],
            'ip_address' => '127.0.0.1',
            'created_at' => now()->subDays(1),
        ]);

        // 8. Draf Aturan Akademik Hasil Ekstraksi Gemini AI (Irisan 5 - Human-in-the-Loop Showcase)
        $draftAiSet = AcademicRuleSet::create([
            'program_id' => $prodiSI->id,
            'version' => 'Draf AI - MBKM SI UIN Suska 2026.2 [SIMULASI]',
            'status' => AcademicRuleSet::STATUS_DRAFT,
            'effective_date' => now()->toDateString(),
            'approved_by_user_id' => null, // Wajib null sebelum disahkan manusia!
            'notes' => "[DOKUMEN SIMULASI RESMI] BUKU PEDOMAN MBKM PRODI SI UIN SUSKA RIAU 2026\n\nPasal 4: Syarat Akademik Minimum\n1. Mahasiswa terdaftar sebagai mahasiswa aktif.\n2. Telah menempuh minimal semester 5.\n3. Telah lulus sekurang-kurangnya 85 SKS kumulatif.\n4. Memiliki Indeks Prestasi Kumulatif (IPK) minimal 3.20.",
            'is_simulation' => true,
        ]);

        $draftAiSet->rules()->create([
            'rule_type' => AcademicRule::TYPE_SKS_MIN,
            'label' => 'SKS Kumulatif Lulus Minimal',
            'operator' => '>=',
            'expected_value' => '85',
            'is_mandatory' => true,
            'source_reference' => 'Buku Pedoman MBKM Bab 3 Pasal 4 ayat 3',
        ]);

        $draftAiSet->rules()->create([
            'rule_type' => AcademicRule::TYPE_SEMESTER_MIN,
            'label' => 'Semester Aktif Perkuliahan Minimal',
            'operator' => '>=',
            'expected_value' => '5',
            'is_mandatory' => true,
            'source_reference' => 'Buku Pedoman MBKM Bab 3 Pasal 4 ayat 2',
        ]);

        $draftAiSet->rules()->create([
            'rule_type' => AcademicRule::TYPE_GPA_MIN,
            'label' => 'Indeks Prestasi Kumulatif (IPK) Minimal',
            'operator' => '>=',
            'expected_value' => '3.20',
            'is_mandatory' => true,
            'source_reference' => 'Buku Pedoman MBKM Bab 3 Pasal 4 ayat 4',
        ]);

        $draftAiSet->rules()->create([
            'rule_type' => AcademicRule::TYPE_ACADEMIC_STATUS,
            'label' => 'Status Kemahasiswaan Aktif',
            'operator' => '==',
            'expected_value' => 'aktif',
            'is_mandatory' => true,
            'source_reference' => 'Buku Pedoman MBKM Bab 3 Pasal 4 ayat 1',
        ]);

        AuditLog::create([
            'user_id' => $userAdminProdi->id,
            'action' => 'ai_rule_draft_extracted',
            'auditable_type' => AcademicRuleSet::class,
            'auditable_id' => $draftAiSet->id,
            'description' => "Gemini AI Adapter mengekstrak kandidat aturan dari naskah pedoman MBKM (Status: DRAF, menunggu persetujuan admin)",
            'details' => ['rules_extracted' => 4, 'source_type' => 'gemini_adapter'],
            'ip_address' => '127.0.0.1',
            'created_at' => now()->subHours(2),
        ]);
    }
}
