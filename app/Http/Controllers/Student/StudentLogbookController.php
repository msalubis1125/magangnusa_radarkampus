<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\ApplicationLog;
use App\Services\InternshipLogbookService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentLogbookController extends Controller
{
    /**
     * Tampilkan dasbor Smart Schedule 24 Minggu & Logbook 960 Jam Mahasiswa.
     */
    public function myLogbook(Request $request): RedirectResponse|View
    {
        $user = $request->user();
        $approvedApp = ApplicationLog::where('user_id', $user->id)
            ->whereIn('status', [ApplicationLog::STATUS_APPROVED_DOSEN, ApplicationLog::STATUS_SELESAI])
            ->latest('updated_at')
            ->first();

        if ($approvedApp) {
            return redirect()->route('mahasiswa.lamaran.logbook', $approvedApp->id);
        }

        $anyApp = ApplicationLog::where('user_id', $user->id)
            ->latest('updated_at')
            ->first();

        if ($anyApp) {
            return redirect()->route('mahasiswa.lamaran.index')
                ->with('status', 'Logbook 960 Jam akan aktif otomatis setelah lamaran magang Anda disahkan secara resmi oleh Dosen Pembimbing.');
        }

        return redirect()->route('peluang.index')
            ->with('status', 'Pilih lowongan magang industri terlebih dahulu untuk memulai program MBKM 20 SKS.');
    }

    /**
     * Tampilkan dasbor Smart Schedule 24 Minggu & Logbook 960 Jam Mahasiswa.
     */
    public function show(int $applicationId, Request $request, InternshipLogbookService $logbookService): View
    {
        $user = $request->user();

        $application = ApplicationLog::with([
            'opportunity.company',
            'opportunity.programs.institution',
            'supervisor',
            'user.studentProfile.program.institution',
            'logbooks' => function ($q) {
                $q->orderBy('week_number', 'asc');
            }
        ])
        ->where('user_id', $user->id)
        ->findOrFail($applicationId);

        $metrics = $logbookService->getSummaryMetrics($application);

        return view('mahasiswa.logbook.index', [
            'application' => $application,
            'metrics' => $metrics,
            'logbooks' => $application->logbooks,
        ]);
    }

    /**
     * Mahasiswa mencatat entri logbook mingguan baru.
     */
    public function store(int $applicationId, Request $request, InternshipLogbookService $logbookService): RedirectResponse
    {
        $user = $request->user();

        $application = ApplicationLog::where('user_id', $user->id)->findOrFail($applicationId);

        $validated = $request->validate([
            'week_number' => ['required', 'integer', 'min:1', 'max:24'],
            'activity_date' => ['required', 'date'],
            'hours_spent' => ['required', 'integer', 'min:1', 'max:40'],
            'activity_title' => ['required', 'string', 'max:255'],
            'activity_description' => ['required', 'string', 'min:20'],
            'artifact_url' => ['nullable', 'url', 'max:500'],
            'competency_tags_raw' => ['nullable', 'string'],
        ]);

        $tags = ! empty($validated['competency_tags_raw'])
            ? array_map('trim', explode(',', $validated['competency_tags_raw']))
            : ['Praktik Rekayasa', 'MBKM 20 SKS'];

        $logbookService->recordWeeklyLog($application, [
            'week_number' => $validated['week_number'],
            'activity_date' => $validated['activity_date'],
            'hours_spent' => $validated['hours_spent'],
            'activity_title' => $validated['activity_title'],
            'activity_description' => $validated['activity_description'],
            'artifact_url' => $validated['artifact_url'] ?? null,
            'competency_tags' => $tags,
        ], $user);

        return back()->with('success', "Logbook Minggu ke-{$validated['week_number']} ({$validated['hours_spent']} Jam) berhasil dicatat dan diteruskan ke Mentor Industri untuk verifikasi.");
    }

    /**
     * Tampilkan cetakan berkas audit statuter Super Tax Deduction PMK 128 / Rekap 960 Jam.
     */
    public function printDossier(int $applicationId, Request $request, InternshipLogbookService $logbookService): View
    {
        $user = $request->user();

        $application = ApplicationLog::with([
            'opportunity.company',
            'opportunity.programs.institution',
            'supervisor',
            'user.studentProfile.program.institution',
            'logbooks' => function ($q) {
                $q->orderBy('week_number', 'asc');
            }
        ])
        ->where('user_id', $user->id)
        ->findOrFail($applicationId);

        $metrics = $logbookService->getSummaryMetrics($application);

        return view('mahasiswa.logbook.dossier', [
            'application' => $application,
            'metrics' => $metrics,
            'logbooks' => $application->logbooks,
        ]);
    }

    /**
     * Mahasiswa melihat transkrip resmi 20 SKS MBKM.
     */
    public function showTranscript(int $applicationId, Request $request): RedirectResponse
    {
        $user = $request->user();

        $application = ApplicationLog::where('user_id', $user->id)
            ->findOrFail($applicationId);

        if (! $application->verification_token) {
            return back()->with('error', 'Token verifikasi transkrip belum terbit.');
        }

        return redirect()->route('transkrip.resmi', $application->verification_token);
    }
}
