<?php

namespace App\Http\Controllers\AdminProdi;

use App\Http\Controllers\Controller;
use App\Models\Opportunity;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminProdiVerificationController extends Controller
{
    /**
     * Ambil program studi aktif yang menjadi wewenang admin prodi.
     */
    protected function getActiveProgram(User $user)
    {
        $membership = $user->memberships()
            ->where('role', User::ROLE_ADMIN_PRODI)
            ->where('status', 'active')
            ->first();

        if (! $membership || ! $membership->program) {
            abort(403, 'Akses Ditolak: Anda tidak terdaftar sebagai pengelola program studi aktif.');
        }

        return $membership->program;
    }

    /**
     * Tampilkan antrean verifikasi peluang magang terkait prodi.
     */
    public function index(Request $request): View
    {
        $program = $this->getActiveProgram($request->user());
        $statusFilter = $request->query('status', 'all');

        $query = Opportunity::with(['company', 'employerRequirements'])
            ->whereHas('programs', function ($q) use ($program) {
                $q->where('programs.id', $program->id);
            });

        if ($statusFilter !== 'all') {
            $query->whereHas('programs', function ($q) use ($program, $statusFilter) {
                $q->where('programs.id', $program->id)
                  ->where('opportunity_programs.verification_status', $statusFilter);
            });
        }

        $opportunities = $query->latest()->paginate(10);

        // Hitung antrean yang masih menunggu verifikasi
        $pendingCount = Opportunity::whereHas('programs', function ($q) use ($program) {
            $q->where('programs.id', $program->id)
              ->where('opportunity_programs.verification_status', 'menunggu');
        })->count();

        return view('admin-prodi.verification.index', [
            'program' => $program,
            'opportunities' => $opportunities,
            'pendingCount' => $pendingCount,
            'currentFilter' => $statusFilter,
        ]);
    }

    /**
     * Detail peninjauan peluang oleh admin prodi.
     */
    public function show(int $id, Request $request): View
    {
        $program = $this->getActiveProgram($request->user());

        $opportunity = Opportunity::with(['company', 'employerRequirements', 'programs' => function ($q) use ($program) {
            $q->where('programs.id', $program->id);
        }])->findOrFail($id);

        // Pastikan lowongan ini memang menargetkan prodi ini (scoping server-side)
        $pivot = $opportunity->programs->first()?->pivot;
        if (! $pivot) {
            abort(403, 'Akses Ditolak: Peluang ini tidak berada dalam lingkup cakupan program studi Anda.');
        }

        return view('admin-prodi.verification.show', [
            'program' => $program,
            'opportunity' => $opportunity,
            'pivot' => $pivot,
        ]);
    }

    /**
     * Setujui peluang magang untuk program studi.
     */
    public function approve(Request $request, int $id): RedirectResponse
    {
        $program = $this->getActiveProgram($request->user());
        $opportunity = Opportunity::findOrFail($id);

        $validated = $request->validate([
            'notes' => ['nullable', 'string', 'max:1000'],
            'academic_credits' => ['nullable', 'integer', 'min:1', 'max:24'],
        ]);

        $opportunity->programs()->updateExistingPivot($program->id, [
            'verification_status' => 'disetujui',
            'verified_by_user_id' => $request->user()->id,
            'verification_notes' => $validated['notes'] ?? 'Disetujui untuk program magang Sistem Informasi.',
            'verified_at' => now(),
            'academic_credits' => $validated['academic_credits'] ?? 20,
        ]);

        AuditService::log(
            'verify_opportunity',
            $opportunity,
            "Admin Prodi {$program->name} menyetujui peluang: {$opportunity->title}",
            [
                'opportunity_id' => $opportunity->id,
                'program_id' => $program->id,
                'credits' => $validated['academic_credits'] ?? 20,
                'notes' => $validated['notes'] ?? null,
            ]
        );

        return redirect()->route('admin-prodi.verifikasi.index')->with('status', 'Peluang magang berhasil disetujui untuk mahasiswa program studi.');
    }

    /**
     * Tolak peluang magang untuk program studi dengan catatan wajib.
     */
    public function reject(Request $request, int $id): RedirectResponse
    {
        $program = $this->getActiveProgram($request->user());
        $opportunity = Opportunity::findOrFail($id);

        $validated = $request->validate([
            'notes' => ['required', 'string', 'max:1000'],
        ]);

        $opportunity->programs()->updateExistingPivot($program->id, [
            'verification_status' => 'ditolak',
            'verified_by_user_id' => $request->user()->id,
            'verification_notes' => $validated['notes'],
            'verified_at' => now(),
            'academic_credits' => null,
        ]);

        AuditService::log(
            'reject_opportunity',
            $opportunity,
            "Admin Prodi {$program->name} menolak peluang: {$opportunity->title}. Alasan: {$validated['notes']}",
            [
                'opportunity_id' => $opportunity->id,
                'program_id' => $program->id,
                'notes' => $validated['notes'],
            ]
        );

        return redirect()->route('admin-prodi.verifikasi.index')->with('error', 'Peluang magang telah ditandai ditolak untuk program studi.');
    }
}
