<?php

namespace App\Http\Controllers\AdminProdi;

use App\Http\Controllers\Controller;
use App\Models\AcademicRule;
use App\Models\AcademicRuleSet;
use App\Models\User;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminProdiRuleController extends Controller
{
    /**
     * Ambil program studi aktif yang dinaungi admin prodi.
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
     * Tampilkan daftar kumpulan aturan akademik (Rule Sets) prodi.
     */
    public function index(Request $request): View
    {
        $program = $this->getActiveProgram($request->user());
        $ruleSets = AcademicRuleSet::with(['rules', 'approvedBy'])
            ->where('program_id', $program->id)
            ->latest('effective_date')
            ->get();

        return view('admin-prodi.rules.index', [
            'program' => $program,
            'ruleSets' => $ruleSets,
        ]);
    }

    /**
     * Tampilkan formulir penetapan versi aturan baru.
     */
    public function create(Request $request): View
    {
        $program = $this->getActiveProgram($request->user());

        return view('admin-prodi.rules.create', [
            'program' => $program,
        ]);
    }

    /**
     * Simpan versi kumpulan aturan akademik baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $program = $this->getActiveProgram($request->user());

        $validated = $request->validate([
            'version' => ['required', 'string', 'max:50'],
            'effective_date' => ['required', 'date'],
            'notes' => ['nullable', 'string', 'max:500'],
            'sks_minimum' => ['required', 'integer', 'min:0', 'max:160'],
            'semester_minimum' => ['required', 'integer', 'min:1', 'max:14'],
            'gpa_minimum' => ['required', 'numeric', 'min:0.00', 'max:4.00'],
            'source_reference' => ['nullable', 'string', 'max:255'],
        ]);

        // Arsipkan versi aktif sebelumnya jika ada
        AcademicRuleSet::where('program_id', $program->id)
            ->where('status', AcademicRuleSet::STATUS_APPROVED)
            ->update(['status' => AcademicRuleSet::STATUS_EXPIRED]);

        // Buat Rule Set baru yang telah disahkan
        $ruleSet = AcademicRuleSet::create([
            'program_id' => $program->id,
            'version' => $validated['version'],
            'status' => AcademicRuleSet::STATUS_APPROVED,
            'effective_date' => $validated['effective_date'],
            'approved_by_user_id' => $request->user()->id,
            'notes' => $validated['notes'],
            'is_simulation' => true,
        ]);

        // 1. Syarat SKS Kumulatif
        $ruleSet->rules()->create([
            'rule_type' => AcademicRule::TYPE_SKS_MIN,
            'label' => 'SKS Kumulatif Lulus Minimal',
            'operator' => '>=',
            'expected_value' => (string) $validated['sks_minimum'],
            'is_mandatory' => true,
            'source_reference' => $validated['source_reference'] ?? 'Buku Panduan Akademik Prodi SI UIN Suska',
        ]);

        // 2. Syarat Semester Aktif
        $ruleSet->rules()->create([
            'rule_type' => AcademicRule::TYPE_SEMESTER_MIN,
            'label' => 'Semester Aktif Perkuliahan Minimal',
            'operator' => '>=',
            'expected_value' => (string) $validated['semester_minimum'],
            'is_mandatory' => true,
            'source_reference' => $validated['source_reference'] ?? 'Buku Panduan Akademik Prodi SI UIN Suska',
        ]);

        // 3. Syarat IPK Minimum
        $ruleSet->rules()->create([
            'rule_type' => AcademicRule::TYPE_GPA_MIN,
            'label' => 'Indeks Prestasi Kumulatif (IPK) Minimal',
            'operator' => '>=',
            'expected_value' => (string) $validated['gpa_minimum'],
            'is_mandatory' => true,
            'source_reference' => $validated['source_reference'] ?? 'Buku Panduan Akademik Prodi SI UIN Suska',
        ]);

        // 4. Syarat Status Kemahasiswaan
        $ruleSet->rules()->create([
            'rule_type' => AcademicRule::TYPE_ACADEMIC_STATUS,
            'label' => 'Status Kemahasiswaan Aktif',
            'operator' => '==',
            'expected_value' => 'aktif',
            'is_mandatory' => true,
            'source_reference' => $validated['source_reference'] ?? 'Sistem Informasi Akademik UIN Suska',
        ]);

        AuditService::log(
            'create_rule_set',
            $ruleSet,
            "Admin Prodi {$program->name} menetapkan & mengesahkan Aturan Akademik Baru Versi {$ruleSet->version} (SKS Min: {$validated['sks_minimum']}, Sem Min: {$validated['semester_minimum']})"
        );

        return redirect()->route('admin-prodi.aturan.index')->with('status', 'Aturan akademik versi baru berhasil disahkan dan aktif untuk evaluasi.');
    }
}
