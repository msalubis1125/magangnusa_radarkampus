<?php

namespace App\Http\Controllers\AdminProdi;

use App\Http\Controllers\Controller;
use App\Models\AcademicRule;
use App\Models\AcademicRuleSet;
use App\Models\User;
use App\Services\AuditService;
use App\Services\GeminiRuleExtractorService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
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
        
        $activeRuleSet = AcademicRuleSet::with(['rules', 'approvedBy'])
            ->where('program_id', $program->id)
            ->where('status', AcademicRuleSet::STATUS_APPROVED)
            ->latest('effective_date')
            ->first();

        $draftRuleSets = AcademicRuleSet::with(['rules', 'approvedBy'])
            ->where('program_id', $program->id)
            ->where('status', AcademicRuleSet::STATUS_DRAFT)
            ->latest('updated_at')
            ->get();

        $historyRuleSets = AcademicRuleSet::with(['rules', 'approvedBy'])
            ->where('program_id', $program->id)
            ->where('status', AcademicRuleSet::STATUS_EXPIRED)
            ->latest('effective_date')
            ->get();

        return view('admin-prodi.rules.index', [
            'program' => $program,
            'activeRuleSet' => $activeRuleSet,
            'draftRuleSets' => $draftRuleSets,
            'historyRuleSets' => $historyRuleSets,
        ]);
    }

    /**
     * Tampilkan formulir penetapan versi aturan baru (Manual).
     */
    public function create(Request $request): View
    {
        $program = $this->getActiveProgram($request->user());

        return view('admin-prodi.rules.create', [
            'program' => $program,
        ]);
    }

    /**
     * Simpan versi kumpulan aturan akademik baru secara manual.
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

    /**
     * Tampilkan formulir ekstraksi aturan menggunakan Gemini AI Adapter (Irisan 5).
     */
    public function createWithAi(Request $request): View
    {
        $program = $this->getActiveProgram($request->user());

        return view('admin-prodi.rules.ai-extract', [
            'program' => $program,
        ]);
    }

    /**
     * Proses ekstraksi aturan dari dokumen menjadi DRAF (Wajib review admin manusia).
     */
    public function extractAi(Request $request, GeminiRuleExtractorService $extractor): RedirectResponse
    {
        $program = $this->getActiveProgram($request->user());

        $request->validate([
            'source_text' => 'nullable|string|max:50000',
            'document_file' => 'nullable|file|max:2048|mimes:txt,md',
            'version_name' => 'nullable|string|max:50',
        ]);

        $text = $request->input('source_text');

        if ($request->hasFile('document_file')) {
            $fileContent = file_get_contents($request->file('document_file')->getRealPath());
            $text = trim($fileContent . "\n\n" . ($text ?? ''));
        }

        if (empty(trim($text))) {
            return back()->with('error', 'Silakan tempel teks dokumen pedoman atau unggah berkas teks panduan akademik.');
        }

        $result = $extractor->extractRulesFromText($text);

        if (! $result['success'] || empty($result['rules'])) {
            return back()->with('error', $result['error'] ?? 'Gagal mengekstrak kandidat aturan dari dokumen.');
        }

        // Simpan sebagai Rule Set berstatus DRAF (TIDAK BOLEH auto-publish!)
        $version = $request->input('version_name') ?: $result['version_suggestion'];

        $draftRuleSet = AcademicRuleSet::create([
            'program_id' => $program->id,
            'version' => $version,
            'status' => AcademicRuleSet::STATUS_DRAFT,
            'effective_date' => now()->toDateString(),
            'approved_by_user_id' => null, // Explicitly null: Menunggu persetujuan manusia
            'notes' => "Draf kandidat diekstrak melalui Gemini Adapter ({$result['source_type']}).\nRingkasan: {$result['summary']}\n\nSumber Dokumen:\n" . Str::limit($text, 3000),
            'is_simulation' => true,
        ]);

        foreach ($result['rules'] as $ruleData) {
            $draftRuleSet->rules()->create([
                'rule_type' => $ruleData['rule_type'],
                'label' => $ruleData['label'],
                'operator' => $ruleData['operator'] ?? '>=',
                'expected_value' => (string) $ruleData['expected_value'],
                'is_mandatory' => $ruleData['is_mandatory'] ?? true,
                'source_reference' => $ruleData['source_reference'] ?? 'Diekstrak dari teks pedoman',
            ]);
        }

        AuditService::log(
            'ai_rule_draft_extracted',
            $draftRuleSet,
            "Admin Prodi {$program->name} mengekstrak kandidat aturan akademik dari dokumen via Gemini Adapter [{$result['source_type']}]. Status: DRAF, menunggu persetujuan admin.",
            [
                'rule_count' => count($result['rules']),
                'source_type' => $result['source_type'],
            ]
        );

        return redirect()->route('admin-prodi.aturan.review-draft', $draftRuleSet->id)
            ->with('status', 'Kandidat aturan berhasil diekstrak menjadi Draf. Silakan tinjau bukti sumber, sesuaikan nilai jika diperlukan, lalu sahkan.');
    }

    /**
     * Tampilan perbandingan Draft-versus-Source (Human-in-the-Loop Review).
     */
    public function reviewDraft(int $id, Request $request): View
    {
        $program = $this->getActiveProgram($request->user());

        $draft = AcademicRuleSet::with('rules')
            ->where('program_id', $program->id)
            ->where('status', AcademicRuleSet::STATUS_DRAFT)
            ->findOrFail($id);

        return view('admin-prodi.rules.review-draft', [
            'program' => $program,
            'draft' => $draft,
        ]);
    }

    /**
     * Sahkan Rule Set Draf menjadi Rule Set Aktif (Human Approval Gate).
     */
    public function approveDraft(int $id, Request $request): RedirectResponse
    {
        $program = $this->getActiveProgram($request->user());

        $draft = AcademicRuleSet::with('rules')
            ->where('program_id', $program->id)
            ->where('status', AcademicRuleSet::STATUS_DRAFT)
            ->findOrFail($id);

        $validated = $request->validate([
            'version' => 'required|string|max:50',
            'effective_date' => 'required|date',
            'notes' => 'nullable|string|max:1000',
            'rules' => 'required|array',
            'rules.*.expected_value' => 'required|string|max:50',
            'rules.*.operator' => 'required|string|in:>=,<=,==,!=',
            'rules.*.source_reference' => 'nullable|string|max:255',
        ]);

        // 1. Arsipkan versi aktif sebelumnya
        AcademicRuleSet::where('program_id', $program->id)
            ->where('status', AcademicRuleSet::STATUS_APPROVED)
            ->update(['status' => AcademicRuleSet::STATUS_EXPIRED]);

        // 2. Perbarui data masing-masing aturan yang dikoreksi admin
        foreach ($validated['rules'] as $ruleId => $ruleInputs) {
            $rule = $draft->rules()->find($ruleId);
            if ($rule) {
                $rule->update([
                    'operator' => $ruleInputs['operator'],
                    'expected_value' => $ruleInputs['expected_value'],
                    'source_reference' => $ruleInputs['source_reference'] ?? $rule->source_reference,
                ]);
            }
        }

        // 3. Sahkan Rule Set
        $draft->update([
            'version' => $validated['version'],
            'status' => AcademicRuleSet::STATUS_APPROVED,
            'effective_date' => $validated['effective_date'],
            'approved_by_user_id' => $request->user()->id,
            'notes' => $validated['notes'] ?? $draft->notes,
        ]);

        AuditService::log(
            'approve_rule_set',
            $draft,
            "Admin Prodi {$program->name} resmi mengesahkan Draf Aturan Akademik Versi {$draft->version} menjadi aturan aktif evaluasi.",
            [
                'approved_by' => $request->user()->name,
                'version' => $draft->version,
                'effective_date' => $draft->effective_date->format('Y-m-d'),
            ]
        );

        return redirect()->route('admin-prodi.aturan.index')
            ->with('status', "Draf aturan akademik versi {$draft->version} berhasil disahkan dan resmi menjadi aturan aktif!");
    }

    /**
     * Batalkan / Hapus Draf Rule Set yang tidak disetujui.
     */
    public function rejectDraft(int $id, Request $request): RedirectResponse
    {
        $program = $this->getActiveProgram($request->user());

        $draft = AcademicRuleSet::where('program_id', $program->id)
            ->where('status', AcademicRuleSet::STATUS_DRAFT)
            ->findOrFail($id);

        $version = $draft->version;
        $draft->delete();

        AuditService::log(
            'reject_rule_draft',
            $program,
            "Admin Prodi {$program->name} membatalkan / menghapus Draf Aturan Akademik Versi {$version}."
        );

        return redirect()->route('admin-prodi.aturan.index')
            ->with('status', "Draf aturan versi {$version} berhasil dibatalkan dan dihapus.");
    }
}
