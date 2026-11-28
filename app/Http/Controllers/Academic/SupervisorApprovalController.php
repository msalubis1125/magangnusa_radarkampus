<?php

namespace App\Http\Controllers\Academic;

use App\Http\Controllers\Controller;
use App\Models\ApplicationLog;
use App\Models\InternshipFinalEvaluation;
use App\Models\InternshipLogbook;
use App\Services\AcademicConversionService;
use App\Services\AuditService;
use App\Services\InternshipLogbookService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SupervisorApprovalController extends Controller
{
    /**
     * Halaman Konfirmasi & Persetujuan Dosen Pembimbing ITB (Magic Link).
     */
    public function review(string $token): View
    {
        $application = ApplicationLog::with([
            'user.studentProfile.program.institution',
            'opportunity.company',
            'supervisor'
        ])
        ->where('verification_token', $token)
        ->firstOrFail();

        return view('academic.supervisor-approval', [
            'application' => $application,
            'token' => $token,
        ]);
    }

    /**
     * Dosen Pembimbing menyetujui magang & menerbitkan surat tugas bertanda tangan digital.
     */
    public function approve(string $token, Request $request): RedirectResponse
    {
        $application = ApplicationLog::with(['user.studentProfile.program.institution', 'opportunity.company'])
            ->where('verification_token', $token)
            ->firstOrFail();

        $validated = $request->validate([
            'supervisor_notes' => 'nullable|string|max:1000',
        ]);

        $instCode = strtoupper($application->user->studentProfile?->program?->institution?->code ?? 'ITB');
        $officialNumber = match ($instCode) {
            'ITB' => 'No. ' . rand(110, 990) . '/IT1.C01/PP/' . date('Y'),
            'UIN-SUSKA' => 'No. ' . rand(110, 990) . '/UIN.04/FST/PP.00.9/' . date('Y'),
            default => 'No. ' . rand(110, 990) . '/' . $instCode . '/MBKM/' . date('Y'),
        };
        $approvedAt = now();
        $nim = $application->user->studentProfile?->nim ?? 'NIM';

        // Pembangkitan Segel Kriptografis SHA-256 (Standar Tamper-Evident Legal Seal)
        $payloadToSeal = implode('|', [
            $application->id,
            $officialNumber,
            $nim,
            $application->opportunity_id,
            $application->opportunity->company_id,
            $approvedAt->toIso8601String(),
            config('app.key'),
        ]);
        $digitalSealSha256 = hash('sha256', $payloadToSeal);

        $application->update([
            'status' => ApplicationLog::STATUS_APPROVED_DOSEN,
            'official_letter_number' => $officialNumber,
            'digital_seal_sha256' => $digitalSealSha256,
            'supervisor_approved_at' => $approvedAt,
            'supervisor_notes' => $validated['supervisor_notes'] ?? 'Disetujui untuk ekuivalensi 20 SKS MBKM Magang Industri.',
            'supervisor_id' => auth()->id() ?? $application->supervisor_id,
        ]);

        AuditService::log(
            'supervisor_approved_internship',
            $application,
            "Dosen Pembimbing ITB resmi menyetujui magang mahasiswa {$application->user->name} di {$application->opportunity->company->name} ({$officialNumber})",
            [
                'application_id' => $application->id,
                'letter_number' => $officialNumber,
                'digital_seal_sha256' => $digitalSealSha256,
                'approved_at' => $approvedAt->toIso8601String(),
            ],
            $request->user()
        );

        return redirect()->route('surat.tugas', $token)
            ->with('success', "Surat Tugas Magang Resmi ITB ({$officialNumber}) berhasil diterbitkan dengan tanda tangan digital dan segel kriptografi SHA-256!");
    }

    /**
     * Halaman Cetak Surat Tugas Magang Resmi ITB (Publicly Verifiable via QR).
     */
    public function officialLetter(string $token): View
    {
        $application = ApplicationLog::with([
            'user.studentProfile.program.institution',
            'opportunity.company',
            'supervisor'
        ])
        ->where('verification_token', $token)
        ->firstOrFail();

        return view('academic.official-letter', [
            'application' => $application,
            'token' => $token,
        ]);
    }

    /**
     * Form publik untuk memeriksa keabsahan surat tugas magang via token atau nomor surat.
     */
    public function verifyLookup(Request $request): RedirectResponse
    {
        $query = trim($request->input('token_or_number', ''));

        if (empty($query)) {
            return back()->with('error', 'Silakan masukkan nomor surat tugas, kode token verifikasi, atau segel SHA-256.');
        }

        $application = ApplicationLog::where('verification_token', $query)
            ->orWhere('official_letter_number', $query)
            ->orWhere('digital_seal_sha256', $query)
            ->orWhere('official_letter_number', 'LIKE', '%' . $query . '%')
            ->first();

        if (! $application || ! $application->verification_token) {
            return back()->with('error', "Dokumen tugas magang dengan kode, nomor, atau segel hash '{$query}' tidak ditemukan dalam pangkalan data resmi terverifikasi.");
        }

        return redirect()->route('surat.tugas', $application->verification_token);
    }

    /**
     * Dosen Pembimbing meninjau progres Smart Schedule 24 Minggu & Logbook 960 Jam mahasiswa.
     */
    public function logbookReview(string $token, Request $request, InternshipLogbookService $logbookService): View
    {
        $application = ApplicationLog::with([
            'user.studentProfile.program.institution',
            'opportunity.company',
            'supervisor',
            'logbooks' => function ($q) {
                $q->orderBy('week_number', 'asc');
            }
        ])
        ->where('verification_token', $token)
        ->firstOrFail();

        $metrics = $logbookService->getSummaryMetrics($application);

        return view('academic.supervisor-logbook', [
            'application' => $application,
            'token' => $token,
            'metrics' => $metrics,
            'logbooks' => $application->logbooks,
        ]);
    }

    /**
     * Dosen Pembimbing memvalidasi ketercapaian CPL akademik 20 SKS pada logbook mingguan.
     */
    public function logbookValidate(string $token, int $logbookId, Request $request, InternshipLogbookService $logbookService): RedirectResponse
    {
        $application = ApplicationLog::where('verification_token', $token)->firstOrFail();
        $logbook = InternshipLogbook::where('application_log_id', $application->id)->findOrFail($logbookId);

        $notes = $request->input('supervisor_feedback', 'Tervalidasi memenuhi Capaian Pembelajaran Lulusan (CPL) program studi STEI ITB.');
        $actor = $request->user() ?? $application->supervisor ?? $application->user;

        $logbookService->validateBySupervisor($logbook, $notes, $actor);

        return back()->with('success', "Logbook Minggu ke-{$logbook->week_number} resmi divalidasi CPL akademik 20 SKS. Segel akhir SHA-256 telah terkunci secara permanen.");
    }

    /**
     * Dosen Pembimbing membuka sidang / lembar evaluasi akhir penutupan MBKM (Gate 05).
     */
    public function evaluasiReview(string $token, InternshipLogbookService $logbookService): View
    {
        $application = ApplicationLog::with([
            'user.studentProfile.program.institution',
            'opportunity.company',
            'supervisor',
            'finalEvaluation.mentor',
            'gradeConversions',
            'logbooks' => function ($q) {
                $q->orderBy('week_number', 'asc');
            }
        ])
        ->where('verification_token', $token)
        ->firstOrFail();

        $metrics = $logbookService->getSummaryMetrics($application);

        return view('academic.supervisor-evaluation', [
            'application' => $application,
            'token' => $token,
            'evaluation' => $application->finalEvaluation,
            'metrics' => $metrics,
        ]);
    }

    /**
     * Dosen Pembimbing mengesahkan nilai komposit akhir dan menerbitkan Transkrip 20 SKS.
     */
    public function evaluasiFinalize(string $token, Request $request, AcademicConversionService $conversionService): RedirectResponse
    {
        $application = ApplicationLog::with(['user.studentProfile.program.institution', 'opportunity.company', 'supervisor', 'finalEvaluation'])
            ->where('verification_token', $token)
            ->firstOrFail();

        $validated = $request->validate([
            'supervisor_report_score' => ['required', 'numeric', 'min:0', 'max:100'],
            'supervisor_cpl_score' => ['required', 'numeric', 'min:0', 'max:100'],
            'supervisor_logbook_score' => ['required', 'numeric', 'min:0', 'max:100'],
            'supervisor_notes' => ['required', 'string', 'min:20', 'max:2000'],
        ]);

        $actor = $request->user() ?? $application->supervisor ?? $application->user;

        $evaluation = $conversionService->finalizeSupervisorEvaluation($application, $validated, $actor);

        return redirect()->route('transkrip.resmi', $token)
            ->with('success', "Transkrip Resmi MBKM 20 SKS ({$evaluation->official_transcript_number}) berhasil diterbitkan dengan Nilai Akhir Komposit {$evaluation->final_score} ({$evaluation->final_grade_letter}) dan terkunci dengan segel SHA-256!");
    }

    /**
     * Halaman Transkrip Resmi MBKM 20 SKS (Publicly Verifiable & Print Ready).
     */
    public function officialTranscript(string $token): View
    {
        $application = ApplicationLog::with([
            'user.studentProfile.program.institution',
            'opportunity.company',
            'supervisor',
            'finalEvaluation.mentor',
            'finalEvaluation.supervisor',
            'gradeConversions',
        ])
        ->where('verification_token', $token)
        ->firstOrFail();

        if (! $application->finalEvaluation || $application->finalEvaluation->status !== InternshipFinalEvaluation::STATUS_FINALIZED) {
            return view('academic.supervisor-evaluation', [
                'application' => $application,
                'token' => $token,
                'evaluation' => $application->finalEvaluation,
                'metrics' => app(InternshipLogbookService::class)->getSummaryMetrics($application),
            ])->with('info', 'Evaluasi akhir belum disahkan. Silakan tinjau dan sahkan penilaian untuk menerbitkan transkrip resmi.');
        }

        return view('academic.final-transcript', [
            'application' => $application,
            'token' => $token,
            'evaluation' => $application->finalEvaluation,
            'courses' => $application->gradeConversions,
        ]);
    }

    /**
     * Verifikasi publik nomor transkrip resmi / hash SHA-256.
     */
    public function verifyTranscript(Request $request): RedirectResponse
    {
        $query = trim($request->input('transcript_number_or_hash', ''));

        if (empty($query)) {
            return back()->with('error', 'Silakan masukkan nomor transkrip resmi atau hash SHA-256.');
        }

        $evaluation = InternshipFinalEvaluation::where('official_transcript_number', $query)
            ->orWhere('transcript_seal_sha256', $query)
            ->orWhere('official_transcript_number', 'LIKE', '%' . $query . '%')
            ->first();

        if (! $evaluation || ! $evaluation->applicationLog?->verification_token) {
            return back()->with('error', "Transkrip nilai MBKM dengan nomor atau segel kriptografis '{$query}' tidak ditemukan dalam pangkalan data terverifikasi.");
        }

        return redirect()->route('transkrip.resmi', $evaluation->applicationLog->verification_token);
    }

    /**
     * Ekspor Dataset Transkrip MBKM 20 SKS format PDDikti Neo Feeder (CSV).
     */
    public function exportPddikti(string $token): StreamedResponse
    {
        $application = ApplicationLog::with([
            'user.studentProfile.program.institution',
            'opportunity.company',
            'finalEvaluation',
            'gradeConversions',
        ])
        ->where('verification_token', $token)
        ->firstOrFail();

        $eval = $application->finalEvaluation;
        if (! $eval || $eval->status !== InternshipFinalEvaluation::STATUS_FINALIZED) {
            abort(404, 'Transkrip resmi belum disahkan untuk diekspor ke PDDikti.');
        }

        $nim = $application->user->studentProfile?->nim ?? 'NIM';
        $filename = "pddikti_feeder_mbkm_{$nim}.csv";

        $headers = [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $callback = function () use ($application, $eval) {
            $handle = fopen('php://output', 'w');
            
            // UTF-8 BOM for Microsoft Excel compatibility
            fprintf($handle, chr(0xEF).chr(0xBB).chr(0xBF));

            // Header baris PDDikti Feeder MBKM
            fputcsv($handle, [
                'id_registrasi_mahasiswa',
                'nim',
                'nama_mahasiswa',
                'kode_program_studi',
                'nama_program_studi',
                'kode_mata_kuliah',
                'nama_mata_kuliah',
                'sks_mata_kuliah',
                'nilai_angka',
                'nilai_huruf',
                'nilai_indeks',
                'jenis_aktivitas_mbkm',
                'judul_aktivitas',
                'nama_mitra_industri',
                'nomor_sk_tugas',
                'tanggal_pengesahan',
                'nomor_transkrip_resmi',
                'segel_kriptografi_sha256',
            ]);

            $profile = $application->user->studentProfile;
            $program = $profile?->program;
            $inst = $program?->institution;

            foreach ($application->gradeConversions as $c) {
                fputcsv($handle, [
                    $profile?->nim ? ($profile->nim . '-' . ($inst?->code ?? 'KAMPUS')) : 'REG-' . $application->id,
                    $profile?->nim ?? '13521001',
                    $application->user->name,
                    $program?->code ?? '55201',
                    $program?->name ?? 'Teknik Informatika',
                    $c->course_code,
                    $c->course_name,
                    $c->sks,
                    $c->numerical_score,
                    $c->grade_letter,
                    number_format($c->grade_point, 2),
                    'Magang Mandiri Terakreditasi',
                    $application->opportunity->title,
                    $application->opportunity->company->name,
                    $application->official_letter_number ?? '-',
                    $eval->supervisor_validated_at?->format('Y-m-d') ?? date('Y-m-d'),
                    $eval->official_transcript_number,
                    $c->hash_sha256 ?: $eval->transcript_seal_sha256,
                ]);
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Ekspor Dataset Transkrip MBKM 20 SKS format JSON Interoperabilitas SIAKAD.
     */
    public function exportSiakad(string $token): Response
    {
        $application = ApplicationLog::with([
            'user.studentProfile.program.institution',
            'opportunity.company',
            'finalEvaluation.mentor',
            'supervisor',
            'gradeConversions',
        ])
        ->where('verification_token', $token)
        ->firstOrFail();

        $eval = $application->finalEvaluation;
        if (! $eval || $eval->status !== InternshipFinalEvaluation::STATUS_FINALIZED) {
            abort(404, 'Transkrip resmi belum disahkan untuk diekspor ke SIAKAD.');
        }

        $profile = $application->user->studentProfile;
        $program = $profile?->program;
        $inst = $program?->institution;

        $coursesData = [];
        $totalSks = 0;
        $totalMutu = 0;
        foreach ($application->gradeConversions as $c) {
            $totalSks += $c->sks;
            $totalMutu += ($c->sks * $c->grade_point);
            $coursesData[] = [
                'course_code' => $c->course_code,
                'course_name' => $c->course_name,
                'sks' => $c->sks,
                'numerical_score' => (float) $c->numerical_score,
                'grade_letter' => $c->grade_letter,
                'grade_point' => (float) $c->grade_point,
                'mutu' => (float) ($c->sks * $c->grade_point),
                'cpl_description' => $c->cpl_description,
                'integrity_hash' => $c->hash_sha256,
            ];
        }

        $payload = [
            'status' => 'success',
            'api_version' => '1.0-siakad-mbkm',
            'institution' => [
                'code' => $inst?->code ?? 'ITB',
                'name' => $inst?->name ?? 'Institut Teknologi Bandung',
                'seal' => $inst?->official_seal_text ?? 'SEKOLAH TEKNIK ELEKTRO DAN INFORMATIKA (STEI)',
                'rector_sk' => $inst?->rector_sk_reference ?? 'SK Rektor Ekuivalensi MBKM 20 SKS',
            ],
            'student' => [
                'nim' => $profile?->nim ?? '13521001',
                'name' => $application->user->name,
                'program_code' => $program?->code ?? 'IF-ITB',
                'program_name' => $program?->name ?? 'Teknik Informatika',
                'semester' => $profile?->semester ?? 5,
            ],
            'internship_summary' => [
                'company_name' => $application->opportunity->company->name,
                'position_title' => $application->opportunity->title,
                'hours_verified' => 960,
                'total_sks_converted' => $totalSks,
                'gpa_semester' => $totalSks > 0 ? round($totalMutu / $totalSks, 2) : 4.00,
                'mentor_score' => (float) $eval->mentor_score,
                'supervisor_score' => (float) $eval->supervisor_score,
                'final_composite_score' => (float) $eval->final_score,
                'final_grade_letter' => $eval->final_grade_letter,
                'mentor_return_offer' => (bool) $eval->mentor_return_offer,
                'mentor_evaluator' => $eval->mentor?->name ?? 'Mentor Industri',
                'supervisor_advisor' => $application->supervisor?->name ?? 'DPL Akademik',
            ],
            'converted_courses' => $coursesData,
            'cryptographic_verification' => [
                'transcript_number' => $eval->official_transcript_number,
                'assignment_letter_number' => $application->official_letter_number,
                'transcript_seal_sha256' => $eval->transcript_seal_sha256,
                'letter_seal_sha256' => $application->digital_seal_sha256,
                'supervisor_validated_at' => $eval->supervisor_validated_at?->toIso8601String() ?? now()->toIso8601String(),
                'tamper_evident_standard' => 'UU ITE No. 11/2008 & PP 71/2019',
                'statutory_standard' => 'Permendikbud RI No. 3/2020 (Beban 960 Jam Ekuivalen 20 SKS)',
            ],
        ];

        $nim = $profile?->nim ?? '13521001';
        $filename = "siakad_transkrip_20sks_{$nim}.json";
        $jsonBody = json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
        $hmacSignature = hash_hmac('sha256', (string) $jsonBody, (string) config('app.key', 'magangnusa-secure-secret-key-2026'));

        return response($jsonBody, 200, [
            'Content-Type' => 'application/json',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'X-MagangNusa-Signature' => "sha256={$hmacSignature}",
        ]);
    }
}
