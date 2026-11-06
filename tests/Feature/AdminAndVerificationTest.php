<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Company;
use App\Models\Opportunity;
use App\Models\Program;
use App\Models\User;
use Database\Seeders\MagangNusaDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminAndVerificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(MagangNusaDemoSeeder::class);
    }

    /**
     * Admin Perusahaan dapat melihat dashboard perusahaan dan mendaftarkan lowongan baru.
     */
    public function test_company_admin_can_view_dashboard_and_create_opportunity(): void
    {
        $perusahaan = User::where('email', 'perusahaan@demo.magangnusa.id')->firstOrFail();
        $programSI = Program::where('code', 'SI-UIN')->firstOrFail();

        $this->actingAs($perusahaan)
            ->get('/perusahaan/dashboard')
            ->assertStatus(200)
            ->assertSee('PT Teknologi Nusantara Solusi');

        $response = $this->actingAs($perusahaan)->post('/perusahaan/peluang', [
            'title' => 'Mobile Flutter Developer Intern [DATA SIMULASI]',
            'work_mode' => 'hybrid',
            'location' => 'Pekanbaru / Remote',
            'quota' => 2,
            'application_deadline' => now()->addDays(20)->toDateString(),
            'description' => 'Membangun aplikasi mobile multiplatform dengan framework Flutter.',
            'official_application_url' => 'https://careers.tekno-nusantara.example.id/flutter',
            'source_note' => 'Surat Pengajuan Kerjasama Baru No. 88/2026',
            'program_ids' => [$programSI->id],
            'requirements' => [
                ['title' => 'Dasar Dart & Flutter', 'is_mandatory' => 1],
            ],
        ]);

        $response->assertRedirect('/perusahaan/dashboard');
        $this->assertDatabaseHas('opportunities', [
            'title' => 'Mobile Flutter Developer Intern [DATA SIMULASI]',
            'quota' => 2,
        ]);

        // Periksa apakah audit log otomatis tercatat
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'create_opportunity',
            'user_id' => $perusahaan->id,
        ]);
    }

    /**
     * Admin Perusahaan dilarang mengedit atau mengubah lowongan milik perusahaan lain (403 Forbidden).
     */
    public function test_company_cannot_edit_another_company_opportunity(): void
    {
        $perusahaan = User::where('email', 'perusahaan@demo.magangnusa.id')->firstOrFail();
        
        // Buat perusahaan lain dan lowongannya
        $otherCompany = Company::create([
            'name' => 'PT Perusahaan Lain Fiktif',
            'partnership_status' => 'belum_diketahui',
        ]);
        $otherOpp = Opportunity::create([
            'company_id' => $otherCompany->id,
            'title' => 'Lowongan Perusahaan Lain',
            'slug' => 'lowongan-perusahaan-lain',
            'description' => 'Deskripsi',
            'work_mode' => 'wfo',
            'location' => 'Jakarta',
            'quota' => 1,
            'official_application_url' => 'https://example.com/apply',
            'status' => 'aktif',
            'application_deadline' => now()->addDays(10)->toDateString(),
        ]);

        $this->actingAs($perusahaan)
            ->get('/perusahaan/peluang/' . $otherOpp->id . '/edit')
            ->assertStatus(403);

        $this->actingAs($perusahaan)
            ->put('/perusahaan/peluang/' . $otherOpp->id, [
                'title' => 'Mencoba Mengubah Nama Lowongan Orang Lain',
            ])
            ->assertStatus(403);
    }

    /**
     * Admin Prodi dapat meninjau antrean dan menyetujui peluang untuk prodinya.
     */
    public function test_admin_prodi_can_view_verification_queue_and_approve_opportunity(): void
    {
        $adminProdi = User::where('email', 'adminprodi@demo.magangnusa.id')->firstOrFail();
        $opportunity = Opportunity::where('slug', 'junior-backend-developer-laravel-2026')->firstOrFail();

        $this->actingAs($adminProdi)
            ->get('/admin-prodi/verifikasi')
            ->assertStatus(200)
            ->assertSee('Antrean Verifikasi Peluang Magang');

        $this->actingAs($adminProdi)
            ->get('/admin-prodi/verifikasi/' . $opportunity->id)
            ->assertStatus(200)
            ->assertSee($opportunity->title)
            ->assertSee('Setujui Peluang Magang');

        $response = $this->actingAs($adminProdi)->post('/admin-prodi/verifikasi/' . $opportunity->id . '/setujui', [
            'academic_credits' => 20,
            'notes' => 'Disetujui resmi oleh Ketua Prodi SI UIN Suska Riau.',
        ]);

        $response->assertRedirect('/admin-prodi/verifikasi');

        // Pastikan relasi pivot diperbarui
        $programSI = Program::where('code', 'SI-UIN')->firstOrFail();
        $pivot = $opportunity->fresh()->programs()->where('programs.id', $programSI->id)->first()->pivot;

        $this->assertEquals('disetujui', $pivot->verification_status);
        $this->assertEquals(20, $pivot->academic_credits);
        $this->assertEquals($adminProdi->id, $pivot->verified_by_user_id);

        // Pastikan audit trail tercatat
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'verify_opportunity',
            'user_id' => $adminProdi->id,
            'auditable_id' => $opportunity->id,
        ]);
    }

    /**
     * Admin Prodi dapat menolak peluang magang dengan catatan alasan penolakan.
     */
    public function test_admin_prodi_can_reject_opportunity_with_reason(): void
    {
        $adminProdi = User::where('email', 'adminprodi@demo.magangnusa.id')->firstOrFail();
        $opportunity = Opportunity::where('slug', 'data-analyst-business-intelligence-intern-2026')->firstOrFail();

        $response = $this->actingAs($adminProdi)->post('/admin-prodi/verifikasi/' . $opportunity->id . '/tolak', [
            'notes' => 'Kerjasama belum memiliki dokumen MoU resmi yang ditandatangani Dekan.',
        ]);

        $response->assertRedirect('/admin-prodi/verifikasi');

        $programSI = Program::where('code', 'SI-UIN')->firstOrFail();
        $pivot = $opportunity->fresh()->programs()->where('programs.id', $programSI->id)->first()->pivot;

        $this->assertEquals('ditolak', $pivot->verification_status);
        $this->assertStringContainsString('belum memiliki dokumen MoU', $pivot->verification_notes);

        // Pastikan audit trail tercatat
        $this->assertDatabaseHas('audit_logs', [
            'action' => 'reject_opportunity',
            'user_id' => $adminProdi->id,
            'auditable_id' => $opportunity->id,
        ]);
    }

    /**
     * Pengguna mahasiswa dilarang mengakses rute verifikasi prodi (403 Forbidden).
     */
    public function test_student_cannot_access_verification_endpoints(): void
    {
        $mahasiswa = User::where('email', 'mahasiswa@demo.magangnusa.id')->firstOrFail();
        $opportunity = Opportunity::firstOrFail();

        $this->actingAs($mahasiswa)
            ->get('/admin-prodi/verifikasi')
            ->assertStatus(403);

        $this->actingAs($mahasiswa)
            ->post('/admin-prodi/verifikasi/' . $opportunity->id . '/setujui', [
                'academic_credits' => 20,
            ])
            ->assertStatus(403);
    }

    /**
     * Admin Perusahaan dapat menerbitkan lowongan magang terbuka untuk semua jurusan tanpa wajib memilih program studi spesifik.
     */
    public function test_company_admin_can_create_opportunity_open_for_all_majors(): void
    {
        $perusahaan = User::where('email', 'perusahaan@demo.magangnusa.id')->firstOrFail();

        $response = $this->actingAs($perusahaan)->post('/perusahaan/peluang', [
            'title' => 'Digital Brand Ambassador & Content Strategist Intern [DATA SIMULASI]',
            'work_mode' => 'wfh',
            'location' => 'Remote (Nasional)',
            'quota' => 4,
            'is_all_majors' => 1,
            'application_deadline' => now()->addDays(25)->toDateString(),
            'description' => 'Membangun kampanye digital dan konten media sosial. Terbuka bebas untuk seluruh jurusan.',
            'official_application_url' => 'https://careers.tekno-nusantara.example.id/content-intern',
            'source_note' => 'Inisiatif Program Magang MBKM Mandiri Terbuka',
            'requirements' => [
                ['title' => 'Kemampuan Komunikasi & Kreativitas', 'is_mandatory' => 1],
            ],
        ]);

        $response->assertRedirect('/perusahaan/dashboard');
        $this->assertDatabaseHas('opportunities', [
            'title' => 'Digital Brand Ambassador & Content Strategist Intern [DATA SIMULASI]',
            'is_all_majors' => 1,
            'quota' => 4,
        ]);
    }
}
