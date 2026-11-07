<?php

namespace Tests\Feature;

use App\Models\ApplicationLog;
use App\Models\InternshipLogbook;
use App\Models\User;
use Database\Seeders\MagangNusaDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InternshipLogbookAndScheduleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(MagangNusaDemoSeeder::class);
    }

    /**
     * Mahasiswa dapat melihat dasbor Smart Schedule 24 minggu dan metrik akumulasi 960 jam.
     */
    public function test_student_can_view_smart_schedule_and_logbook_dashboard(): void
    {
        $student = User::where('email', '13521001@mahasiswa.itb.ac.id')->firstOrFail();
        $application = ApplicationLog::where('user_id', $student->id)
            ->where('status', ApplicationLog::STATUS_APPROVED_DOSEN)
            ->firstOrFail();

        $response = $this->actingAs($student)->get(route('mahasiswa.lamaran.logbook', $application->id));

        $response->assertStatus(200)
            ->assertSee('Smart Schedule 24 Minggu & Logbook 960 Jam')
            ->assertSee('MBKM 20 SKS Standar SN-Dikti')
            ->assertSee('320') // 320 Jam terverifikasi di seeder
            ->assertSee('960 Jam')
            ->assertSee('Minggu ke-1')
            ->assertSee('Minggu ke-8')
            ->assertSee('Onboarding Teknis')
            ->assertSee('Disetujui Mentor')
            ->assertSee('Valid CPL Dosen ITB');
    }

    /**
     * Mahasiswa dapat mencatat entri logbook mingguan baru (Minggu ke-9).
     */
    public function test_student_can_record_new_weekly_logbook_entry(): void
    {
        $student = User::where('email', '13521001@mahasiswa.itb.ac.id')->firstOrFail();
        $application = ApplicationLog::where('user_id', $student->id)
            ->where('status', ApplicationLog::STATUS_APPROVED_DOSEN)
            ->firstOrFail();

        $response = $this->actingAs($student)->post(route('mahasiswa.lamaran.logbook.store', $application->id), [
            'week_number' => 9,
            'activity_date' => now()->toDateString(),
            'hours_spent' => 40,
            'activity_title' => 'Implementasi Cache Redis untuk Endpoint Telemetri API',
            'activity_description' => 'Melakukan integrasi layer caching Redis untuk meningkatkan throughput respons API dari 120 RPS menjadi 450 RPS dengan latensi di bawah 50ms.',
            'artifact_url' => 'https://github.com/magangnusa-demo/backend-service/pull/50',
            'competency_tags_raw' => 'Redis, Performance Tuning, Backend API',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('internship_logbooks', [
            'application_log_id' => $application->id,
            'week_number' => 9,
            'hours_spent' => 40,
            'activity_title' => 'Implementasi Cache Redis untuk Endpoint Telemetri API',
            'mentor_status' => InternshipLogbook::MENTOR_STATUS_PENDING,
            'supervisor_status' => InternshipLogbook::SUPERVISOR_STATUS_PENDING,
        ]);

        $newLog = InternshipLogbook::where('application_log_id', $application->id)
            ->where('week_number', 9)
            ->firstOrFail();

        $this->assertNotNull($newLog->hash_sha256);
        $this->assertEquals(64, strlen($newLog->hash_sha256));
    }

    /**
     * Mentor industri dapat menyetujui logbook mahasiswa dengan rating bintang dan evaluasi supervisi.
     */
    public function test_mentor_can_approve_logbook_with_rating_and_feedback(): void
    {
        $companyUser = User::where('email', 'hr@tekno-nusantara.example.id')->firstOrFail();
        $student = User::where('email', '13521001@mahasiswa.itb.ac.id')->firstOrFail();
        $application = ApplicationLog::where('user_id', $student->id)
            ->where('status', ApplicationLog::STATUS_APPROVED_DOSEN)
            ->firstOrFail();

        // Buat logbook dummy pending
        $pendingLog = InternshipLogbook::create([
            'application_log_id' => $application->id,
            'week_number' => 9,
            'activity_date' => now()->toDateString(),
            'hours_spent' => 40,
            'phase_milestone' => 'Fase 2: Core Engineering',
            'activity_title' => 'Penyusunan Modul Reporting PDF',
            'activity_description' => 'Membuat generator PDF server-side untuk dokumen audit.',
            'mentor_status' => InternshipLogbook::MENTOR_STATUS_PENDING,
            'supervisor_status' => InternshipLogbook::SUPERVISOR_STATUS_PENDING,
        ]);

        $response = $this->actingAs($companyUser)->post(
            route('perusahaan.pelamar.logbook.approve', [$application->id, $pendingLog->id]),
            [
                'mentor_rating' => 5,
                'mentor_feedback' => 'Kinerja luar biasa, modul reporting diselesaikan tepat waktu.',
            ]
        );

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $pendingLog->refresh();
        $this->assertEquals(InternshipLogbook::MENTOR_STATUS_APPROVED, $pendingLog->mentor_status);
        $this->assertEquals(5, $pendingLog->mentor_rating);
        $this->assertNotNull($pendingLog->mentor_approved_at);
        $this->assertNotNull($pendingLog->hash_sha256);
    }

    /**
     * Mentor industri dapat meminta revisi pada logbook mahasiswa.
     */
    public function test_mentor_can_request_revision_on_logbook(): void
    {
        $companyUser = User::where('email', 'hr@tekno-nusantara.example.id')->firstOrFail();
        $student = User::where('email', '13521001@mahasiswa.itb.ac.id')->firstOrFail();
        $application = ApplicationLog::where('user_id', $student->id)->firstOrFail();

        $logbook = InternshipLogbook::where('application_log_id', $application->id)->firstOrFail();

        $response = $this->actingAs($companyUser)->post(
            route('perusahaan.pelamar.logbook.revisi', [$application->id, $logbook->id]),
            [
                'revision_notes' => 'Mohon sertakan tautan bukti pull request GitHub pada deskripsi tugas.',
            ]
        );

        $response->assertRedirect();
        $response->assertSessionHas('info');

        $logbook->refresh();
        $this->assertEquals(InternshipLogbook::MENTOR_STATUS_REVISION, $logbook->mentor_status);
        $this->assertStringContainsString('pull request', $logbook->mentor_feedback);
    }

    /**
     * Dosen Pembimbing dapat meninjau logbook dan memvalidasi CPL akademik 20 SKS.
     */
    public function test_supervisor_can_view_and_validate_cpl_on_logbook(): void
    {
        $application = ApplicationLog::where('status', ApplicationLog::STATUS_APPROVED_DOSEN)->firstOrFail();
        $token = $application->verification_token;

        // 1. Dosen membuka review logbook
        $viewResponse = $this->get(route('dosen.logbook', $token));
        $viewResponse->assertStatus(200)
            ->assertSee('Validasi Logbook 960 Jam')
            ->assertSee('STEI ITB');

        // 2. Dosen memvalidasi entri logbook
        $logbook = InternshipLogbook::where('application_log_id', $application->id)->firstOrFail();

        $validateResponse = $this->post(route('dosen.logbook.validate', [$token, $logbook->id]), [
            'supervisor_feedback' => 'Tervalidasi memenuhi Capaian Pembelajaran Lulusan (CPL) Rekayasa Perangkat Lunak STEI ITB.',
        ]);

        $validateResponse->assertRedirect();
        $validateResponse->assertSessionHas('success');

        $logbook->refresh();
        $this->assertEquals(InternshipLogbook::SUPERVISOR_STATUS_VALIDATED, $logbook->supervisor_status);
        $this->assertNotNull($logbook->supervisor_validated_at);
        $this->assertNotNull($logbook->hash_sha256);
    }

    /**
     * Dokumen cetak A4 Dossier Kepatuhan Pajak PMK 128 / Rekap 960 Jam dapat diakses dengan segel digital.
     */
    public function test_printable_dossier_pmk_128_renders_successfully(): void
    {
        $student = User::where('email', '13521001@mahasiswa.itb.ac.id')->firstOrFail();
        $application = ApplicationLog::where('user_id', $student->id)
            ->where('status', ApplicationLog::STATUS_APPROVED_DOSEN)
            ->firstOrFail();

        $response = $this->actingAs($student)->get(route('mahasiswa.lamaran.logbook.cetak', $application->id));

        $response->assertStatus(200)
            ->assertSee('DOSSIER AUDIT 960 JAM')
            ->assertSee('INSTITUT TEKNOLOGI BANDUNG')
            ->assertSee('PT Teknologi Nusantara Solusi')
            ->assertSee('TOTAL JAM KERJA TERAKUMULASI')
            ->assertSee('320 Jam')
            ->assertSee('TANDA TANGAN ELEKTRONIK TERVERIFIKASI')
            ->assertSee('DISAHKAN RESMI SIAKAD ITB')
            ->assertSee('Segel Kriptografis Berkas');
    }
}
