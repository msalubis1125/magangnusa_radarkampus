<?php

namespace Tests\Feature;

use App\Models\AuditLog;
use App\Models\Company;
use App\Models\Membership;
use App\Models\Opportunity;
use App\Models\User;
use Database\Seeders\MagangNusaDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompanyManagementTest extends TestCase
{
    use RefreshDatabase;

    protected User $companyUser;
    protected Company $company;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(MagangNusaDemoSeeder::class);

        $this->companyUser = User::where('email', 'perusahaan@demo.magangnusa.id')->firstOrFail();
        $this->company = Company::where('name', 'PT Teknologi Nusantara Solusi [DATA SIMULASI]')->firstOrFail();
    }

    /**
     * Pengguna perusahaan dapat melihat halaman profil & pengaturan instansi.
     */
    public function test_company_user_can_view_profile_and_settings_page(): void
    {
        $response = $this->actingAs($this->companyUser)->get(route('perusahaan.profil.edit'));

        $response->assertStatus(200);
        $response->assertSee('Tata Kelola Instansi');
        $response->assertSee('Identitas');
        $response->assertSee('Kebijakan Operasional');
        $response->assertSee('PT Teknologi Nusantara Solusi');
    }

    /**
     * Pengguna perusahaan dapat memperbarui data profil, lokasi geospasial, dan kebijakan magang.
     */
    public function test_company_user_can_update_profile_and_policies(): void
    {
        $payload = [
            'name' => 'PT Teknologi Nusantara Solusi Perkasa',
            'industry' => 'Artificial Intelligence & Cloud Computing',
            'description' => 'Penyedia infrastruktur AI dan talenta teknologi terkemuka di Indonesia.',
            'website' => 'https://tekno-nusantara.example.id',
            'city' => 'Bandung',
            'address' => 'Jl. Ir. H. Juanda No. 84, Dago, Bandung',
            'latitude' => -6.89045,
            'longitude' => 107.61055,
            'contact_person' => 'Sarah Anindya, S.Psi, M.M.',
            'contact_email' => 'sarah.anindya@tekno-nusantara.example.id',
            'contact_phone' => '081234567890',
            'default_work_mode' => 'hybrid',
            'work_hours_per_week' => 40,
            'selection_method' => 'portfolio_interview',
        ];

        $response = $this->actingAs($this->companyUser)
            ->put(route('perusahaan.profil.update'), $payload);

        $response->assertRedirect(route('perusahaan.profil.edit'));
        $response->assertSessionHas('status', 'Profil dan pengaturan instansi berhasil diperbarui!');

        $this->assertDatabaseHas('companies', [
            'id' => $this->company->id,
            'name' => 'PT Teknologi Nusantara Solusi Perkasa',
            'industry' => 'Artificial Intelligence & Cloud Computing',
            'work_hours_per_week' => 40,
            'default_work_mode' => 'hybrid',
        ]);

        $this->assertDatabaseHas('audit_logs', [
            'action' => 'update_company_profile',
            'auditable_type' => Company::class,
            'auditable_id' => $this->company->id,
        ]);
    }

    /**
     * Pengguna perusahaan dapat melihat halaman indeks manajemen seluruh lowongan mereka.
     */
    public function test_company_user_can_view_all_their_opportunities_management_page(): void
    {
        $response = $this->actingAs($this->companyUser)->get(route('perusahaan.peluang.index'));

        $response->assertStatus(200);
        $response->assertSee('Kelola Seluruh Lowongan Magang');
        $response->assertSee('Total Lowongan');
        $response->assertSee('Junior Backend Developer (PHP &amp; Laravel)', false);
    }

    /**
     * Pengguna perusahaan dapat mengubah status lowongan antara aktif dan tutup secara cepat.
     */
    public function test_company_user_can_toggle_opportunity_status(): void
    {
        $opportunity = Opportunity::where('company_id', $this->company->id)->firstOrFail();
        $this->assertEquals('aktif', $opportunity->status);

        // Toggle menjadi tutup
        $response = $this->actingAs($this->companyUser)
            ->patch(route('perusahaan.peluang.toggle-status', $opportunity->id));

        $response->assertRedirect();
        $opportunity->refresh();
        $this->assertEquals('tutup', $opportunity->status);

        // Toggle kembali menjadi aktif
        $response2 = $this->actingAs($this->companyUser)
            ->patch(route('perusahaan.peluang.toggle-status', $opportunity->id));

        $response2->assertRedirect();
        $opportunity->refresh();
        $this->assertEquals('aktif', $opportunity->status);
    }

    /**
     * Pengguna perusahaan dapat menghapus lowongan mereka.
     */
    public function test_company_user_can_delete_their_opportunity(): void
    {
        $opportunity = Opportunity::create([
            'company_id' => $this->company->id,
            'title' => 'Lowongan Sementara Hapus',
            'slug' => 'lowongan-sementara-hapus',
            'description' => 'Deskripsi sementara',
            'work_mode' => 'wfo',
            'location' => 'Bandung',
            'quota' => 2,
            'is_all_majors' => true,
            'official_application_url' => 'https://tekno-nusantara.example.id/apply',
            'application_deadline' => now()->addMonth(),
            'status' => 'aktif',
        ]);

        $response = $this->actingAs($this->companyUser)
            ->delete(route('perusahaan.peluang.destroy', $opportunity->id));

        $response->assertRedirect(route('perusahaan.peluang.index'));
        $this->assertDatabaseMissing('opportunities', ['id' => $opportunity->id]);
    }

    /**
     * Mahasiswa tidak dapat mengakses halaman pengaturan perusahaan.
     */
    public function test_student_cannot_access_company_management_routes(): void
    {
        $student = User::where('email', 'mahasiswa@demo.magangnusa.id')->firstOrFail();

        $response = $this->actingAs($student)->get(route('perusahaan.profil.edit'));
        $response->assertStatus(403);

        $response2 = $this->actingAs($student)->get(route('perusahaan.peluang.index'));
        $response2->assertStatus(403);
    }
}
