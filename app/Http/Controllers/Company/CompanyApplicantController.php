<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\ApplicationLog;
use App\Models\Membership;
use App\Models\User;
use App\Services\AuditService;
use App\Services\GeminiInternshipSchedulerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CompanyApplicantController extends Controller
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
     * Tampilkan daftar seluruh pelamar magang yang masuk ke perusahaan.
     */
    public function index(Request $request): View
    {
        $company = $this->getActiveCompany($request->user());

        $query = ApplicationLog::with(['user.studentProfile.program.institution', 'opportunity', 'supervisor'])
            ->whereHas('opportunity', function ($q) use ($company) {
                $q->where('company_id', $company->id);
            });

        // Filter status jika ada
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $applications = $query->latest('updated_at')->get();

        $stats = [
            'total' => $applications->count(),
            'diajukan' => $applications->whereIn('status', [
                ApplicationLog::STATUS_DIAJUKAN,
                ApplicationLog::STATUS_REVIEW,
                ApplicationLog::STATUS_PROSES,
                ApplicationLog::STATUS_DICATAT,
            ])->count(),
            'wawancara' => $applications->where('status', ApplicationLog::STATUS_WAWANCARA)->count(),
            'diterima' => $applications->whereIn('status', [
                ApplicationLog::STATUS_DITERIMA,
                ApplicationLog::STATUS_APPROVED_DOSEN,
                ApplicationLog::STATUS_SELESAI,
            ])->count(),
        ];

        return view('perusahaan.applicants.index', [
            'company' => $company,
            'applications' => $applications,
            'stats' => $stats,
        ]);
    }

    /**
     * Perusahaan memproses seleksi pelamar: Undang Wawancara, Terima, atau Tolak.
     */
    public function updateStatus(int $id, Request $request, GeminiInternshipSchedulerService $scheduler): RedirectResponse
    {
        $company = $this->getActiveCompany($request->user());

        $application = ApplicationLog::with(['user.studentProfile.program', 'opportunity'])
            ->whereHas('opportunity', function ($q) use ($company) {
                $q->where('company_id', $company->id);
            })
            ->findOrFail($id);

        $rawAction = $request->input('action') ?? $request->input('status');
        $request->merge(['action' => $rawAction]);

        $validated = $request->validate([
            'action' => 'required|in:review,wawancara,diterima,ditolak',
            'partner_notes' => 'nullable|string|max:1000',
            'interview_scheduled_at' => 'nullable|date',
        ]);

        $action = $validated['action'];
        $notes = $validated['partner_notes'] ?? null;

        // Pastikan verification token unik sudah tersedia
        if (empty($application->verification_token)) {
            $application->verification_token = (string) Str::uuid();
        }

        if ($action === 'wawancara') {
            $application->status = ApplicationLog::STATUS_WAWANCARA;
            $application->partner_notes = $notes ?? 'Diundang mengikuti seleksi wawancara teknis.';
            $application->interview_scheduled_at = $validated['interview_scheduled_at'] ?? now()->addDays(3);
            $message = "Undangan wawancara teknis berhasil dikirim ke mahasiswa {$application->user->name}!";
        } elseif ($action === 'diterima') {
            $application->status = ApplicationLog::STATUS_DITERIMA;
            $application->partner_notes = $notes ?? 'Selamat! Anda dinyatakan lolos seleksi magang di perusahaan kami.';

            // Auto-assign Dosen Pembimbing default jika belum ada
            if (empty($application->supervisor_id)) {
                $defaultSupervisor = User::where('role', User::ROLE_DOSEN)->first();
                $application->supervisor_id = $defaultSupervisor?->id;
            }

            // Jalankan Smart Scheduling AI untuk menyusun milestone magang terstruktur
            $studentProfile = $application->user->studentProfile;
            $aiSchedule = $scheduler->generateSchedule(
                $application->user->name,
                $studentProfile?->nim ?? '13521001',
                $studentProfile?->program?->name ?? 'Teknik Informatika STEI ITB',
                $company->name,
                $application->opportunity->title,
                24
            );

            $application->schedule_ai_summary = $aiSchedule['summary'] ?? null;
            $application->schedule_milestones = $aiSchedule['milestones'] ?? null;

            $message = "Mahasiswa resmi DITERIMA! Jadwal magang telah diaudit oleh AI dan diteruskan ke Dosen Pembimbing ITB untuk tanda tangan digital.";
        } elseif ($action === 'ditolak') {
            $application->status = ApplicationLog::STATUS_DITOLAK;
            $application->partner_notes = $notes ?? 'Mohon maaf, kualifikasi belum memenuhi kuota penerimaan saat ini.';
            $message = "Status pelamar diperbarui menjadi Ditolak.";
        } else {
            $application->status = ApplicationLog::STATUS_REVIEW;
            $application->partner_notes = $notes ?? 'Berkas lamaran sedang ditinjau oleh HR.';
            $message = "Status pelamar diperbarui menjadi Sedang Direview.";
        }

        $application->save();

        AuditService::log(
            'partner_decision',
            $application,
            "Mitra {$company->name} memperbarui status lamaran mahasiswa {$application->user->name} menjadi: {$application->status_label}",
            [
                'application_id' => $application->id,
                'status' => $application->status,
                'notes' => $application->partner_notes,
            ],
            $request->user()
        );

        return back()->with('success', $message);
    }
}
