<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\ApplicationLog;
use App\Models\Opportunity;
use App\Models\SavedOpportunity;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class StudentApplicationController extends Controller
{
    /**
     * Halaman Pelacakan Lamaran & Peluang Tersimpan Mahasiswa.
     */
    public function index(Request $request): View
    {
        $user = $request->user();

        // 1. Peluang yang disimpan
        $savedOpportunities = SavedOpportunity::with(['opportunity.company', 'opportunity.programs'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        // 2. Log pelacakan lamaran mandiri
        $applicationLogs = ApplicationLog::with(['opportunity.company', 'opportunity.programs'])
            ->where('user_id', $user->id)
            ->latest('updated_at')
            ->get();

        // Statistik ringkasan mencakup seluruh siklus status resmi MBKM
        $stats = [
            'total_saved' => $savedOpportunities->count(),
            'total_logged' => $applicationLogs->count(),
            'total_process' => $applicationLogs->whereIn('status', [
                ApplicationLog::STATUS_DICATAT,
                ApplicationLog::STATUS_PROSES,
                ApplicationLog::STATUS_DIAJUKAN,
                ApplicationLog::STATUS_REVIEW,
                ApplicationLog::STATUS_WAWANCARA,
            ])->count(),
            'total_completed' => $applicationLogs->whereIn('status', [
                ApplicationLog::STATUS_DITERIMA,
                ApplicationLog::STATUS_APPROVED_DOSEN,
                ApplicationLog::STATUS_SELESAI,
            ])->count(),
        ];

        return view('mahasiswa.applications.index', [
            'user' => $user,
            'savedOpportunities' => $savedOpportunities,
            'applicationLogs' => $applicationLogs,
            'stats' => $stats,
        ]);
    }

    /**
     * Mahasiswa mengajukan lamaran magang langsung ke instansi mitra melalui sistem MAGANGNUSA.
     */
    public function applyDirect(Opportunity $opportunity, Request $request): RedirectResponse
    {
        $user = $request->user();

        // Batasi maksimal 3 lamaran aktif secara bersamaan agar kuota mitra tidak tertahan
        $activeApplicationsCount = ApplicationLog::where('user_id', $user->id)
            ->whereIn('status', [
                ApplicationLog::STATUS_DIAJUKAN,
                ApplicationLog::STATUS_REVIEW,
                ApplicationLog::STATUS_WAWANCARA,
            ])
            ->count();

        if ($activeApplicationsCount >= 3) {
            return back()->with('error', 'Anda telah mencapai batas maksimal 3 lamaran aktif yang sedang berjalan. Tunggu keputusan mitra sebelum mengajukan kembali.');
        }

        $appNumber = 'ITB-APP-' . date('ym') . '-' . strtoupper(Str::random(4));
        $token = (string) Str::uuid();

        $log = ApplicationLog::updateOrCreate(
            [
                'user_id' => $user->id,
                'opportunity_id' => $opportunity->id,
            ],
            [
                'status' => ApplicationLog::STATUS_DIAJUKAN,
                'applied_at' => now(),
                'application_number' => $appNumber,
                'verification_token' => $token,
                'notes' => $request->input('notes', 'Mengajukan lamaran magang industri jalur MBKM STEI ITB.'),
                'external_application_url' => $opportunity->official_application_url,
            ]
        );

        AuditService::log(
            'student_direct_applied',
            $log,
            "Mahasiswa ITB {$user->name} resmi mengajukan lamaran ke [{$opportunity->title}] di {$opportunity->company->name}",
            [
                'opportunity_id' => $opportunity->id,
                'application_number' => $appNumber,
            ],
            $user
        );

        return back()->with('success', "Lamaran resmi Anda ({$appNumber}) berhasil diajukan ke {$opportunity->company->name}! Tim HR mitra akan meninjau berkas Anda.");
    }

    /**
     * Toggle simpan / bookmark lowongan magang.
     */
    public function toggleSave(Opportunity $opportunity, Request $request): RedirectResponse
    {
        $user = $request->user();

        $saved = SavedOpportunity::where('user_id', $user->id)
            ->where('opportunity_id', $opportunity->id)
            ->first();

        if ($saved) {
            $saved->delete();
            $message = 'Peluang berhasil dihapus dari daftar simpanan Anda.';
        } else {
            SavedOpportunity::create([
                'user_id' => $user->id,
                'opportunity_id' => $opportunity->id,
                'notes' => $request->input('notes'),
            ]);
            $message = 'Peluang berhasil disimpan ke daftar simpanan Anda.';
        }

        return back()->with('success', $message);
    }

    /**
     * Catat atau perbarui log tindak lanjut lamaran mandiri mahasiswa.
     */
    public function logApplication(Opportunity $opportunity, Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'status' => 'required|in:belum_melamar,dicatat_mahasiswa,proses,selesai',
            'applied_at' => 'nullable|date',
            'application_number' => 'nullable|string|max:100',
            'notes' => 'nullable|string|max:1000',
            'external_application_url' => 'nullable|url|max:500',
        ]);

        $log = ApplicationLog::updateOrCreate(
            [
                'user_id' => $user->id,
                'opportunity_id' => $opportunity->id,
            ],
            [
                'status' => $validated['status'],
                'applied_at' => $validated['applied_at'] ?? null,
                'application_number' => $validated['application_number'] ?? null,
                'notes' => $validated['notes'] ?? null,
                'external_application_url' => $validated['external_application_url'] ?? $opportunity->official_application_url,
            ]
        );

        AuditService::log(
            'application_logged',
            $log,
            "Mahasiswa {$user->name} memperbarui status tindak lanjut lowongan [{$opportunity->title}] menjadi: {$log->status_label}",
            [
                'opportunity_id' => $opportunity->id,
                'opportunity_title' => $opportunity->title,
                'status' => $log->status,
                'applied_at' => $log->applied_at?->format('Y-m-d'),
            ],
            $user
        );

        return back()->with('success', 'Status tindak lanjut pendaftaran berhasil dicatat!');
    }

    /**
     * Hapus catatan log pelacakan lamaran jika mahasiswa membatalkan pencatatan.
     */
    public function destroyLog(Opportunity $opportunity, Request $request): RedirectResponse
    {
        $user = $request->user();

        $log = ApplicationLog::where('user_id', $user->id)
            ->where('opportunity_id', $opportunity->id)
            ->first();

        if ($log) {
            $log->delete();
        }

        return back()->with('success', 'Catatan pelacakan lamaran berhasil dihapus.');
    }
}
