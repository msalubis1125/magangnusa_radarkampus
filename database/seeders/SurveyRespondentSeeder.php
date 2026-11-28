<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Institution;
use App\Models\Membership;
use App\Models\Opportunity;
use App\Models\Program;
use App\Models\SavedOpportunity;
use App\Models\StudentProfile;
use App\Models\User;
use App\Services\EligibilityLensEngine;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class SurveyRespondentSeeder extends Seeder
{
    /**
     * Bangkitkan 37 profil mahasiswa anonim berbasis kuesioner riset primer (S-01 s.d. S-37)
     * beserta 1 peluang simulasi mitra industri lokal Riau (sesuai aspirasi Q10 responden),
     * sepenuhnya patuh UU PDP No. 27/2022 (0% PII asli, seluruh entitas berlabel is_simulation = true).
     */
    public function run(): void
    {
        $csvPath = database_path('data/survey_responses_37.csv');
        if (! file_exists($csvPath)) {
            return;
        }

        $uinSuska = Institution::where('code', 'UIN-SUSKA')->first();
        if (! $uinSuska) {
            return;
        }

        $prodiSI = Program::where('institution_id', $uinSuska->id)->where('code', 'SI-UIN')->first();
        $prodiIlkom = Program::where('institution_id', $uinSuska->id)->where('code', 'ILKOM-UIN')->first();
        $prodiAkt = Program::where('institution_id', $uinSuska->id)->where('code', 'AKT-UIN')->first();
        $adminProdiUin = User::where('email', 'adminprodi@demo.magangnusa.id')->first();

        if (! $prodiSI) {
            return;
        }

        // 1. Mitra & Lowongan Simulasi Industri Lokal Riau (Sesuai Aspirasi Q10 Responden S-37 & S-01)
        $ptRappSimulasi = Company::updateOrCreate(
            ['name' => 'PT Riau Andalan Pulp & Paper (Simulasi Industri Riau)'],
            [
                'industry' => 'Industri Manufaktur Berkelanjutan & Sistem Enterprise',
                'description' => 'Simulasi mitra industri strategis wilayah Riau untuk memfasilitasi kebutuhan penempatan magang regional mahasiswa Sistem Informasi dan lintas disiplin (aspirasi riset responden S-01 & S-37).',
                'partnership_status' => Company::STATUS_VERIFIED,
                'website' => 'https://rapp-simulasi.example.id',
                'latitude' => 0.406800,
                'longitude' => 101.859600,
                'city' => 'Pangkalan Kerinci, Riau',
                'address' => ' Kompleks Industri Pangkalan Kerinci, Pelalawan, Riau 28654',
                'contact_person' => 'Hendra Syahputra, S.Kom. (Campus Relations)',
                'contact_email' => 'internship.riau@rapp-simulasi.example.id',
                'contact_phone' => '0812-7600-2865',
                'is_simulation' => true,
            ]
        );

        $oppRiau = Opportunity::updateOrCreate(
            ['slug' => 'industrial-erp-digital-operations-intern-riau-2026'],
            [
                'company_id' => $ptRappSimulasi->id,
                'title' => 'Industrial ERP & Regional Digital Operations Intern',
                'description' => 'Program magang terstruktur 24 minggu di operasional industri Riau: mendukung integrasi modul ERP rantai pasok, pelaporan analitik produksi harian, dokumentasi SOP digital, serta tata kelola administrasi lintas departemen.',
                'work_mode' => Opportunity::WORK_MODE_WFO,
                'location' => 'Pangkalan Kerinci (Riau) & Pekanbaru Representative',
                'latitude' => 0.406800,
                'longitude' => 101.859600,
                'quota' => 4,
                'is_all_majors' => true,
                'official_application_url' => 'https://rapp-simulasi.example.id/campus-internship-2026',
                'status' => Opportunity::STATUS_ACTIVE,
                'application_deadline' => now()->addDays(32)->toDateString(),
                'source_note' => 'Simulasi Kemitraan Regional Riau berdasarkan Aspirasi Survei Mahasiswa FST UIN Suska (n=37)',
                'contact_email' => 'internship.riau@rapp-simulasi.example.id',
                'is_simulation' => true,
            ]
        );

        $syncData = [
            $prodiSI->id => [
                'verification_status' => 'disetujui',
                'verified_by_user_id' => $adminProdiUin?->id,
                'verification_notes' => 'Disetujui sebagai simulasi penempatan regional Riau setara 20 SKS MBKM.',
                'verified_at' => now()->subDay(),
                'academic_credits' => 20,
            ],
        ];
        if ($prodiIlkom) {
            $syncData[$prodiIlkom->id] = [
                'verification_status' => 'disetujui',
                'verified_by_user_id' => $adminProdiUin?->id,
                'verification_notes' => 'Terbuka lintas disiplin komunikasi korporat & operasional.',
                'verified_at' => now()->subDay(),
                'academic_credits' => 20,
            ];
        }
        if ($prodiAkt) {
            $syncData[$prodiAkt->id] = [
                'verification_status' => 'disetujui',
                'verified_by_user_id' => $adminProdiUin?->id,
                'verification_notes' => 'Terbuka lintas disiplin akuntansi biaya & ERP.',
                'verified_at' => now()->subDay(),
                'academic_credits' => 20,
            ];
        }
        $oppRiau->programs()->sync($syncData);

        $oppRiau->employerRequirements()->delete();
        $oppRiau->employerRequirements()->createMany([
            [
                'title' => 'Pemahaman Proses Bisnis / Sistem Informasi Enterprise',
                'description' => 'Memahami alur kerja organisasi, pencatatan data operasional, atau dasar ERP/spreadsheet.',
                'is_mandatory' => true,
            ],
            [
                'title' => 'Kesiapan Penempatan Regional Riau (WFO)',
                'description' => 'Bersedia mengikuti jadwal kerja industri di Pangkalan Kerinci / Pekanbaru selama 24 minggu.',
                'is_mandatory' => true,
            ],
        ]);

        // 2. Baca 37 Baris Kuesioner & Bangkitkan 37 User Anonim (S-01 s.d. S-37)
        $handle = fopen($csvPath, 'r');
        if (! $handle) {
            return;
        }

        // Lewati baris header
        fgetcsv($handle);

        $sharedPasswordHash = Hash::make('password');
        $otherMajorToggle = 0;
        $index = 0;
        $createdProfiles = [];

        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) < 11) {
                continue;
            }

            $index++;
            $code = sprintf('S-%02d', $index);
            $email = sprintf('s%02d@survey.magangnusa.id', $index);

            $rawMajor = trim($row[1]);
            $cohort = (int) trim($row[2]);
            $searchStatus = trim($row[3]);
            $channels = trim($row[4]);
            $searchTime = trim($row[5]);
            $majorConfusion = trim($row[6]);
            $officialChannelAwareness = trim($row[7]);
            $mainPainPoint = trim($row[8]);
            $missedDeadline = trim($row[9]);
            $portalExpectation = preg_replace('/\s+/', ' ', trim($row[10]));

            // Pemetaan Program Studi
            if (stripos($rawMajor, 'Sistem Informasi') !== false) {
                $assignedProgram = $prodiSI;
                $nimPrefix = substr((string) $cohort, 2, 2) . '501';
            } else {
                $otherMajorToggle++;
                $assignedProgram = ($otherMajorToggle % 2 === 1 && $prodiIlkom) ? $prodiIlkom : ($prodiAkt ?? $prodiSI);
                $nimPrefix = substr((string) $cohort, 2, 2) . '509';
            }

            // Pemetaan Deterministik Angkatan -> Semester, SKS, & IPK Realistis (Akhir 2026 = Semester Ganjil)
            // Angkatan 2023 -> Sem 7 (Eligible)
            // Angkatan 2024 -> Sem 5 (Mayoritas Eligible, sebagian kecil SKS < 90 sebagai skenario uji batas)
            // Angkatan 2025 -> Sem 3 (Belum Eligible karena Sem 3 < 5 & SKS 44 < 90)
            if ($cohort <= 2023) {
                $semester = 7;
                $sks = 122 + ($index % 12); // 122..133 SKS
                $gpa = round(3.32 + (($index % 6) * 0.08), 2);
            } elseif ($cohort === 2024) {
                $semester = 5;
                // 3 responden angkatan 2024 diberi SKS 86-88 untuk merepresentasikan kasus borderline SKS < 90
                $sks = ($index % 10 === 0) ? (86 + ($index % 3)) : (92 + ($index % 11));
                $gpa = round(3.15 + (($index % 8) * 0.08), 2);
            } else {
                $semester = 3;
                $sks = 44;
                $gpa = 3.48;
            }

            // NIM Sintetis Anonim Berpola jelas (99 + kode angkatan + nomor urut kuesioner)
            $syntheticNim = sprintf('99%s%04d', $nimPrefix, $index);

            // Pemetaan minat karier dari pain point & ekspektasi Q10
            $careerInterest = match (true) {
                stripos($portalExpectation, 'rapp') !== false || stripos($portalExpectation, 'wilayah') !== false => 'Regional Operations & Enterprise Information Systems (Riau)',
                stripos($portalExpectation, 'pemerintahan') !== false => 'E-Government & Public Sector Information Systems',
                stripos($mainPainPoint, 'keterampilan') !== false || stripos($portalExpectation, 'skill') !== false => 'Business Analyst & IT Governance',
                default => 'System Analyst, ERP & Web Application Engineering',
            };

            $structuredNotes = sprintf(
                '[PERSONA KUESIONER %s | Angkatan %d | %s] Kanal info: %s | Waktu cari: %s | Bingung syarat prodi: %s | Kanal mitra resmi: %s | Kendala utama: %s | Terlewat deadline: %s | Kebutuhan portal: "%s"',
                $code,
                $cohort,
                $searchStatus,
                $channels,
                $searchTime,
                $majorConfusion,
                $officialChannelAwareness,
                $mainPainPoint,
                $missedDeadline,
                Str::limit($portalExpectation, 220)
            );

            $user = User::updateOrCreate(
                ['email' => $email],
                [
                    'name' => "Responden Survei {$code} ({$cohort})",
                    'password' => $sharedPasswordHash,
                    'role' => User::ROLE_MAHASISWA,
                    'is_active' => true,
                    'phone' => sprintf('0899-0026-%04d', $index),
                ]
            );

            Membership::updateOrCreate(
                [
                    'user_id' => $user->id,
                    'role' => User::ROLE_MAHASISWA,
                ],
                [
                    'institution_id' => $uinSuska->id,
                    'program_id' => $assignedProgram->id,
                    'status' => Membership::STATUS_ACTIVE,
                ]
            );

            $profile = StudentProfile::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'program_id' => $assignedProgram->id,
                    'nim' => $syntheticNim,
                    'semester' => $semester,
                    'sks_completed' => $sks,
                    'gpa' => $gpa,
                    'academic_status' => 'aktif',
                    'domicile_city' => 'Pekanbaru',
                    'career_interest' => $careerInterest,
                    'notes' => $structuredNotes,
                    'is_simulation' => true,
                ]
            );

            // Jika responden sedang aktif mencari magang ("Ya, sedang mencari magang"), simpan bookmark simulasi
            if (stripos($searchStatus, 'sedang mencari') !== false) {
                SavedOpportunity::updateOrCreate(
                    [
                        'user_id' => $user->id,
                        'opportunity_id' => $oppRiau->id,
                    ],
                    [
                        'notes' => "Bookmark otomatis persona {$code} (responden sedang aktif mencari magang).",
                    ]
                );
            }

            $createdProfiles[$code] = $profile;
        }

        fclose($handle);

        // 3. Jalankan Evaluasi Eligibility Lens Otomatis pada 4 Archetype Utama Survei sebagai Bukti Jejak Audit
        $oppBackend = Opportunity::where('slug', 'junior-backend-developer-laravel-2026')->first();
        if ($oppBackend) {
            $engine = new EligibilityLensEngine();
            foreach (['S-01', 'S-04', 'S-07', 'S-10'] as $sampleCode) {
                if (isset($createdProfiles[$sampleCode])) {
                    $engine->evaluate($createdProfiles[$sampleCode], $oppBackend);
                }
            }
        }
    }
}
