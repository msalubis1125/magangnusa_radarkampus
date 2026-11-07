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
        $application = ApplicationLog::with(['user', 'opportunity.company'])
            ->where('verification_token', $token)
            ->firstOrFail();

        $validated = $request->validate([
            'supervisor_notes' => 'nullable|string|max:1000',
        ]);

        $officialNumber = 'No. ' . rand(110, 990) . '/IT1.C01/PP/' . date('Y');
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
}
