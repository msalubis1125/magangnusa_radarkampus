<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\ApplicationLog;
use App\Models\InternshipLogbook;
use App\Models\Membership;
use App\Models\User;
use App\Services\InternshipLogbookService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CompanyLogbookController extends Controller
{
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
}
