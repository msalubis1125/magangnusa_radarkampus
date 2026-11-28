<?php

namespace Tests\Feature;

use App\Livewire\OpportunityCatalog;
use App\Models\EligibilityEvaluation;
use App\Models\Opportunity;
use App\Models\StudentProfile;
use App\Models\User;
use App\Services\EligibilityLensEngine;
use Database\Seeders\MagangNusaDemoSeeder;
use Database\Seeders\SurveyRespondentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SurveyRespondentPersonaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([
            MagangNusaDemoSeeder::class,
            SurveyRespondentSeeder::class,
        ]);
    }

    public function test_all_37_anonymized_survey_respondents_are_seeded_with_simulation_flags(): void
    {
        $surveyUsers = User::where('email', 'like', 's%@survey.magangnusa.id')->get();
        $this->assertCount(37, $surveyUsers);

        $surveyProfiles = StudentProfile::whereIn('user_id', $surveyUsers->pluck('id'))->get();
        $this->assertCount(37, $surveyProfiles);
        $this->assertTrue($surveyProfiles->every(fn ($p) => $p->is_simulation === true));

        // Distribusi angkatan kuesioner: 6 (Sem 7 / 2023), 30 (Sem 5 / 2024), 1 (Sem 3 / 2025)
        $this->assertEquals(6, $surveyProfiles->where('semester', 7)->count());
        $this->assertEquals(30, $surveyProfiles->where('semester', 5)->count());
        $this->assertEquals(1, $surveyProfiles->where('semester', 3)->count());
    }

    public function test_survey_archetypes_produce_accurate_eligibility_verdicts_across_cohorts(): void
    {
        $opp = Opportunity::where('slug', 'junior-backend-developer-laravel-2026')->firstOrFail();
        $engine = new EligibilityLensEngine();

        // S-04: Angkatan 2023 (Semester 7, SKS >= 122) -> Eligible
        $s04 = User::where('email', 's04@survey.magangnusa.id')->firstOrFail();
        $evalS04 = $engine->evaluate($s04->studentProfile, $opp);
        $this->assertEquals(EligibilityEvaluation::RESULT_ELIGIBLE, $evalS04->overall_result);

        // S-07: Angkatan 2025 (Semester 3, 44 SKS) -> Not Eligible (gagal syarat Semester >= 5 & SKS >= 90)
        $s07 = User::where('email', 's07@survey.magangnusa.id')->firstOrFail();
        $evalS07 = $engine->evaluate($s07->studentProfile, $opp);
        $this->assertEquals(EligibilityEvaluation::RESULT_NOT_ELIGIBLE, $evalS07->overall_result);

        // S-10: Angkatan 2024 borderline (Semester 5, 86 SKS < 90 SKS) -> Not Eligible (gagal syarat SKS >= 90)
        $s10 = User::where('email', 's10@survey.magangnusa.id')->firstOrFail();
        $evalS10 = $engine->evaluate($s10->studentProfile, $opp);
        $this->assertEquals(EligibilityEvaluation::RESULT_NOT_ELIGIBLE, $evalS10->overall_result);
    }

    public function test_riau_regional_simulated_partner_opportunity_is_listed_and_searchable(): void
    {
        $oppRiau = Opportunity::where('slug', 'industrial-erp-digital-operations-intern-riau-2026')->firstOrFail();
        $this->assertTrue($oppRiau->is_simulation);
        $this->assertTrue($oppRiau->company->is_simulation);

        Livewire::test(OpportunityCatalog::class)
            ->set('search', 'Riau')
            ->assertSee('Industrial ERP & Regional Digital Operations Intern')
            ->assertSee('PT Riau Andalan Pulp & Paper (Simulasi Industri Riau)');
    }

    public function test_survey_respondent_persona_can_authenticate_and_view_dashboard(): void
    {
        $s01 = User::where('email', 's01@survey.magangnusa.id')->firstOrFail();

        $this->actingAs($s01)
            ->get('/mahasiswa/dashboard')
            ->assertStatus(200)
            ->assertSee('Responden Survei S-01 (2024)')
            ->assertSee($s01->studentProfile->nim);
    }
}
