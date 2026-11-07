<?php

namespace Tests\Feature;

use App\Models\ApplicationLog;
use App\Models\Opportunity;
use App\Models\User;
use Database\Seeders\MagangNusaDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ItbInternshipWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(MagangNusaDemoSeeder::class);
    }

    /**
     * Mahasiswa ITB dapat mengajukan lamaran magang langsung ke mitra via sistem (Jalur Resmi ITB).
     */
    public function test_student_can_apply_directly_to_opportunity(): void
    {
        $student = User::where('email', '13521001@mahasiswa.itb.ac.id')->firstOrFail();
        
        // Hapus log lamaran sebelumnya untuk testing pengajuan fresh
        ApplicationLog::where('user_id', $student->id)->delete();

        $opportunity = Opportunity::where('slug', 'junior-backend-developer-laravel-2026')->firstOrFail();

        $response = $this->actingAs($student)->post(route('mahasiswa.peluang.apply-direct', $opportunity->id), [
            'notes' => 'Saya mengajukan magang 20 SKS MBKM STEI ITB bidang backend engineering.',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('application_logs', [
            'user_id' => $student->id,
            'opportunity_id' => $opportunity->id,
            'status' => ApplicationLog::STATUS_DIAJUKAN,
        ]);

        $log = ApplicationLog::where('user_id', $student->id)
            ->where('opportunity_id', $opportunity->id)
            ->firstOrFail();

        $this->assertStringStartsWith('ITB-APP-', $log->application_number);
        $this->assertNotEmpty($log->verification_token);
    }

    /**
     * Sistem membatasi mahasiswa agar tidak mengajukan lebih dari 3 lamaran aktif secara bersamaan.
     */
    public function test_student_cannot_exceed_maximum_three_active_applications(): void
    {
        $student = User::where('email', '13521001@mahasiswa.itb.ac.id')->firstOrFail();
        ApplicationLog::where('user_id', $student->id)->delete();

        $company = Opportunity::firstOrFail()->company;

        // Buat 3 lowongan dummy untuk dites
        for ($i = 1; $i <= 3; $i++) {
            $opp = Opportunity::create([
                'company_id' => $company->id,
                'title' => "Lowongan Aktif Dummy {$i}",
                'slug' => "lowongan-dummy-{$i}",
                'description' => 'Deskripsi dummy',
                'work_mode' => 'hybrid',
                'quota' => 2,
                'status' => Opportunity::STATUS_ACTIVE,
                'application_deadline' => now()->addDays(30),
                'official_application_url' => 'https://example.com/apply',
            ]);

            ApplicationLog::create([
                'user_id' => $student->id,
                'opportunity_id' => $opp->id,
                'status' => ApplicationLog::STATUS_DIAJUKAN,
                'application_number' => "ITB-APP-TEST-{$i}",
                'verification_token' => "token-test-{$i}",
            ]);
        }

        // Coba ajukan lamaran ke-4
        $targetOpp = Opportunity::where('slug', 'junior-backend-developer-laravel-2026')->firstOrFail();

        $response = $this->actingAs($student)->post(route('mahasiswa.peluang.apply-direct', $targetOpp->id));

        $response->assertRedirect();
        $response->assertSessionHas('error');
    }

    /**
     * HR Mitra Industri dapat melihat daftar pelamar masuk dari mahasiswa ITB.
     */
    public function test_company_can_view_incoming_applicants(): void
    {
        $companyUser = User::where('email', 'hr@tekno-nusantara.example.id')->firstOrFail();

        $response = $this->actingAs($companyUser)->get(route('perusahaan.pelamar.index'));

        $response->assertStatus(200);
        $response->assertSee('Pelamar Magang Masuk');
        $response->assertSee('Ahmad Fauzan');
        $response->assertSee('13521001');
    }

    /**
     * HR Mitra dapat mengundang wawancara dan menyetujui pelamar (memicu AI scheduler MBKM).
     */
    public function test_company_can_invite_interview_and_accept_applicant(): void
    {
        $companyUser = User::where('email', 'hr@tekno-nusantara.example.id')->firstOrFail();
        $student = User::where('email', '13521001@mahasiswa.itb.ac.id')->firstOrFail();
        
        $application = ApplicationLog::where('user_id', $student->id)->firstOrFail();

        // 1. Undang Wawancara
        $interviewDate = now()->addDays(3)->format('Y-m-d H:i');
        $responseInterview = $this->actingAs($companyUser)->patch(route('perusahaan.pelamar.update-status', $application->id), [
            'status' => ApplicationLog::STATUS_WAWANCARA,
            'interview_scheduled_at' => $interviewDate,
            'partner_notes' => 'Undangan interview via Google Meet: meet.google.com/xyz-test',
        ]);

        $responseInterview->assertRedirect();
        $this->assertDatabaseHas('application_logs', [
            'id' => $application->id,
            'status' => ApplicationLog::STATUS_WAWANCARA,
            'partner_notes' => 'Undangan interview via Google Meet: meet.google.com/xyz-test',
        ]);

        // 2. Terima Pelamar (Memicu Gemini AI Scheduler)
        $responseAccept = $this->actingAs($companyUser)->patch(route('perusahaan.pelamar.update-status', $application->id), [
            'status' => ApplicationLog::STATUS_DITERIMA,
            'partner_notes' => 'Selamat, Anda diterima di PT Teknologi Nusantara Solusi.',
        ]);

        $responseAccept->assertRedirect();

        $refreshedApp = ApplicationLog::find($application->id);
        $this->assertEquals(ApplicationLog::STATUS_DITERIMA, $refreshedApp->status);
        $this->assertNotEmpty($refreshedApp->schedule_ai_summary);
        $this->assertIsArray($refreshedApp->schedule_milestones);
        $this->assertCount(5, $refreshedApp->schedule_milestones);
    }

    /**
     * Dosen Pembimbing ITB dapat meninjau lamaran via magic link dan menerbitkan surat tugas resmi.
     */
    public function test_supervisor_can_review_and_approve_internship_with_official_letter(): void
    {
        $dosen = User::where('email', 'pembimbing@itb.ac.id')->firstOrFail();
        $student = User::where('email', '13521001@mahasiswa.itb.ac.id')->firstOrFail();

        $application = ApplicationLog::where('user_id', $student->id)
            ->where('status', ApplicationLog::STATUS_DITERIMA)
            ->firstOrFail();

        // 1. Buka Halaman Review Magic Link
        $responseReview = $this->get(route('dosen.review', $application->verification_token));
        $responseReview->assertStatus(200);
        $responseReview->assertSee('Persetujuan Pembimbing dan Pengesahan Magang Industri');
        $responseReview->assertSee('Ahmad Fauzan');
        $responseReview->assertSee('13521001');

        // 2. Submit Persetujuan Dosen
        $responseApprove = $this->actingAs($dosen)->post(route('dosen.approve', $application->verification_token), [
            'supervisor_notes' => 'Disetujui untuk pemenuhan 20 SKS MBKM Teknik Informatika STEI ITB.',
        ]);

        $responseApprove->assertRedirect(route('surat.tugas', $application->verification_token));

        $refreshedApp = ApplicationLog::find($application->id);
        $this->assertEquals(ApplicationLog::STATUS_APPROVED_DOSEN, $refreshedApp->status);
        $this->assertStringContainsString('/IT1.C01/PP/', $refreshedApp->official_letter_number);
        $this->assertNotNull($refreshedApp->supervisor_approved_at);
        $this->assertNotNull($refreshedApp->digital_seal_sha256);
        $this->assertEquals(64, strlen($refreshedApp->digital_seal_sha256));
    }

    /**
     * Surat Tugas Magang Resmi ITB dapat diakses secara publik dengan verifikasi digital e-signature.
     */
    public function test_official_assignment_letter_is_verifiable_publicly(): void
    {
        $student = User::where('email', '13521001@mahasiswa.itb.ac.id')->firstOrFail();

        $application = ApplicationLog::where('user_id', $student->id)
            ->where('status', ApplicationLog::STATUS_APPROVED_DOSEN)
            ->firstOrFail();

        $response = $this->get(route('surat.tugas', $application->verification_token));

        $response->assertStatus(200);
        $response->assertSee('INSTITUT TEKNOLOGI BANDUNG');
        $response->assertSee('SEKOLAH TEKNIK ELEKTRO DAN INFORMATIKA (STEI)');
        $response->assertSee('Surat Tugas dan Rekomendasi Magang Industri');
        $response->assertSee($application->official_letter_number);
        $response->assertSee('Ahmad Fauzan');
        $response->assertSee('13521001');
        $response->assertSee('TANDA TANGAN DIGITAL TERVERIFIKASI');
        $response->assertSee('SEGEL DIGITAL KRIPTOGRAFIS SHA-256');
        $response->assertSee($application->digital_seal_sha256);
        $response->assertSee('20 SKS');
        $response->assertSee('Beranda MAGANGNUSA');
        $response->assertSee(route('home'));
    }

    /**
     * Halaman login portal dapat diakses tanpa kegagalan route exception.
     */
    public function test_login_page_renders_successfully(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200)
            ->assertSee('Masuk ke Portal')
            ->assertSee('Alamat Email')
            ->assertSee('Kata Sandi');
    }

    /**
     * Pengunjung umum dapat memvalidasi keabsahan surat tugas melalui widget pencarian publik di beranda.
     */
    public function test_public_document_verification_lookup_widget(): void
    {
        $application = ApplicationLog::where('status', ApplicationLog::STATUS_APPROVED_DOSEN)->firstOrFail();

        // 1. Uji dengan token valid
        $responseValid = $this->post(route('surat.lookup'), [
            'token_or_number' => $application->verification_token,
        ]);
        $responseValid->assertRedirect(route('surat.tugas', $application->verification_token));

        // 2. Uji dengan nomor surat tugas
        $responseNumber = $this->post(route('surat.lookup'), [
            'token_or_number' => $application->official_letter_number,
        ]);
        $responseNumber->assertRedirect(route('surat.tugas', $application->verification_token));

        // 3. Uji dengan segel kriptografis SHA-256 (64-karakter)
        $responseSeal = $this->post(route('surat.lookup'), [
            'token_or_number' => $application->digital_seal_sha256,
        ]);
        $responseSeal->assertRedirect(route('surat.tugas', $application->verification_token));

        // 4. Uji dengan token palsu / tidak valid
        $responseInvalid = $this->post(route('surat.lookup'), [
            'token_or_number' => 'token-palsu-99999',
        ]);
        $responseInvalid->assertRedirect();
        $responseInvalid->assertSessionHas('error');
    }
}
