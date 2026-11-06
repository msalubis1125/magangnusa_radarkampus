<?php

namespace App\Http\Controllers\Company;

use App\Http\Controllers\Controller;
use App\Models\Opportunity;
use App\Models\Program;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CompanyOpportunityController extends Controller
{
    /**
     * Ambil perusahaan aktif yang dinaungi oleh user perusahaan.
     */
    protected function getActiveCompany(User $user)
    {
        $membership = $user->memberships()
            ->where('role', User::ROLE_PERUSAHAAN)
            ->where('status', 'active')
            ->first();

        if (! $membership || ! $membership->company) {
            abort(403, 'Akses Ditolak: Anda tidak terdaftar sebagai perwakilan perusahaan aktif.');
        }

        return $membership->company;
    }

    /**
     * Tampilkan seluruh daftar lowongan milik perusahaan.
     */
    public function index(Request $request): View
    {
        $company = $this->getActiveCompany($request->user());

        $query = Opportunity::with(['programs.institution'])
            ->withCount('applicationLogs')
            ->where('company_id', $company->id);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('q')) {
            $q = $request->q;
            $query->where(function ($sub) use ($q) {
                $sub->where('title', 'like', "%{$q}%")
                    ->orWhere('location', 'like', "%{$q}%");
            });
        }

        $opportunities = $query->latest()->paginate(10)->withQueryString();

        $stats = [
            'total' => Opportunity::where('company_id', $company->id)->count(),
            'active' => Opportunity::where('company_id', $company->id)->where('status', 'aktif')->count(),
            'closed' => Opportunity::where('company_id', $company->id)->where('status', 'tutup')->count(),
            'all_majors' => Opportunity::where('company_id', $company->id)->where('is_all_majors', true)->count(),
        ];

        return view('perusahaan.opportunities.index', [
            'company' => $company,
            'opportunities' => $opportunities,
            'stats' => $stats,
        ]);
    }

    /**
     * Tampilkan formulir pembuatan lowongan baru.
     */
    public function create(Request $request): View
    {
        $company = $this->getActiveCompany($request->user());
        $programs = Program::with('institution')->where('is_active', true)->get();

        return view('perusahaan.opportunities.create', [
            'company' => $company,
            'programs' => $programs,
        ]);
    }

    /**
     * Simpan peluang magang baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $company = $this->getActiveCompany($request->user());

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'work_mode' => ['required', 'in:wfo,wfh,hybrid'],
            'location' => ['required', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'quota' => ['required', 'integer', 'min:1', 'max:100'],
            'is_all_majors' => ['nullable', 'boolean'],
            'application_deadline' => ['required', 'date', 'after_or_equal:today'],
            'official_application_url' => ['required', 'url', 'max:500'],
            'contact_email' => ['nullable', 'email'],
            'source_note' => ['nullable', 'string', 'max:500'],
            'program_ids' => ['required_without:is_all_majors', 'nullable', 'array'],
            'program_ids.*' => ['exists:programs,id'],
            'requirements' => ['nullable', 'array'],
            'requirements.*.title' => ['required_with:requirements', 'string', 'max:255'],
            'requirements.*.description' => ['nullable', 'string'],
            'requirements.*.is_mandatory' => ['nullable', 'boolean'],
        ]);

        $baseSlug = Str::slug($validated['title']);
        $slug = $baseSlug . '-' . Str::random(5);
        $isAllMajors = $request->boolean('is_all_majors');

        $opportunity = Opportunity::create([
            'company_id' => $company->id,
            'title' => $validated['title'],
            'slug' => $slug,
            'description' => $validated['description'],
            'work_mode' => $validated['work_mode'],
            'location' => $validated['location'],
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'quota' => $validated['quota'],
            'is_all_majors' => $isAllMajors,
            'application_deadline' => $validated['application_deadline'],
            'official_application_url' => $validated['official_application_url'],
            'contact_email' => $validated['contact_email'] ?? $company->contact_email,
            'source_note' => $validated['source_note'],
            'status' => Opportunity::STATUS_ACTIVE,
            'is_simulation' => true,
        ]);

        // Hubungkan ke program studi target jika dipilih
        $syncData = [];
        if (! empty($validated['program_ids'])) {
            foreach ($validated['program_ids'] as $pid) {
                $syncData[$pid] = [
                    'verification_status' => 'menunggu',
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }
        }
        $opportunity->programs()->sync($syncData);

        // Simpan persyaratan kualifikasi perusahaan
        if (! empty($validated['requirements'])) {
            foreach ($validated['requirements'] as $req) {
                if (! empty($req['title'])) {
                    $opportunity->employerRequirements()->create([
                        'title' => $req['title'],
                        'description' => $req['description'] ?? null,
                        'is_mandatory' => isset($req['is_mandatory']) && $req['is_mandatory'] == '1',
                    ]);
                }
            }
        }

        AuditService::log(
            'create_opportunity',
            $opportunity,
            "Perusahaan {$company->name} mendaftarkan lowongan baru: {$opportunity->title}",
            ['opportunity_id' => $opportunity->id, 'company_id' => $company->id]
        );

        return redirect()->route('perusahaan.dashboard')->with('status', 'Peluang magang berhasil diterbitkan dan masuk ke antrean verifikasi prodi.');
    }

    /**
     * Tampilkan formulir edit peluang.
     */
    public function edit(int $id, Request $request): View
    {
        $company = $this->getActiveCompany($request->user());
        $opportunity = Opportunity::with(['employerRequirements', 'programs'])->findOrFail($id);

        if ($opportunity->company_id !== $company->id) {
            abort(403, 'Akses Ditolak: Anda hanya diperbolehkan mengelola peluang milik perusahaan Anda sendiri.');
        }

        $programs = Program::with('institution')->where('is_active', true)->get();

        return view('perusahaan.opportunities.edit', [
            'company' => $company,
            'opportunity' => $opportunity,
            'programs' => $programs,
        ]);
    }

    /**
     * Perbarui lowongan magang.
     */
    public function update(Request $request, int $id): RedirectResponse
    {
        $company = $this->getActiveCompany($request->user());
        $opportunity = Opportunity::findOrFail($id);

        if ($opportunity->company_id !== $company->id) {
            abort(403, 'Akses Ditolak: Anda hanya diperbolehkan mengelola peluang milik perusahaan Anda sendiri.');
        }

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'work_mode' => ['required', 'in:wfo,wfh,hybrid'],
            'location' => ['required', 'string', 'max:255'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'quota' => ['required', 'integer', 'min:1', 'max:100'],
            'is_all_majors' => ['nullable', 'boolean'],
            'application_deadline' => ['required', 'date'],
            'official_application_url' => ['required', 'url', 'max:500'],
            'contact_email' => ['nullable', 'email'],
            'source_note' => ['nullable', 'string', 'max:500'],
            'status' => ['required', 'in:aktif,ditutup'],
            'program_ids' => ['required_without:is_all_majors', 'nullable', 'array'],
            'program_ids.*' => ['exists:programs,id'],
        ]);

        $isAllMajors = $request->boolean('is_all_majors');

        $opportunity->update([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'work_mode' => $validated['work_mode'],
            'location' => $validated['location'],
            'latitude' => $validated['latitude'] ?? null,
            'longitude' => $validated['longitude'] ?? null,
            'quota' => $validated['quota'],
            'is_all_majors' => $isAllMajors,
            'application_deadline' => $validated['application_deadline'],
            'official_application_url' => $validated['official_application_url'],
            'contact_email' => $validated['contact_email'] ?? $company->contact_email,
            'source_note' => $validated['source_note'],
            'status' => $validated['status'],
        ]);

        // Sesuai aturan spesifikasi: mengedit peluang mencabut status verifikasi lama ke 'menunggu'
        $syncData = [];
        if (! empty($validated['program_ids'])) {
            foreach ($validated['program_ids'] as $pid) {
                $syncData[$pid] = [
                    'verification_status' => 'menunggu',
                    'verified_by_user_id' => null,
                    'verified_at' => null,
                    'verification_notes' => 'Diperbarui oleh perusahaan mitra, memerlukan peninjauan ulang prodi.',
                ];
            }
        }
        $opportunity->programs()->sync($syncData);

        AuditService::log(
            'update_opportunity',
            $opportunity,
            "Perusahaan {$company->name} memperbarui data lowongan: {$opportunity->title}",
            ['opportunity_id' => $opportunity->id]
        );

        return redirect()->route('perusahaan.dashboard')->with('status', 'Peluang magang berhasil diperbarui. Status verifikasi prodi dialihkan ke antrean peninjauan ulang.');
    }

    /**
     * Buka / tutup status lowongan magang dengan cepat.
     */
    public function toggleStatus(Request $request, int $id): RedirectResponse
    {
        $company = $this->getActiveCompany($request->user());
        $opportunity = Opportunity::where('company_id', $company->id)->findOrFail($id);

        $newStatus = $opportunity->status === 'aktif' ? 'tutup' : 'aktif';
        $opportunity->update(['status' => $newStatus]);

        AuditService::log(
            'toggle_opportunity_status',
            $opportunity,
            "Perusahaan {$company->name} mengubah status lowongan {$opportunity->title} menjadi: {$newStatus}",
            ['opportunity_id' => $opportunity->id, 'new_status' => $newStatus]
        );

        $label = $newStatus === 'aktif' ? 'diaktifkan kembali' : 'berhasil ditutup';
        return back()->with('status', "Status lowongan \"{$opportunity->title}\" {$label}.");
    }

    /**
     * Perpanjang batas waktu pendaftaran (deadline) lowongan magang.
     */
    public function extendDeadline(Request $request, int $id): RedirectResponse
    {
        $company = $this->getActiveCompany($request->user());
        $opportunity = Opportunity::where('company_id', $company->id)->findOrFail($id);

        $validated = $request->validate([
            'extension_days' => ['nullable', 'integer', 'min:1', 'max:90'],
            'new_deadline' => ['nullable', 'date', 'after:today'],
        ]);

        if (! empty($validated['new_deadline'])) {
            $newDeadline = \Illuminate\Support\Carbon::parse($validated['new_deadline']);
        } else {
            $days = $validated['extension_days'] ?? 14;
            $baseDate = ($opportunity->application_deadline && $opportunity->application_deadline->isFuture()) 
                ? $opportunity->application_deadline 
                : now();
            $newDeadline = $baseDate->copy()->addDays($days);
        }

        $opportunity->update([
            'application_deadline' => $newDeadline,
            'status' => Opportunity::STATUS_ACTIVE,
        ]);

        AuditService::log(
            'extend_opportunity_deadline',
            $opportunity,
            "Perusahaan {$company->name} memperpanjang batas pendaftaran lowongan {$opportunity->title} hingga: {$newDeadline->format('d/m/Y')}",
            ['opportunity_id' => $opportunity->id, 'new_deadline' => $newDeadline->toDateString()]
        );

        return back()->with('status', "Batas pendaftaran lowongan \"{$opportunity->title}\" berhasil diperpanjang hingga {$newDeadline->format('d M Y')} dan kembali aktif.");
    }

    /**
     * Hapus lowongan magang.
     */
    public function destroy(Request $request, int $id): RedirectResponse
    {
        $company = $this->getActiveCompany($request->user());
        $opportunity = Opportunity::where('company_id', $company->id)->findOrFail($id);
        $title = $opportunity->title;

        $opportunity->delete();

        AuditService::log(
            'delete_opportunity',
            $company,
            "Perusahaan {$company->name} menghapus lowongan magang: {$title}",
            ['deleted_title' => $title]
        );

        return redirect()->route('perusahaan.peluang.index')
            ->with('status', "Lowongan \"{$title}\" berhasil dihapus.");
    }
}
