<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Opportunity;
use App\Models\Program;
use App\Models\StudentProfile;
use App\Models\User;
use App\Services\RecommendationService;
use Database\Seeders\MagangNusaDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AutoExpirationAndRecommendationTest extends TestCase
{
    use RefreshDatabase;

    protected User $companyUser;
    protected Company $company;
    protected User $studentUser;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(MagangNusaDemoSeeder::class);

        $this->companyUser = User::where('email', 'perusahaan@demo.magangnusa.id')->firstOrFail();
        $this->company = Company::where('name', 'PT Teknologi Nusantara Solusi [DATA SIMULASI]')->firstOrFail();
        $this->studentUser = User::where('email', 'mahasiswa@demo.magangnusa.id')->firstOrFail();
    }

    /**
     * Lowongan yang telah melewati batas deadline otomatis tidak muncul pada scope active.
     */
    public function test_expired_opportunities_are_filtered_out_from_active_scope(): void
    {
        // Lowongan normal yang belum kadaluarsa
        $activeOpp = Opportunity::create([
            'company_id' => $this->company->id,
            'title' => 'Active Future Opportunity',
            'slug' => 'active-future-opportunity',
            'description' => 'Lowongan aktif masa depan',
            'work_mode' => 'wfo',
            'location' => 'Bandung',
            'quota' => 2,
            'is_all_majors' => true,
            'official_application_url' => 'https://example.com/apply',
            'application_deadline' => now()->addDays(10),
            'status' => Opportunity::STATUS_ACTIVE,
        ]);

        // Lowongan yang sudah melewati batas deadline kemarin
        $expiredOpp = Opportunity::create([
            'company_id' => $this->company->id,
            'title' => 'Expired Past Opportunity',
            'slug' => 'expired-past-opportunity',
            'description' => 'Lowongan yang sudah kadaluarsa',
            'work_mode' => 'wfo',
            'location' => 'Bandung',
            'quota' => 2,
            'is_all_majors' => true,
            'official_application_url' => 'https://example.com/apply',
            'application_deadline' => now()->subDays(2),
            'status' => Opportunity::STATUS_ACTIVE,
        ]);

        $activeList = Opportunity::active()->pluck('id');

        $this->assertTrue($activeList->contains($activeOpp->id));
        $this->assertFalse($activeList->contains($expiredOpp->id));
        $this->assertTrue($expiredOpp->isExpired());
    }

    /**
     * Perintah artisan opportunities:archive-expired secara otomatis mengarsipkan lowongan kadaluarsa ke status tutup.
     */
    public function test_artisan_command_archives_expired_opportunities(): void
    {
        $expiredOpp = Opportunity::create([
            'company_id' => $this->company->id,
            'title' => 'Expired Vacancy To Archive',
            'slug' => 'expired-vacancy-to-archive',
            'description' => 'Lowongan kadaluarsa untuk diarsipkan otomatis',
            'work_mode' => 'wfo',
            'location' => 'Bandung',
            'quota' => 2,
            'is_all_majors' => true,
            'official_application_url' => 'https://example.com/apply',
            'application_deadline' => now()->subDay(),
            'status' => Opportunity::STATUS_ACTIVE,
        ]);

        $this->artisan('opportunities:archive-expired')
            ->expectsOutputToContain('Berhasil mengarsipkan')
            ->assertExitCode(0);

        $expiredOpp->refresh();
        $this->assertEquals(Opportunity::STATUS_CLOSED, $expiredOpp->status);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'auto_archive_expired_opportunity',
            'auditable_id' => $expiredOpp->id,
        ]);
    }

    /**
     * Perusahaan dapat memperpanjang deadline lowongan yang kadaluarsa agar aktif kembali.
     */
    public function test_company_can_extend_opportunity_deadline(): void
    {
        $opportunity = Opportunity::create([
            'company_id' => $this->company->id,
            'title' => 'Need Extension Opportunity',
            'slug' => 'need-extension-opportunity',
            'description' => 'Lowongan yang butuh perpanjangan',
            'work_mode' => 'wfo',
            'location' => 'Bandung',
            'quota' => 2,
            'is_all_majors' => true,
            'official_application_url' => 'https://example.com/apply',
            'application_deadline' => now()->subDays(1),
            'status' => Opportunity::STATUS_CLOSED,
        ]);

        $response = $this->actingAs($this->companyUser)
            ->post(route('perusahaan.peluang.extend', $opportunity->id), [
                'extension_days' => 14,
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('status');

        $opportunity->refresh();
        $this->assertEquals(Opportunity::STATUS_ACTIVE, $opportunity->status);
        $this->assertTrue($opportunity->application_deadline->isFuture());
    }

    /**
     * RecommendationService memberikan rekomendasi lowongan terpersonalisasi dengan skor kecocokan tinggi.
     */
    public function test_recommendation_service_calculates_match_scores_for_student(): void
    {
        $profile = StudentProfile::where('user_id', $this->studentUser->id)->firstOrFail();
        $profile->update([
            'domicile_city' => 'Bandung',
            'career_interest' => 'Backend Laravel Cloud',
            'notes' => 'Sangat tertarik dengan REST API dan backend engineering',
        ]);

        $service = app(RecommendationService::class);
        $recommendations = $service->getRecommendationsForStudent($this->studentUser, 5);

        $this->assertNotEmpty($recommendations);

        // Rekomendasi pertama harus memiliki match score tinggi dan alasan yang jelas
        $topOpp = $recommendations->first();
        $this->assertNotNull($topOpp->match_score);
        $this->assertGreaterThanOrEqual(60, $topOpp->match_score);
        $this->assertNotEmpty($topOpp->match_reasons);
    }

    /**
     * Dashboard mahasiswa merender bagian rekomendasi khusus dan skor kecocokan.
     */
    public function test_student_dashboard_renders_smart_recommendation_section(): void
    {
        $response = $this->actingAs($this->studentUser)->get(route('mahasiswa.dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Rekomendasi Magang Khusus Untuk Anda');
        $response->assertSee('Smart Recommendation');
        $response->assertSee('Match');
    }
}
