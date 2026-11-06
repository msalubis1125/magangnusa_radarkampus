<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Institution;
use App\Models\Membership;
use App\Models\Program;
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
    }
}
