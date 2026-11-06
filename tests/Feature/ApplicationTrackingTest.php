<?php

namespace Tests\Feature;

use App\Models\ApplicationLog;
use App\Models\AuditLog;
use App\Models\Company;
use App\Models\Institution;
use App\Models\Membership;
use App\Models\Opportunity;
use App\Models\Program;
use App\Models\SavedOpportunity;
use App\Models\StudentProfile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApplicationTrackingTest extends TestCase
{
    use RefreshDatabase;

    protected User $mahasiswa;
    protected User $otherMahasiswa;
    protected User $adminProdi;
    protected Institution $institution;
    protected Program $program;
    protected Company $company;
    protected Opportunity $opportunity;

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

        $this->company = Company::create([
            'name' => 'PT Riau Digital Nusantara [DATA SIMULASI]',
            'industry' => 'Teknologi Informasi & Rekayasa Perangkat Lunak',
            'city' => 'Pekanbaru',
            'is_verified' => true,
            'is_simulation' => true,
        ]);

        $this->opportunity = Opportunity::create([
            'company_id' => $this->company->id,
            'title' => 'Junior Fullstack Engineer Intern [DATA SIMULASI]',
            'slug' => 'junior-fullstack-intern-simulasi',
            'description' => 'Membangun API sistem informasi dengan Laravel.',
            'work_mode' => Opportunity::WORK_MODE_HYBRID,
            'location' => 'Pekanbaru',
            'quota' => 2,
            'official_application_url' => 'https://careers.riaudigital.example.com/apply/101',
            'status' => Opportunity::STATUS_ACTIVE,
            'application_deadline' => now()->addDays(20),
            'source_note' => 'PKS No. 042/SI-UIN/2026',
            'is_simulation' => true,
        ]);

        $this->opportunity->programs()->attach($this->program->id, [
            'verification_status' => 'disetujui',
            'academic_credits' => 20,
        ]);

        // 1. Mahasiswa Utama
        $this->mahasiswa = User::create([
            'name' => 'Ahmad Fauzan',
            'email' => 'ahmad@example.com',
            'password' => bcrypt('password'),
            'role' => User::ROLE_MAHASISWA,
            'is_active' => true,
        ]);

        StudentProfile::create([
            'user_id' => $this->mahasiswa->id,
            'program_id' => $this->program->id,
            'nim' => '12150110001',
            'semester' => 6,
            'sks_completed' => 95,
            'gpa' => 3.45,
            'academic_status' => 'aktif',
            'is_simulation' => true,
        ]);

        // 2. Mahasiswa Lain
        $this->otherMahasiswa = User::create([
            'name' => 'Siti Aminah',
            'email' => 'siti@example.com',
            'password' => bcrypt('password'),
            'role' => User::ROLE_MAHASISWA,
            'is_active' => true,
        ]);

        StudentProfile::create([
            'user_id' => $this->otherMahasiswa->id,
            'program_id' => $this->program->id,
            'nim' => '12150110002',
            'semester' => 6,
            'sks_completed' => 92,
            'gpa' => 3.60,
            'academic_status' => 'aktif',
            'is_simulation' => true,
        ]);

        // 3. Admin Prodi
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
    }

    public function test_guest_cannot_access_student_applications_page(): void
    {
        $response = $this->get(route('mahasiswa.lamaran.index'));
        $response->assertRedirect(route('login'));
    }

    public function test_non_mahasiswa_cannot_access_student_applications_page(): void
    {
        $response = $this->actingAs($this->adminProdi)->get(route('mahasiswa.lamaran.index'));
        $response->assertForbidden();
    }

    public function test_mahasiswa_can_view_applications_page(): void
    {
        $response = $this->actingAs($this->mahasiswa)->get(route('mahasiswa.lamaran.index'));
        $response->assertStatus(200);
        $response->assertSee('Pelacakan Lamaran');
        $response->assertSee('Peluang Tersimpan');
    }

    public function test_mahasiswa_can_toggle_save_opportunity(): void
    {
        // 1. Simpan peluang (Bookmark)
        $response = $this->actingAs($this->mahasiswa)->post(route('mahasiswa.peluang.toggle-save', $this->opportunity->id));
        $response->assertRedirect();
        $this->assertDatabaseHas('saved_opportunities', [
            'user_id' => $this->mahasiswa->id,
            'opportunity_id' => $this->opportunity->id,
        ]);

        // 2. Unbookmark peluang yang sama
        $response2 = $this->actingAs($this->mahasiswa)->post(route('mahasiswa.peluang.toggle-save', $this->opportunity->id));
        $response2->assertRedirect();
        $this->assertDatabaseMissing('saved_opportunities', [
            'user_id' => $this->mahasiswa->id,
            'opportunity_id' => $this->opportunity->id,
        ]);
    }

    public function test_mahasiswa_can_record_and_update_application_log(): void
    {
        // 1. Catat status submit mandiri
        $response = $this->actingAs($this->mahasiswa)->post(route('mahasiswa.peluang.log-application', $this->opportunity->id), [
            'status' => ApplicationLog::STATUS_DICATAT,
            'applied_at' => now()->format('Y-m-d'),
            'application_number' => 'REG-RIAU-001',
            'notes' => 'Sudah submit formulir registrasi online mitra.',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('application_logs', [
            'user_id' => $this->mahasiswa->id,
            'opportunity_id' => $this->opportunity->id,
            'status' => ApplicationLog::STATUS_DICATAT,
            'application_number' => 'REG-RIAU-001',
        ]);

        // Verifikasi audit log tercatat
        $this->assertDatabaseHas('audit_logs', [
            'user_id' => $this->mahasiswa->id,
            'action' => 'application_logged',
        ]);

        // 2. Update status ke 'proses'
        $responseUpdate = $this->actingAs($this->mahasiswa)->post(route('mahasiswa.peluang.log-application', $this->opportunity->id), [
            'status' => ApplicationLog::STATUS_PROSES,
            'applied_at' => now()->format('Y-m-d'),
            'application_number' => 'REG-RIAU-001',
            'notes' => 'Menerima email undangan tes wawancara teknis.',
        ]);

        $responseUpdate->assertRedirect();
        $this->assertDatabaseHas('application_logs', [
            'user_id' => $this->mahasiswa->id,
            'opportunity_id' => $this->opportunity->id,
            'status' => ApplicationLog::STATUS_PROSES,
            'notes' => 'Menerima email undangan tes wawancara teknis.',
        ]);
    }

    public function test_admin_prodi_dashboard_shows_application_aggregates(): void
    {
        // Mahasiswa mencatat lamaran
        ApplicationLog::create([
            'user_id' => $this->mahasiswa->id,
            'opportunity_id' => $this->opportunity->id,
            'status' => ApplicationLog::STATUS_PROSES,
            'applied_at' => now(),
            'application_number' => 'APP-101',
            'notes' => 'Wawancara magang',
        ]);

        $response = $this->actingAs($this->adminProdi)->get(route('admin-prodi.dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Pantauan Minat');
        $response->assertSee('APP-101');
        $response->assertSee('Ahmad Fauzan');
    }
}
