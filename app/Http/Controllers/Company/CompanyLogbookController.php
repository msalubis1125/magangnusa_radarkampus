<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\ApplicationLog;
use App\Models\InternshipLogbook;
use App\Models\Membership;
use App\Models\User;
use App\Services\AcademicConversionService;
use App\Services\InternshipLogbookService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CompanyLogbookController extends Controller
{
    /**
     * Tampilkan timeline 24 minggu & logbook 960 jam pelamar untuk mentor industri.
     */
    public function show(int $applicationId, Request $request, InternshipLogbookService $logbookService): View
    {
        $company = $this->getActiveCompany($request->user());

        $application = ApplicationLog::with([
            'opportunity.company',
            'opportunity.programs.institution',
            'supervisor',
            'user.studentProfile.program.institution',
            'logbooks' => function ($q) {
                $q->orderBy('week_number', 'asc');
            }
        ])
        ->whereHas('opportunity', function ($q) use ($company) {
            $q->where('company_id', $company->id);
        })
        ->findOrFail($applicationId);

        $metrics = $logbookService->getSummaryMetrics($application);

        return view('mahasiswa.logbook.index', [
            'application' => $application,
            'metrics' => $metrics,
            'logbooks' => $application->logbooks,
            'isCompanyMentor' => true,
        ]);
    }

    /**
     * Ambil perusahaan aktif tempat user bertugas.
     */
    protected function getActiveCompany(User $user)
    {
        $membership = Membership::with('company')
            ->where('user_id', $user->id)
            ->where('role', User::ROLE_PERUSAHAAN)
            ->where('status', 'active')
            ->first();

        if (! $membership || ! $membership->company) {
            abort(403, 'Akses Ditolak: Anda tidak terdaftar sebagai pengelola perusahaan aktif.');
        }

        return $membership->company;
    }

    /**
     * Mentor industri menyetujui logbook mahasiswa dan memberikan evaluasi bintang.
     */
    public function approve(int $applicationId, int $logbookId, Request $request, InternshipLogbookService $logbookService): RedirectResponse
    {
        $company = $this->getActiveCompany($request->user());

        $application = ApplicationLog::whereHas('opportunity', function ($q) use ($company) {
            $q->where('company_id', $company->id);
        })->findOrFail($applicationId);

        $logbook = InternshipLogbook::where('application_log_id', $application->id)->findOrFail($logbookId);

        $rating = (int) $request->input('mentor_rating', 5);
        $feedback = $request->input('mentor_feedback', 'Deliverable mingguan telah diverifikasi dan disetujui sesuai target sprint engineering.');

        $logbookService->approveByMentor($logbook, $rating, $feedback, $request->user());

        return back()->with('success', "Logbook Minggu ke-{$logbook->week_number} resmi disetujui dengan evaluasi {$rating}/5 bintang. Segel kriptografi SHA-256 telah diterbitkan.");
    }

    /**
     * Mentor industri meminta mahasiswa melakukan revisi catatan aktivitas.
     */
    public function requestRevision(int $applicationId, int $logbookId, Request $request, InternshipLogbookService $logbookService): RedirectResponse
    {
        $company = $this->getActiveCompany($request->user());

        $application = ApplicationLog::whereHas('opportunity', function ($q) use ($company) {
            $q->where('company_id', $company->id);
        })->findOrFail($applicationId);

        $logbook = InternshipLogbook::where('application_log_id', $application->id)->findOrFail($logbookId);

        $request->validate([
            'revision_notes' => ['required', 'string', 'min:10'],
        ]);

        $logbookService->requestRevisionByMentor($logbook, $request->input('revision_notes'), $request->user());

        return back()->with('info', "Permintaan revisi logbook Minggu ke-{$logbook->week_number} telah dikirimkan ke mahasiswa.");
    }

    /**
     * Tampilkan formulir Evaluasi Kinerja Akhir 360 Derajat (Bobot 60% Mentor Industri).
     */
    public function showEvaluation(int $applicationId, Request $request, InternshipLogbookService $logbookService): View
    {
        $company = $this->getActiveCompany($request->user());

        $application = ApplicationLog::with([
            'opportunity.company',
            'opportunity.programs.institution',
            'supervisor',
            'user.studentProfile.program.institution',
            'finalEvaluation',
            'gradeConversions',
            'logbooks' => function ($q) {
                $q->orderBy('week_number', 'asc');
            }
        ])
        ->whereHas('opportunity', function ($q) use ($company) {
            $q->where('company_id', $company->id);
        })
        ->findOrFail($applicationId);

        $metrics = $logbookService->getSummaryMetrics($application);

        return view('perusahaan.applicants.evaluation', [
            'company' => $company,
            'application' => $application,
            'evaluation' => $application->finalEvaluation,
            'metrics' => $metrics,
        ]);
    }

    /**
     * Simpan evaluasi akhir kinerja 360 derajat oleh mentor industri.
     */
    public function submitEvaluation(int $applicationId, Request $request, AcademicConversionService $conversionService): RedirectResponse
    {
        $company = $this->getActiveCompany($request->user());

        $application = ApplicationLog::with(['user', 'opportunity'])
            ->whereHas('opportunity', function ($q) use ($company) {
                $q->where('company_id', $company->id);
            })
            ->findOrFail($applicationId);

        $validated = $request->validate([
            'mentor_technical_score' => ['required', 'numeric', 'min:0', 'max:100'],
            'mentor_problem_solving_score' => ['required', 'numeric', 'min:0', 'max:100'],
            'mentor_discipline_score' => ['required', 'numeric', 'min:0', 'max:100'],
            'mentor_communication_score' => ['required', 'numeric', 'min:0', 'max:100'],
            'mentor_notes' => ['required', 'string', 'min:20', 'max:2000'],
            'mentor_return_offer' => ['nullable', 'boolean'],
        ]);

        $evaluation = $conversionService->recordMentorEvaluation($application, $validated, $request->user());

        return redirect()->route('perusahaan.pelamar.evaluasi', $application->id)
            ->with('success', "Evaluasi akhir 360° berhasil disahkan dengan Nilai Komposit Mentor (NM): {$evaluation->mentor_score}. Berkas kini diteruskan ke Dosen Pembimbing untuk penerbitan Transkrip 20 SKS resmi.");
    }
}
