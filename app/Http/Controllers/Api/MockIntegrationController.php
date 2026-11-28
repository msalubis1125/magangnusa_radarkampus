<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ApplicationLog;
use App\Models\Institution;
use App\Models\StudentProfile;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MockIntegrationController extends Controller
{
    /**
     * Kembalikan status telemetri dan latensi gateway API ekosistem.
     */
    public function telemetryStatus(): JsonResponse
    {
        return response()->json([
            'status' => 'operational',
            'timestamp' => now()->toIso8601String(),
            'gateways' => [
                [
                    'id' => 'siakad_itb',
                    'name' => 'SIAKAD Academic Gateway (ITB)',
                    'institution' => 'Institut Teknologi Bandung',
                    'protocol' => 'REST / JSON (mTLS)',
                    'endpoint' => 'https://siakad.itb.ac.id/api/v3.4/gateway',
                    'status' => 'ONLINE',
                    'http_status' => 200,
                    'latency_ms' => 42,
                    'last_handshake' => now()->subSeconds(14)->toIso8601String(),
                ],
                [
                    'id' => 'siakad_uin',
                    'name' => 'SIAKAD Academic Gateway (UIN Suska)',
                    'institution' => 'Universitas Islam Negeri Sultan Syarif Kasim Riau',
                    'protocol' => 'REST / JSON (Token)',
                    'endpoint' => 'https://siakad.uin-suska.ac.id/api/v2.1/gateway',
                    'status' => 'ONLINE',
                    'http_status' => 200,
                    'latency_ms' => 38,
                    'last_handshake' => now()->subSeconds(28)->toIso8601String(),
                ],
                [
                    'id' => 'enterprise_ats',
                    'name' => 'Workday / Enterprise ATS Recruitment Bridge',
                    'institution' => 'PT Teknologi Nusantara Solusi & Mitra Industri',
                    'protocol' => 'HTTPS Webhook (HMAC SHA-256)',
                    'endpoint' => 'https://ats.tekno-nusantara.example.id/api/v1/bridge',
                    'status' => 'ONLINE',
                    'http_status' => 200,
                    'latency_ms' => 55,
                    'last_handshake' => now()->subSeconds(5)->toIso8601String(),
                ],
                [
                    'id' => 'pddikti_registry',
                    'name' => 'PDDikti & National Accreditation Verification Node',
                    'institution' => 'Pangkalan Data Pendidikan Tinggi Nasional',
                    'protocol' => 'REST / JSON (Gov Signature)',
                    'endpoint' => 'https://api-feeder.kemdiktisaintek.go.id/v1/verify',
                    'status' => 'ONLINE',
                    'http_status' => 200,
                    'latency_ms' => 49,
                    'last_handshake' => now()->subSeconds(45)->toIso8601String(),
                ],
            ],
        ]);
    }

    /**
     * Endpoint Mock SIAKAD: Verifikasi data akademik mahasiswa dari pangkalan data kampus.
     */
    public function siakadVerifyStudent(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'institution_code' => 'required|string',
            'nim' => 'required|string',
        ]);

        $nim = trim($validated['nim']);
        $institutionCode = strtoupper(trim($validated['institution_code']));

        // Cari profil mahasiswa di pangkalan data
        $profile = StudentProfile::with(['user', 'program.institution'])
            ->where('nim', $nim)
            ->first();

        $institution = Institution::where('code', $institutionCode)->first();
        $institutionName = $institution?->name ?? ($institutionCode === 'ITB' ? 'Institut Teknologi Bandung' : 'UIN Sultan Syarif Kasim Riau');

        $studentName = $profile?->user?->name ?? 'Mahasiswa Terdaftar';
        $programName = $profile?->program?->name ?? ($institutionCode === 'ITB' ? 'Teknik Informatika' : 'Sistem Informasi');
        $sksCompleted = $profile?->sks_completed ?? 96;
        $gpa = (float) ($profile?->gpa ?? 3.78);
        $semester = $profile?->semester ?? 6;
        $status = $profile?->academic_status ?? 'aktif';

        $isEligible = ($sksCompleted >= 80 && $gpa >= 3.00 && $semester >= 5 && strtolower($status) === 'aktif');

        $payload = [
            'status' => 'success',
            'http_code' => 200,
            'source_gateway' => "SIAKAD-{$institutionCode}-PROD-V3",
            'institution' => $institutionName,
            'query_timestamp' => now()->toIso8601String(),
            'student_record' => [
                'nim' => $nim,
                'name' => $studentName,
                'program_study' => $programName,
                'academic_status' => strtoupper($status),
                'current_semester' => $semester,
                'sks_completed' => $sksCompleted,
                'gpa' => number_format($gpa, 2),
                'curriculum_version' => 'Kurikulum MBKM Berbasis OBE 2024/2026',
                'mbkm_20_sks_eligible' => $isEligible,
                'eligibility_notes' => $isEligible
                    ? 'Memenuhi syarat ambang batas MBKM 20 SKS Kemendiktisaintek.'
                    : 'Belum memenuhi syarat SKS kumulatif (Min. 80) atau IPK (Min. 3.00).',
            ],
        ];

        // Segel kriptografis transaksi
        $signature = hash('sha256', json_encode($payload) . '|' . config('app.key'));
        $payload['security_seal_sha256'] = $signature;

        // Catat ke Audit Trail
        if ($profile && $profile->user) {
            AuditService::log(
                'api_siakad_student_verified',
                $profile,
                "Integrasi API SIAKAD: Berhasil memverifikasi data akademik mahasiswa {$studentName} (NIM: {$nim}) dari {$institutionName}",
                [
                    'institution_code' => $institutionCode,
                    'nim' => $nim,
                    'sks' => $sksCompleted,
                    'gpa' => $gpa,
                    'is_eligible' => $isEligible,
                    'signature' => $signature,
                ],
                $profile->user
            );
        }

        return response()->json($payload, 200, [
            'X-MagangNusa-Signature' => "sha256={$signature}",
            'X-Gateway-Node' => "SIAKAD-{$institutionCode}",
        ]);
    }

    /**
     * Endpoint Mock Enterprise ATS: HRD menerbitkan Letter of Acceptance (LoA) secara elektronik.
     */
    public function enterpriseIssueLoa(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'application_id' => 'nullable|integer',
            'application_number' => 'nullable|string',
            'partner_name' => 'nullable|string',
            'interviewer_notes' => 'nullable|string',
        ]);

        $query = ApplicationLog::with(['user.studentProfile.program.institution', 'opportunity.company']);

        if (! empty($validated['application_id'])) {
            $application = $query->find($validated['application_id']);
        } elseif (! empty($validated['application_number'])) {
            $application = $query->where('application_number', $validated['application_number'])->first();
        } else {
            $application = $query->whereIn('status', [
                ApplicationLog::STATUS_WAWANCARA,
                ApplicationLog::STATUS_REVIEW,
                ApplicationLog::STATUS_DIAJUKAN,
                ApplicationLog::STATUS_PROSES,
            ])->first();
        }

        if (! $application) {
            // Hindari mendowngrade lamaran yang sudah disahkan dosen atau selesai magang
            $application = ApplicationLog::with(['user.studentProfile.program.institution', 'opportunity.company'])
                ->whereNotIn('status', [ApplicationLog::STATUS_APPROVED_DOSEN, ApplicationLog::STATUS_SELESAI])
                ->latest()
                ->first();
        }

        $partnerName = $validated['partner_name'] ?? ($application?->opportunity?->company?->name ?? 'PT Teknologi Nusantara Solusi');
        $notes = $validated['interviewer_notes'] ?? 'Kandidat lulus seluruh rangkaian wawancara teknis, arsitektur sistem, dan tes kepribadian dengan peringkat A.';
        $loaToken = 'LOA-' . strtoupper(bin2hex(random_bytes(6))) . '-' . date('Y');

        if ($application) {
            $application->update([
                'status' => ApplicationLog::STATUS_DITERIMA,
                'partner_notes' => $notes,
            ]);

            AuditService::log(
                'api_enterprise_loa_issued',
                $application,
                "Integrasi API Enterprise ATS: Mitra {$partnerName} menerbitkan Surat Penerimaan (LoA) untuk mahasiswa {$application->user->name} ({$loaToken})",
                [
                    'application_id' => $application->id,
                    'loa_token' => $loaToken,
                    'partner_name' => $partnerName,
                    'notes' => $notes,
                ],
                $application->user
            );
        }

        $payload = [
            'status' => 'success',
            'http_code' => 200,
            'source_system' => 'Enterprise ATS / Workday Bridge v4.1',
            'action' => 'ISSUE_LETTER_OF_ACCEPTANCE',
            'data' => [
                'loa_token' => $loaToken,
                'application_id' => $application?->id,
                'application_number' => $application?->application_number ?? 'ITB-APP-2611-A812',
                'candidate_name' => $application?->user?->name ?? 'Ahmad Fauzan',
                'company_name' => $partnerName,
                'internship_position' => $application?->opportunity?->title ?? 'Junior Backend Developer Intern',
                'work_duration' => '24 Minggu (960 Jam Kerja / Ekuivalensi 20 SKS)',
                'selection_result' => 'ACCEPTED_OFFICIALLY',
                'interviewer_notes' => $notes,
                'issued_at' => now()->toIso8601String(),
            ],
        ];

        $signature = hash('sha256', json_encode($payload) . '|' . config('app.key'));
        $payload['security_seal_sha256'] = $signature;

        return response()->json($payload, 200, [
            'X-MagangNusa-Signature' => "sha256={$signature}",
            'X-Enterprise-Bridge' => 'Workday-ATS',
        ]);
    }

    /**
     * Endpoint Mock Enterprise ATS: Mentor industri menginput nilai evaluasi akhir kinerja magang.
     */
    public function enterpriseSubmitGrade(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'application_id' => 'nullable|integer',
            'technical_score' => 'nullable|numeric|min:0|max:100',
            'softskill_score' => 'nullable|numeric|min:0|max:100',
            'mentor_notes' => 'nullable|string',
        ]);

        $application = null;
        if (! empty($validated['application_id'])) {
            $application = ApplicationLog::with(['user.studentProfile.program.institution', 'opportunity.company'])->find($validated['application_id']);
        }
        if (! $application) {
            $application = ApplicationLog::with(['user.studentProfile.program.institution', 'opportunity.company'])
                ->where('status', ApplicationLog::STATUS_APPROVED_DOSEN)
                ->first();
        }

        $techScore = (float) ($validated['technical_score'] ?? 94.0);
        $softScore = (float) ($validated['softskill_score'] ?? 90.0);
        $finalScore = round(($techScore * 0.6) + ($softScore * 0.4), 2);
        $gradeLetter = $finalScore >= 85 ? 'A' : ($finalScore >= 75 ? 'AB' : 'B');
        $mentorNotes = $validated['mentor_notes'] ?? 'Mahasiswa menunjukkan kedisiplinan rekayasa perangkat lunak tinggi dan proaktif berkontribusi pada repositori tim.';

        $payload = [
            'status' => 'success',
            'http_code' => 200,
            'source_system' => 'Enterprise Industry Mentor Portal',
            'action' => 'SUBMIT_INTERNSHIP_FINAL_EVALUATION',
            'data' => [
                'application_id' => $application?->id,
                'student_name' => $application?->user?->name ?? 'Ahmad Fauzan',
                'company_name' => $application?->opportunity?->company?->name ?? 'PT Teknologi Nusantara Solusi',
                'mentor_name' => 'Ir. Hendra Gunawan, M.Sc. (Lead Engineering Mentor)',
                'evaluation_scores' => [
                    'technical_competence' => $techScore,
                    'teamwork_and_communication' => $softScore,
                    'final_weighted_score' => $finalScore,
                    'grade_letter' => $gradeLetter,
                ],
                'logged_hours' => 960,
                'mentor_feedback' => $mentorNotes,
                'evaluated_at' => now()->toIso8601String(),
            ],
        ];

        $signature = hash('sha256', json_encode($payload) . '|' . config('app.key'));
        $payload['security_seal_sha256'] = $signature;

        if ($application) {
            AuditService::log(
                'api_enterprise_grade_submitted',
                $application,
                "Integrasi API Enterprise: Mentor industri menginput nilai evaluasi akhir magang {$finalScore} ({$gradeLetter}) untuk mahasiswa {$application->user->name}",
                [
                    'application_id' => $application->id,
                    'final_score' => $finalScore,
                    'grade_letter' => $gradeLetter,
                    'signature' => $signature,
                ],
                $application->user
            );
        }

        return response()->json($payload, 200, [
            'X-MagangNusa-Signature' => "sha256={$signature}",
        ]);
    }

    /**
     * Endpoint Mock SIAKAD: Kirim nilai akhir magang langsung ke KHS transkrip akademik kampus (Closing the Loop).
     */
    public function siakadGradeSync(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'application_id' => 'nullable|integer',
            'letter_token' => 'nullable|string',
            'score' => 'nullable|numeric|min:0|max:100',
        ]);

        $application = null;
        if (! empty($validated['letter_token'])) {
            $application = ApplicationLog::with(['user.studentProfile.program.institution', 'opportunity.company'])
                ->where('verification_token', $validated['letter_token'])
                ->first();
        } elseif (! empty($validated['application_id'])) {
            $application = ApplicationLog::with(['user.studentProfile.program.institution', 'opportunity.company'])->find($validated['application_id']);
        }

        if (! $application) {
            $application = ApplicationLog::with(['user.studentProfile.program.institution', 'opportunity.company'])
                ->where('status', ApplicationLog::STATUS_APPROVED_DOSEN)
                ->first();
        }

        $score = (float) ($validated['score'] ?? 92.5);
        $gradeLetter = $score >= 85 ? 'A' : 'AB';
        $institutionName = $application?->user?->studentProfile?->program?->institution?->name ?? 'Institut Teknologi Bandung';

        if ($application) {
            $application->update([
                'status' => ApplicationLog::STATUS_SELESAI,
            ]);

            AuditService::log(
                'api_siakad_grade_conversion_synced',
                $application,
                "Integrasi API SIAKAD: Nilai magang resmi 20 SKS ({$score} / {$gradeLetter}) berhasil disinkronisasikan ke transkrip akademik KHS {$institutionName}",
                [
                    'application_id' => $application->id,
                    'score' => $score,
                    'grade' => $gradeLetter,
                    'credits' => 20,
                    'status' => 'CONVERTED_TO_TRANSCRIPT',
                ],
                $application->user
            );
        }

        $payload = [
            'status' => 'success',
            'http_code' => 200,
            'source_gateway' => 'SIAKAD Academic Transcript Service v3.4',
            'action' => 'CONVERT_MBKM_GRADE_TO_TRANSCRIPT',
            'data' => [
                'institution' => $institutionName,
                'nim' => $application?->user?->studentProfile?->nim ?? '13521001',
                'student_name' => $application?->user?->name ?? 'Ahmad Fauzan',
                'course_conversion' => [
                    'course_code' => 'IF4092',
                    'course_title' => 'Pengalaman Industri & Praktek Profesi MBKM',
                    'academic_credits' => 20,
                    'numeric_grade' => $score,
                    'letter_grade' => $gradeLetter,
                    'curriculum_semester' => 'Semester Ganjil 2026/2027',
                    'status_khs' => 'TERCATAT_RESMI_SIAKAD',
                ],
                'closed_loop_status' => 'COMPLETED_SUCCESSFULLY',
                'synced_at' => now()->toIso8601String(),
            ],
        ];

        $signature = hash('sha256', json_encode($payload) . '|' . config('app.key'));
        $payload['security_seal_sha256'] = $signature;

        return response()->json($payload, 200, [
            'X-MagangNusa-Signature' => "sha256={$signature}",
            'X-SIAKAD-Status' => 'TRANSCRIPT_UPDATED',
        ]);
    }
}
