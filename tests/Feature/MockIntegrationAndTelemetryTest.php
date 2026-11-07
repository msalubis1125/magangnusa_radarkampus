<?php

namespace Tests\Feature;

use App\Models\ApplicationLog;
use App\Models\AuditLog;
use App\Models\StudentProfile;
use App\Models\User;
use Database\Seeders\MagangNusaDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MockIntegrationAndTelemetryTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(MagangNusaDemoSeeder::class);
    }

    /**
     * Endpoint telemetri status jaringan API mengembalikan respons 200 OK dengan daftar gateway aktif.
     */
    public function test_telemetry_status_endpoint_returns_healthy_gateways(): void
    {
        $response = $this->getJson('/api/v1/mock/telemetry/status');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'status',
                'timestamp',
                'gateways' => [
                    '*' => [
                        'id',
                        'name',
                        'institution',
                        'protocol',
                        'endpoint',
                        'status',
                        'latency_ms',
                    ]
                ]
            ]);

        $this->assertEquals('operational', $response->json('status'));
        $gatewayIds = collect($response->json('gateways'))->pluck('id')->toArray();
        $this->assertContains('siakad_itb', $gatewayIds);
        $this->assertContains('enterprise_ats', $gatewayIds);
    }

    /**
     * Endpoint SIAKAD Verifikasi Mahasiswa memvalidasi SKS, IPK, dan menyegel hash SHA-256.
     */
    public function test_siakad_verify_student_endpoint_returns_verified_academic_record(): void
    {
        $response = $this->postJson('/api/v1/mock/siakad/student-verification', [
            'institution_code' => 'ITB',
            'nim' => '13521001',
        ]);

        $response->assertStatus(200)
            ->assertHeader('X-MagangNusa-Signature')
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('student_record.nim', '13521001')
            ->assertJsonPath('student_record.mbkm_20_sks_eligible', true);

        // Pastikan transaksi tercatat di Audit Trail dengan hash SHA-256
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'api_siakad_student_verified',
        ]);

        $log = AuditLog::where('action', 'api_siakad_student_verified')->firstOrFail();
        $this->assertNotNull($log->hash_sha256);
        $this->assertEquals(64, strlen($log->hash_sha256));
    }

    /**
     * Endpoint Enterprise ATS menerbitkan Letter of Acceptance (LoA) secara elektronik.
     */
    public function test_enterprise_ats_issue_loa_updates_application_and_audits(): void
    {
        $response = $this->postJson('/api/v1/mock/enterprise/ats/issue-loa', [
            'application_number' => 'ITB-APP-2611-A812',
            'partner_name' => 'PT Teknologi Nusantara Solusi',
            'interviewer_notes' => 'Lulus wawancara arsitektur sistem.',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.selection_result', 'ACCEPTED_OFFICIALLY');

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'api_enterprise_loa_issued',
        ]);
    }

    /**
     * Endpoint Enterprise ATS Submit Grade menghitung nilai bobot akhir dan menerbitkan grade letter.
     */
    public function test_enterprise_ats_submit_grade_calculates_final_score(): void
    {
        $response = $this->postJson('/api/v1/mock/enterprise/ats/submit-grade', [
            'technical_score' => 95,
            'softskill_score' => 90,
            'mentor_notes' => 'Kinerja sangat memuaskan.',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.evaluation_scores.final_weighted_score', 93)
            ->assertJsonPath('data.evaluation_scores.grade_letter', 'A');

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'api_enterprise_grade_submitted',
        ]);
    }

    /**
     * Endpoint SIAKAD Grade Sync menutup siklus (closing the loop) dan mencatat ke transkrip 20 SKS.
     */
    public function test_siakad_grade_conversion_sync_completes_closed_loop(): void
    {
        $response = $this->postJson('/api/v1/mock/siakad/grade-conversion-sync', [
            'letter_token' => 'itb-letter-sample-token-2026',
            'score' => 92.5,
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('data.course_conversion.academic_credits', 20)
            ->assertJsonPath('data.course_conversion.letter_grade', 'A')
            ->assertJsonPath('data.closed_loop_status', 'COMPLETED_SUCCESSFULLY');

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'api_siakad_grade_conversion_synced',
        ]);
    }

    /**
     * Konsol integrasi dilindungi oleh RBAC Admin Sistem, tidak dapat diakses guest tanpa izin.
     */
    public function test_integration_console_is_protected_by_rbac_admin_sistem(): void
    {
        // 1. Akses langsung oleh guest diarahkan ke login
        $guestResponse = $this->get('/admin-sistem/integrasi');
        $guestResponse->assertRedirect('/login');

        // 2. Akses oleh Administrator Sistem berhasil dengan status 200
        $adminUser = User::where('role', User::ROLE_ADMIN_SISTEM)->firstOrFail();
        $authResponse = $this->actingAs($adminUser)->get('/admin-sistem/integrasi');

        $authResponse->assertStatus(200)
            ->assertSee('Pusat Integrasi API & Audit Trail Ekosistem')
            ->assertSee('SIAKAD Online ITB')
            ->assertSee('Enterprise ATS / HR Portal')
            ->assertSee('MAGANGNUSA Middle Core')
            ->assertSee('Super Tax Deduction 200%')
            ->assertSee('UU PDP No. 27/2022')
            ->assertSee('HMAC SHA-256');
    }

    /**
     * Pintu masuk khusus Evaluator/Juri Lomba (/evaluator/konsol-integrasi)
     * otomatis mengautentikasi juri sebagai Admin Sistem dan mengarahkannya ke konsol.
     */
    public function test_evaluator_gateway_auto_authenticates_and_redirects_to_console(): void
    {
        $response = $this->get('/evaluator/konsol-integrasi');

        $response->assertRedirect(route('admin-sistem.integrasi'));
        $this->assertAuthenticated();
        $this->assertEquals(User::ROLE_ADMIN_SISTEM, auth()->user()->role);

        // Ikuti redirect untuk memastikan halaman konsol terbuka sempurna
        $followResponse = $this->followRedirects($response);
        $followResponse->assertStatus(200)
            ->assertSee('Selamat datang Dewan Juri / Auditor Lomba!')
            ->assertSee('Pusat Integrasi API & Audit Trail Ekosistem');
    }
}
