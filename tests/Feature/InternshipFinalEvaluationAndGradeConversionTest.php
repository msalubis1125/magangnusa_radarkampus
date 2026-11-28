<?php

namespace Tests\Feature;

use App\Models\AcademicGradeConversion;
use App\Models\ApplicationLog;
use App\Models\InternshipFinalEvaluation;
use App\Models\User;
use Database\Seeders\MagangNusaDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InternshipFinalEvaluationAndGradeConversionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(MagangNusaDemoSeeder::class);
    }

    /**
     * Mentor industri dapat membuka formulir evaluasi akhir kinerja 360 derajat.
     */
    public function test_company_mentor_can_view_final_evaluation_form(): void
    {
        $mentor = User::where('email', 'hr@tekno-nusantara.example.id')->firstOrFail();
        $student = User::where('email', '13521001@mahasiswa.itb.ac.id')->firstOrFail();
        $application = ApplicationLog::where('user_id', $student->id)
            ->where('status', ApplicationLog::STATUS_APPROVED_DOSEN)
            ->firstOrFail();

        $response = $this->actingAs($mentor)->get(route('perusahaan.pelamar.evaluasi', $application->id));

        $response->assertStatus(200)
            ->assertSee('Evaluasi Kinerja Akhir 360° Mahasiswa')
            ->assertSee('GATE 05: CLOSING THE LOOP')
            ->assertSee('Kemampuan Teknis')
            ->assertSee('Pemecahan Masalah')
            ->assertSee('Disiplin, Kehadiran')
            ->assertSee('Komunikasi &amp; Kolaborasi Tim Industri', false)
            ->assertSee('Golden Ticket');
    }

    /**
     * Mentor industri dapat mengisi rubrik 360° dan memberikan rekomendasi return offer.
     */
    public function test_company_mentor_can_submit_360_evaluation_and_return_offer(): void
    {
        $mentor = User::where('email', 'hr@tekno-nusantara.example.id')->firstOrFail();
        $student = User::where('email', '13521001@mahasiswa.itb.ac.id')->firstOrFail();
        $application = ApplicationLog::where('user_id', $student->id)
            ->where('status', ApplicationLog::STATUS_APPROVED_DOSEN)
            ->firstOrFail();

        $response = $this->actingAs($mentor)->post(route('perusahaan.pelamar.evaluasi.store', $application->id), [
            'mentor_technical_score' => 95,
            'mentor_problem_solving_score' => 92,
            'mentor_discipline_score' => 96,
            'mentor_communication_score' => 94,
            'mentor_return_offer' => 1,
            'mentor_notes' => 'Kandidat memiliki kualitas engineering istimewa, sangat adaptif terhadap arsitektur backend, dan layak diberikan tawaran rekrutmen permanen.',
        ]);

        $response->assertRedirect(route('perusahaan.pelamar.evaluasi', $application->id))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('internship_final_evaluations', [
            'application_log_id' => $application->id,
            'mentor_id' => $mentor->id,
            'mentor_technical_score' => 95.0,
            'mentor_return_offer' => true,
            'status' => InternshipFinalEvaluation::STATUS_SUBMITTED_MENTOR,
        ]);

        $eval = InternshipFinalEvaluation::where('application_log_id', $application->id)->firstOrFail();
        // 95*0.35 + 92*0.25 + 96*0.20 + 94*0.20 = 33.25 + 23.00 + 19.20 + 18.80 = 94.25
        $this->assertEquals(94.25, (float) $eval->mentor_score);
    }

    /**
     * Dosen pembimbing dapat mengakses sidang evaluasi akhir via token.
     */
    public function test_supervisor_can_access_evaluation_review_page(): void
    {
        $student = User::where('email', '13521001@mahasiswa.itb.ac.id')->firstOrFail();
        $application = ApplicationLog::where('user_id', $student->id)
            ->where('status', ApplicationLog::STATUS_APPROVED_DOSEN)
            ->firstOrFail();

        $response = $this->get(route('dosen.evaluasi', $application->verification_token));

        $response->assertStatus(200)
            ->assertSee('Pengesahan Sidang &amp; Konversi Transkrip 20 SKS MBKM', false)
            ->assertSee('GATE 05: CLOSING THE LOOP')
            ->assertSee('Laporan Komprehensif')
            ->assertSee('Pemenuhan CPL Prodi')
            ->assertSee('Integritas Logbook');
    }

    /**
     * Dosen pembimbing mengesahkan nilai komposit akhir, menerbitkan transkrip resmi dan 5 matakuliah 20 SKS.
     */
    public function test_supervisor_can_finalize_evaluation_and_generate_20_sks_conversions(): void
    {
        $mentor = User::where('email', 'hr@tekno-nusantara.example.id')->firstOrFail();
        $student = User::where('email', '13521001@mahasiswa.itb.ac.id')->firstOrFail();
        $supervisor = User::where('email', 'pembimbing@itb.ac.id')->firstOrFail();
        $application = ApplicationLog::where('user_id', $student->id)
            ->where('status', ApplicationLog::STATUS_APPROVED_DOSEN)
            ->firstOrFail();

        // 1. Mentor submit evaluasi terlebih dahulu
        $this->actingAs($mentor)->post(route('perusahaan.pelamar.evaluasi.store', $application->id), [
            'mentor_technical_score' => 95,
            'mentor_problem_solving_score' => 92,
            'mentor_discipline_score' => 96,
            'mentor_communication_score' => 94,
            'mentor_return_offer' => 1,
            'mentor_notes' => 'Kinerja luar biasa sepanjang 24 minggu.',
        ]);

        // 2. Dosen Pembimbing finalisasi sidang
        $response = $this->actingAs($supervisor)->post(route('dosen.evaluasi.finalize', $application->verification_token), [
            'supervisor_report_score' => 94,
            'supervisor_cpl_score' => 92,
            'supervisor_logbook_score' => 96,
            'supervisor_notes' => 'Laporan akhir komprehensif telah diuji dalam kolokium magang mandiri dan memenuhi standar CPL STEI ITB secara sempurna.',
        ]);

        $response->assertRedirect(route('transkrip.resmi', $application->verification_token))
            ->assertSessionHas('success');

        // Status lamaran kini menjadi selesai
        $application->refresh();
        $this->assertEquals(ApplicationLog::STATUS_SELESAI, $application->status);

        // Evaluasi berstatus finalized dengan segel SHA-256
        $eval = InternshipFinalEvaluation::where('application_log_id', $application->id)->firstOrFail();
        $this->assertEquals(InternshipFinalEvaluation::STATUS_FINALIZED, $eval->status);
        $this->assertNotEmpty($eval->official_transcript_number);
        $this->assertNotEmpty($eval->transcript_seal_sha256);
        $this->assertEquals('A', $eval->final_grade_letter);
        $this->assertEquals(4.00, (float) $eval->final_grade_point);

        // 5 Matakuliah ekuivalensi terbit dengan total tepat 20 SKS
        $conversions = AcademicGradeConversion::where('internship_final_evaluation_id', $eval->id)->get();
        $this->assertCount(5, $conversions);
        $this->assertEquals(20, $conversions->sum('sks'));
        $this->assertTrue($conversions->contains('course_code', 'IF4091'));
        $this->assertTrue($conversions->contains('course_code', 'IF4092'));
        $this->assertTrue($conversions->contains('course_code', 'IF4093'));
        $this->assertTrue($conversions->contains('course_code', 'IF4094'));
        $this->assertTrue($conversions->contains('course_code', 'IF4095'));

        foreach ($conversions as $course) {
            $this->assertNotEmpty($course->hash_sha256);
            $this->assertEquals('A', $course->grade_letter);
            $this->assertEquals(4.00, (float) $course->grade_point);
        }
    }

    /**
     * Mahasiswa dan publik dapat melihat lembar transkrip resmi 20 SKS yang telah disahkan.
     */
    public function test_student_and_public_can_view_official_transcript(): void
    {
        $mentor = User::where('email', 'hr@tekno-nusantara.example.id')->firstOrFail();
        $student = User::where('email', '13521001@mahasiswa.itb.ac.id')->firstOrFail();
        $application = ApplicationLog::where('user_id', $student->id)
            ->where('status', ApplicationLog::STATUS_APPROVED_DOSEN)
            ->firstOrFail();

        // Siapkan evaluasi final
        $this->actingAs($mentor)->post(route('perusahaan.pelamar.evaluasi.store', $application->id), [
            'mentor_technical_score' => 95,
            'mentor_problem_solving_score' => 92,
            'mentor_discipline_score' => 96,
            'mentor_communication_score' => 94,
            'mentor_return_offer' => 1,
            'mentor_notes' => 'Kinerja sangat memuaskan.',
        ]);

        $this->post(route('dosen.evaluasi.finalize', $application->verification_token), [
            'supervisor_report_score' => 94,
            'supervisor_cpl_score' => 92,
            'supervisor_logbook_score' => 96,
            'supervisor_notes' => 'Laporan akhir disahkan untuk ekuivalensi 20 SKS.',
        ]);

        // Mahasiswa mengakses rute lamaran transkrip
        $response = $this->actingAs($student)->get(route('mahasiswa.lamaran.transkrip', $application->id));
        $response->assertRedirect(route('transkrip.resmi', $application->verification_token));

        // Transkrip publik dibuka
        $publicResponse = $this->get(route('transkrip.resmi', $application->verification_token));
        $publicResponse->assertStatus(200)
            ->assertSee('TRANSKRIP HASIL PEMAGANGAN INDUSTRI MBKM (20 SKS)')
            ->assertSee('IF4091')
            ->assertSee('Proyek Rekayasa Perangkat Lunak Industri')
            ->assertSee('20 SKS')
            ->assertSee('GOLDEN TICKET / RETURN OFFER')
            ->assertSee('SEGEL KEABSAHAN HUKUM')
            ->assertSee('TAMPER-EVIDENT ELECTRONIC SEAL');
    }

    /**
     * Form verifikasi publik dapat mencari keabsahan nomor transkrip.
     */
    public function test_public_transcript_verification_lookup(): void
    {
        $student = User::where('email', '13521001@mahasiswa.itb.ac.id')->firstOrFail();
        $application = ApplicationLog::where('user_id', $student->id)
            ->where('status', ApplicationLog::STATUS_APPROVED_DOSEN)
            ->firstOrFail();

        // Finalisasi transkrip
        $this->post(route('dosen.evaluasi.finalize', $application->verification_token), [
            'supervisor_report_score' => 94,
            'supervisor_cpl_score' => 92,
            'supervisor_logbook_score' => 96,
            'supervisor_notes' => 'Laporan akhir komprehensif disahkan.',
        ]);

        $eval = InternshipFinalEvaluation::where('application_log_id', $application->id)->firstOrFail();

        // Cari via nomor transkrip resmi
        $response = $this->post(route('transkrip.lookup'), [
            'transcript_number_or_hash' => $eval->official_transcript_number,
        ]);

        $response->assertRedirect(route('transkrip.resmi', $application->verification_token));
    }

    /**
     * Komponen Kop Surat Dinamis merender identitas UIN Suska Riau secara otentik.
     */
    public function test_multi_campus_letterhead_renders_uin_suska_branding_correctly(): void
    {
        $uinStudent = User::where('email', 'mahasiswa@demo.magangnusa.id')->firstOrFail();
        $uinInstitution = \App\Models\Institution::where('code', 'UIN-SUSKA')->firstOrFail();
        $uinProgram = \App\Models\Program::where('institution_id', $uinInstitution->id)->firstOrFail();

        // Update profile ke UIN Suska
        $uinStudent->studentProfile()->updateOrCreate(
            ['user_id' => $uinStudent->id],
            [
                'program_id' => $uinProgram->id,
                'nim' => '12150111223',
                'semester' => 7,
                'gpa' => 3.82,
                'sks_completed' => 110,
            ]
        );

        $opp = \App\Models\Opportunity::firstOrFail();
        $application = ApplicationLog::updateOrCreate(
            ['user_id' => $uinStudent->id, 'opportunity_id' => $opp->id],
            [
                'status' => ApplicationLog::STATUS_APPROVED_DOSEN,
                'verification_token' => 'uin-suska-sample-letter-2026',
                'official_letter_number' => 'No. 08/FST/MBKM/2026',
            ]
        );

        $response = $this->get(route('surat.tugas', $application->verification_token));

        $response->assertStatus(200)
            ->assertSee('KEMENTERIAN AGAMA REPUBLIK INDONESIA')
            ->assertSee('UNIVERSITAS ISLAM NEGERI SULTAN SYARIF KASIM RIAU')
            ->assertSee('uin-suska.svg');
    }

    /**
     * Pengguna dapat mengunduh berkas transkrip 20 SKS berformat CSV PDDikti Neo Feeder.
     */
    public function test_user_can_export_pddikti_feeder_csv(): void
    {
        $student = User::where('email', '13521001@mahasiswa.itb.ac.id')->firstOrFail();
        $application = ApplicationLog::where('user_id', $student->id)
            ->whereNotNull('verification_token')
            ->firstOrFail();

        // Finalisasi evaluasi oleh Dosen Pembimbing untuk membentuk paket 5 mata kuliah 20 SKS
        app(\App\Services\AcademicConversionService::class)->finalizeSupervisorEvaluation(
            $application,
            [
                'supervisor_report_score' => 95,
                'supervisor_cpl_score' => 92,
                'supervisor_logbook_score' => 96,
                'supervisor_notes' => 'Laporan akhir disahkan untuk ekuivalensi 20 SKS PDDikti.',
            ],
            $student
        );

        $response = $this->get(route('transkrip.export.pddikti', $application->verification_token));

        $response->assertStatus(200);
        $this->assertStringContainsString('text/csv', $response->headers->get('Content-Type'));
        $this->assertStringContainsString('pddikti_feeder_mbkm_', $response->headers->get('Content-Disposition'));
        
        $content = $response->streamedContent();
        $this->assertStringContainsString('id_registrasi_mahasiswa,nim,nama_mahasiswa', $content);
        $this->assertStringContainsString('IF4091', $content);
        $this->assertStringContainsString('Ahmad Fauzan', $content);
    }

    /**
     * Pengguna dapat mengunduh berkas transkrip 20 SKS berformat JSON Interoperabilitas SIAKAD.
     */
    public function test_user_can_export_siakad_json(): void
    {
        $student = User::where('email', '13521001@mahasiswa.itb.ac.id')->firstOrFail();
        $application = ApplicationLog::where('user_id', $student->id)
            ->whereNotNull('verification_token')
            ->firstOrFail();

        // Finalisasi evaluasi oleh Dosen Pembimbing untuk membentuk paket 5 mata kuliah 20 SKS
        app(\App\Services\AcademicConversionService::class)->finalizeSupervisorEvaluation(
            $application,
            [
                'supervisor_report_score' => 95,
                'supervisor_cpl_score' => 92,
                'supervisor_logbook_score' => 96,
                'supervisor_notes' => 'Laporan akhir disahkan untuk integrasi SIAKAD.',
            ],
            $student
        );

        $response = $this->get(route('transkrip.export.siakad', $application->verification_token));

        $response->assertStatus(200);
        $this->assertStringContainsString('application/json', $response->headers->get('Content-Type'));
        
        $json = $response->json();
        $this->assertEquals('success', $json['status']);
        $this->assertEquals('ITB', $json['institution']['code']);
        $this->assertEquals('13521001', $json['student']['nim']);
        $this->assertEquals(20, $json['internship_summary']['total_sks_converted']);
        $this->assertCount(5, $json['converted_courses']);
        $this->assertNotEmpty($json['converted_courses'][0]['integrity_hash']);
        $this->assertEquals(64, strlen($json['converted_courses'][0]['integrity_hash']));
        $this->assertEquals('TR-ITB/MBKM/2026/0001', $json['cryptographic_verification']['transcript_number']);
        $response->assertHeader('X-MagangNusa-Signature');
    }

    /**
     * Halaman beranda memuat widget dual-mode verifikasi publik (Surat Tugas & Transkrip 20 SKS).
     */
    public function test_home_page_renders_dual_mode_verification_widget_with_demo_samples(): void
    {
        $response = $this->get(route('home'));

        $response->assertStatus(200)
            ->assertSee('Pojok Verifikasi Keaslian Dokumen MBKM')
            ->assertSee('Surat Tugas (Gate 03)')
            ->assertSee('Transkrip 20 SKS (Gate 05)')
            ->assertSee('Uji Sampel 1-Klik:');
    }

    /**
     * Halaman slide deck presentasi dewan juri dapat diakses dan memuat 9 slide materi pitch.
     */
    public function test_pitch_deck_presentation_page_is_accessible(): void
    {
        $response = $this->get(route('presentasi'));

        $response->assertStatus(200)
            ->assertSee('Pitch Deck Presentasi Dewan Juri')
            ->assertSee('MAGANGNUSA')
            ->assertSee('Arsitektur 5-Gate Lifecycle MBKM')
            ->assertSee('Super Tax Deduction 200%')
            ->assertSee('PDDikti Neo Feeder (CSV)');
    }
}
