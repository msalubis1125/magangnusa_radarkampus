<?php

namespace Tests\Feature;

use App\Models\AcademicRuleSet;
use App\Models\EligibilityEvaluation;
use App\Models\Opportunity;
use App\Models\Program;
use App\Models\StudentProfile;
use App\Models\User;
use App\Services\EligibilityLensEngine;
use Database\Seeders\MagangNusaDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EligibilityLensTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(MagangNusaDemoSeeder::class);
    }

    /**
     * Mahasiswa dapat melihat profil akademik terkunci dan memperbarui portofolio serta kontak mandiri.
     */
    public function test_student_can_view_and_update_own_profile(): void
    {
        $mahasiswa = User::where('email', 'mahasiswa@demo.magangnusa.id')->firstOrFail();

        $this->actingAs($mahasiswa)
            ->get('/mahasiswa/profil')
            ->assertStatus(200)
            ->assertSee('Identitas Akademik Resmi (Terkunci)')
            ->assertSee('Terverifikasi SIAKAD (Read-Only)')
            ->assertSee('12250110001');

        $response = $this->actingAs($mahasiswa)->put('/mahasiswa/profil', [
            'phone' => '081299998888',
            'domicile_city' => 'Bandung',
            'cv_url' => 'https://drive.google.com/cv-fulan.pdf',
            'linkedin_url' => 'https://linkedin.com/in/fulan-mahasiswa',
            'portfolio_url' => 'https://github.com/fulan',
            'career_interest' => 'Backend Engineer (Laravel & Cloud)',
            'notes' => 'Fokus pada Rekayasa Perangkat Lunak',
        ]);

        $response->assertRedirect('/mahasiswa/profil');
        $this->assertDatabaseHas('student_profiles', [
            'user_id' => $mahasiswa->id,
            'domicile_city' => 'Bandung',
            'cv_url' => 'https://drive.google.com/cv-fulan.pdf',
            'notes' => 'Fokus pada Rekayasa Perangkat Lunak',
        ]);

        $this->assertDatabaseHas('users', [
            'id' => $mahasiswa->id,
            'phone' => '081299998888',
        ]);
    }

    /**
     * Mahasiswa TIDAK DAPAT memanipulasi data akademik (IPK, SKS, Semester, NIM) melalui form profil.
     */
    public function test_student_cannot_tamper_with_academic_records_via_profile_update(): void
    {
        $mahasiswa = User::where('email', 'mahasiswa@demo.magangnusa.id')->firstOrFail();
        $originalProfile = StudentProfile::where('user_id', $mahasiswa->id)->firstOrFail();

        $originalGpa = $originalProfile->gpa;
        $originalSks = $originalProfile->sks_completed;
        $originalSemester = $originalProfile->semester;
        $originalNim = $originalProfile->nim;

        // Upaya manipulasi mengirimkan payload akademik palsu
        $response = $this->actingAs($mahasiswa)->put('/mahasiswa/profil', [
            'phone' => '081299998888',
            'gpa' => 4.00,
            'sks_completed' => 150,
            'semester' => 8,
            'nim' => 'HACKED-NIM-999',
            'academic_status' => 'lulus',
        ]);

        $response->assertRedirect('/mahasiswa/profil');

        // Pastikan nilai akademik di database TETAP ASLI dan tidak berubah sama sekali
        $freshProfile = StudentProfile::where('user_id', $mahasiswa->id)->firstOrFail();
        $this->assertEquals($originalGpa, $freshProfile->gpa);
        $this->assertEquals($originalSks, $freshProfile->sks_completed);
        $this->assertEquals($originalSemester, $freshProfile->semester);
        $this->assertEquals($originalNim, $freshProfile->nim);
    }

    /**
     * Mesin deterministik mengevaluasi mahasiswa sebagai 'eligible_on_record' saat seluruh syarat terpenuhi.
     */
    public function test_deterministic_engine_evaluates_as_eligible_when_conditions_met(): void
    {
        $mahasiswa = User::where('email', 'mahasiswa@demo.magangnusa.id')->firstOrFail();
        $opportunity = Opportunity::where('slug', 'junior-backend-developer-laravel-2026')->firstOrFail();
        $profile = StudentProfile::where('user_id', $mahasiswa->id)->firstOrFail();

        // Profil default di seeder: Semester 5, 94 SKS, IPK 3.65 (semua >= syarat prodi: 5, 90, 3.00)
        $engine = new EligibilityLensEngine();
        $evaluation = $engine->evaluate($profile, $opportunity);

        $this->assertEquals(EligibilityEvaluation::RESULT_ELIGIBLE, $evaluation->overall_result);
        $this->assertEquals('2026.1 - Pilot SI UIN Suska', $evaluation->rule_version);
        $this->assertStringContainsString('memenuhi seluruh aturan akademik yang tercatat', $evaluation->overall_summary);

        // Periksa butir-butir syarat
        $this->assertCount(4, $evaluation->items);
        $this->assertTrue($evaluation->items->every(fn ($item) => $item->result === 'pass'));
    }

    /**
     * Mesin deterministik mengevaluasi mahasiswa sebagai 'not_eligible_on_record' saat ada syarat gagal.
     */
    public function test_deterministic_engine_evaluates_as_not_eligible_when_sks_below_threshold(): void
    {
        $mahasiswa = User::where('email', 'mahasiswa@demo.magangnusa.id')->firstOrFail();
        $opportunity = Opportunity::where('slug', 'junior-backend-developer-laravel-2026')->firstOrFail();
        $profile = StudentProfile::where('user_id', $mahasiswa->id)->firstOrFail();

        // Ubah SKS menjadi 74 (di bawah 90)
        $profile->update(['sks_completed' => 74]);

        $engine = new EligibilityLensEngine();
        $evaluation = $engine->evaluate($profile, $opportunity);

        $this->assertEquals(EligibilityEvaluation::RESULT_NOT_ELIGIBLE, $evaluation->overall_result);
        $this->assertStringContainsString('belum memenuhi satu atau lebih syarat', $evaluation->overall_summary);

        $sksItem = $evaluation->items->firstWhere('rule_type', 'sks_minimum');
        $this->assertEquals('fail', $sksItem->result);
        $this->assertStringContainsString('Kurang 16 SKS', $sksItem->reason);
    }

    /**
     * Evaluasi melalui HTTP POST /peluang/{id}/evaluasi berhasil dan mencatat riwayat.
     */
    public function test_student_can_trigger_evaluation_via_web_route(): void
    {
        $mahasiswa = User::where('email', 'mahasiswa@demo.magangnusa.id')->firstOrFail();
        $opportunity = Opportunity::firstOrFail();

        $response = $this->actingAs($mahasiswa)->post('/peluang/' . $opportunity->id . '/evaluasi');

        $response->assertRedirect('/peluang/' . $opportunity->id);
        $this->assertDatabaseHas('eligibility_evaluations', [
            'user_id' => $mahasiswa->id,
            'opportunity_id' => $opportunity->id,
            'overall_result' => EligibilityEvaluation::RESULT_ELIGIBLE,
        ]);

        // Cek halaman detail memuat hasil evaluasi
        $this->actingAs($mahasiswa)
            ->get('/peluang/' . $opportunity->id)
            ->assertStatus(200)
            ->assertSee('Hasil Evaluasi:')
            ->assertSee('Memenuhi Aturan Tercatat');
    }

    /**
     * Evaluasi berulang tidak menimpa riwayat evaluasi historis.
     */
    public function test_evaluations_preserve_history_and_do_not_overwrite(): void
    {
        $mahasiswa = User::where('email', 'mahasiswa@demo.magangnusa.id')->firstOrFail();
        $opportunity = Opportunity::firstOrFail();
        $profile = StudentProfile::where('user_id', $mahasiswa->id)->firstOrFail();
        $engine = new EligibilityLensEngine();

        // Evaluasi pertama
        $eval1 = $engine->evaluate($profile, $opportunity);

        // Ubah profil mahasiswa
        $profile->update(['sks_completed' => 110]);

        // Evaluasi kedua
        $eval2 = $engine->evaluate($profile, $opportunity);

        $this->assertNotEquals($eval1->id, $eval2->id);
        $this->assertEquals(94, $eval1->profile_snapshot['sks_completed']);
        $this->assertEquals(110, $eval2->profile_snapshot['sks_completed']);
        $this->assertEquals(2, EligibilityEvaluation::where('user_id', $mahasiswa->id)->count());
    }

    /**
     * Admin Prodi dapat menetapkan versi kumpulan aturan akademik baru.
     */
    public function test_admin_prodi_can_create_new_rule_set_version(): void
    {
        $adminProdi = User::where('email', 'adminprodi@demo.magangnusa.id')->firstOrFail();

        $this->actingAs($adminProdi)
            ->get('/admin-prodi/aturan')
            ->assertStatus(200)
            ->assertSee('Kumpulan Aturan Akademik (Rule Sets)');

        $response = $this->actingAs($adminProdi)->post('/admin-prodi/aturan', [
            'version' => '2026.2 - Revisi Kurikulum MBKM',
            'effective_date' => now()->toDateString(),
            'sks_minimum' => 95,
            'semester_minimum' => 6,
            'gpa_minimum' => 3.25,
            'source_reference' => 'SK Rektor UIN Suska No. 99/2026',
            'notes' => 'Peningkatan standar minimum SKS magang industri.',
        ]);

        $response->assertRedirect('/admin-prodi/aturan');

        $this->assertDatabaseHas('academic_rule_sets', [
            'version' => '2026.2 - Revisi Kurikulum MBKM',
            'status' => 'disahkan',
        ]);

        $this->assertDatabaseHas('academic_rules', [
            'rule_type' => 'sks_minimum',
            'expected_value' => '95',
        ]);
    }
}
