<?php

namespace Tests\Feature;

use App\Models\AcademicRule;
use App\Models\AcademicRuleSet;
use App\Models\AuditLog;
use App\Models\Institution;
use App\Models\Membership;
use App\Models\Program;
use App\Models\User;
use App\Services\GeminiRuleExtractorService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GeminiRuleExtractorTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminProdi;
    protected User $otherAdminProdi;
    protected User $mahasiswa;
    protected Institution $institution;
    protected Program $program;
    protected Program $otherProgram;

    protected function setUp(): void
    {
        parent::setUp();

        $this->institution = Institution::create([
            'name' => 'UIN Sultan Syarif Kasim Riau [DATA SIMULASI]',
            'code' => 'UIN-SUSKA',
            'type' => 'universitas',
            'city' => 'Pekanbaru',
            'province' => 'Riau',
            'is_simulation' => true,
        ]);

        $this->program = Program::create([
            'institution_id' => $this->institution->id,
            'name' => 'Sistem Informasi (S1) [DATA SIMULASI]',
            'code' => 'SI-S1',
            'degree_level' => 'S1',
            'is_simulation' => true,
        ]);

        $this->otherProgram = Program::create([
            'institution_id' => $this->institution->id,
            'name' => 'Teknik Informatika (S1) [DATA SIMULASI]',
            'code' => 'TIF-S1',
            'degree_level' => 'S1',
            'is_simulation' => true,
        ]);

        $this->adminProdi = User::create([
            'name' => 'Dr. H. Hendra, S.Kom., M.T.',
            'email' => 'prodi-si@example.com',
            'password' => bcrypt('password'),
            'role' => User::ROLE_ADMIN_PRODI,
            'is_active' => true,
        ]);

        Membership::create([
            'user_id' => $this->adminProdi->id,
            'institution_id' => $this->institution->id,
            'program_id' => $this->program->id,
            'role' => User::ROLE_ADMIN_PRODI,
            'status' => 'active',
        ]);

        $this->otherAdminProdi = User::create([
            'name' => 'Dr. Ahmad TIF, M.Kom.',
            'email' => 'prodi-tif@example.com',
            'password' => bcrypt('password'),
            'role' => User::ROLE_ADMIN_PRODI,
            'is_active' => true,
        ]);

        Membership::create([
            'user_id' => $this->otherAdminProdi->id,
            'institution_id' => $this->institution->id,
            'program_id' => $this->otherProgram->id,
            'role' => User::ROLE_ADMIN_PRODI,
            'status' => 'active',
        ]);

        $this->mahasiswa = User::create([
            'name' => 'Mahasiswa Test',
            'email' => 'mhs@example.com',
            'password' => bcrypt('password'),
            'role' => User::ROLE_MAHASISWA,
            'is_active' => true,
        ]);
    }

    public function test_service_heuristic_fallback_extracts_academic_rules_offline(): void
    {
        $service = new GeminiRuleExtractorService();
        $syllabusText = <<<TEXT
Pedoman Magang MBKM:
Mahasiswa berstatus aktif perkuliahan.
Telah menyelesaikan minimal 80 SKS kumulatif kelulusan.
Sekurang-kurangnya menempuh semester 5.
Indeks Prestasi Kumulatif (IPK) minimal 3.25 tanpa nilai E.
TEXT;

        $result = $service->extractRulesFromText($syllabusText);

        $this->assertTrue($result['success']);
        $this->assertEquals('deterministic_fallback', $result['source_type']);
        $this->assertNotEmpty($result['rules']);

        $types = collect($result['rules'])->pluck('rule_type')->all();
        $this->assertContains(AcademicRule::TYPE_SKS_MIN, $types);
        $this->assertContains(AcademicRule::TYPE_SEMESTER_MIN, $types);
        $this->assertContains(AcademicRule::TYPE_GPA_MIN, $types);
        $this->assertContains(AcademicRule::TYPE_ACADEMIC_STATUS, $types);

        $sksRule = collect($result['rules'])->firstWhere('rule_type', AcademicRule::TYPE_SKS_MIN);
        $this->assertEquals('80', $sksRule['expected_value']);

        $semRule = collect($result['rules'])->firstWhere('rule_type', AcademicRule::TYPE_SEMESTER_MIN);
        $this->assertEquals('5', $semRule['expected_value']);

        $gpaRule = collect($result['rules'])->firstWhere('rule_type', AcademicRule::TYPE_GPA_MIN);
        $this->assertEquals('3.25', $gpaRule['expected_value']);
    }

    public function test_guest_and_mahasiswa_cannot_access_ai_extract_page(): void
    {
        $response = $this->get(route('admin-prodi.aturan.create-ai'));
        $response->assertRedirect(route('login'));

        $response2 = $this->actingAs($this->mahasiswa)->get(route('admin-prodi.aturan.create-ai'));
        $response2->assertForbidden();
    }

    public function test_admin_prodi_can_view_ai_extract_page(): void
    {
        $response = $this->actingAs($this->adminProdi)->get(route('admin-prodi.aturan.create-ai'));
        $response->assertStatus(200);
        $response->assertSee('Gemini AI Adapter');
        $response->assertSee('Ekstrak Kandidat Aturan');
    }

    public function test_ai_extraction_creates_draft_only_and_never_auto_publishes(): void
    {
        $syllabusText = "Pedoman Magang: Mahasiswa semester 6, SKS lulus minimal 90 SKS, IPK 3.00, status aktif.";

        $response = $this->actingAs($this->adminProdi)->post(route('admin-prodi.aturan.extract-ai'), [
            'source_text' => $syllabusText,
            'version_name' => 'Draf MBKM UIN 2026 Test',
        ]);

        $draft = AcademicRuleSet::where('version', 'Draf MBKM UIN 2026 Test')->first();
        $this->assertNotNull($draft);
        $this->assertEquals(AcademicRuleSet::STATUS_DRAFT, $draft->status);
        $this->assertNull($draft->approved_by_user_id, 'Draft AI must NOT have an approved_by_user_id!');
        $this->assertGreaterThanOrEqual(3, $draft->rules()->count());

        // Redirects to review page
        $response->assertRedirect(route('admin-prodi.aturan.review-draft', $draft->id));

        // Verifikasi audit log mencatat ekstraksi draf
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'ai_rule_draft_extracted',
            'auditable_id' => $draft->id,
        ]);
    }

    public function test_admin_prodi_can_review_and_approve_draft_rule_set(): void
    {
        // 1. Buat rule set aktif lama
        $oldSet = AcademicRuleSet::create([
            'program_id' => $this->program->id,
            'version' => 'Kurikulum Lama 2024',
            'status' => AcademicRuleSet::STATUS_APPROVED,
            'effective_date' => now()->subYear(),
            'approved_by_user_id' => $this->adminProdi->id,
            'is_simulation' => true,
        ]);

        // 2. Buat draf baru
        $draft = AcademicRuleSet::create([
            'program_id' => $this->program->id,
            'version' => 'Draf AI v2026',
            'status' => AcademicRuleSet::STATUS_DRAFT,
            'effective_date' => now(),
            'approved_by_user_id' => null,
            'notes' => 'Dokumen sumber teks',
            'is_simulation' => true,
        ]);

        $rule1 = $draft->rules()->create([
            'rule_type' => AcademicRule::TYPE_SKS_MIN,
            'label' => 'SKS Kumulatif Lulus Minimal',
            'operator' => '>=',
            'expected_value' => '85',
            'is_mandatory' => true,
            'source_reference' => 'Pasal 4 ayat 2',
        ]);

        // 3. Review page load
        $reviewResponse = $this->actingAs($this->adminProdi)->get(route('admin-prodi.aturan.review-draft', $draft->id));
        $reviewResponse->assertStatus(200);
        $reviewResponse->assertSee('Koreksi Draf Regulasi Akademik');
        $reviewResponse->assertSee('Dokumen Sumber');

        // 4. Admin menyetujui dan mengesahkan
        $approveResponse = $this->actingAs($this->adminProdi)->post(route('admin-prodi.aturan.approve-draft', $draft->id), [
            'version' => 'Kurikulum MBKM 2026 Resmi',
            'effective_date' => now()->format('Y-m-d'),
            'notes' => 'Disahkan melalui rapat dewan prodi.',
            'rules' => [
                $rule1->id => [
                    'operator' => '>=',
                    'expected_value' => '85',
                    'source_reference' => 'SK Dekan FST No. 12/2026',
                ],
            ],
        ]);

        $approveResponse->assertRedirect(route('admin-prodi.aturan.index'));

        // Rule set lama sekarang berstatus kedaluwarsa
        $this->assertEquals(AcademicRuleSet::STATUS_EXPIRED, $oldSet->fresh()->status);

        // Draf sekarang resmi disahkan dan aktif
        $draftFresh = $draft->fresh();
        $this->assertEquals(AcademicRuleSet::STATUS_APPROVED, $draftFresh->status);
        $this->assertEquals($this->adminProdi->id, $draftFresh->approved_by_user_id);
        $this->assertEquals('Kurikulum MBKM 2026 Resmi', $draftFresh->version);

        // Audit log pengesahan tercatat
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'approve_rule_set',
            'auditable_id' => $draft->id,
        ]);
    }

    public function test_cross_program_draft_review_is_forbidden(): void
    {
        // Draf milik Program SI
        $draft = AcademicRuleSet::create([
            'program_id' => $this->program->id,
            'version' => 'Draf SI',
            'status' => AcademicRuleSet::STATUS_DRAFT,
            'effective_date' => now(),
            'approved_by_user_id' => null,
            'is_simulation' => true,
        ]);

        // Admin TIF mencoba review draf SI -> harus 404 (scoped query)
        $response = $this->actingAs($this->otherAdminProdi)->get(route('admin-prodi.aturan.review-draft', $draft->id));
        $response->assertNotFound();
    }
}
