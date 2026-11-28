<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\MagangNusaDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndRoleAccessTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(MagangNusaDemoSeeder::class);
    }

    /**
     * Halaman beranda publik dapat diakses tanpa autentikasi.
     */
    public function test_home_page_is_accessible_publicly(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('MAGANG');
        $response->assertSee('NUSA');
        $response->assertSee('Cek status dan syarat magang');
    }

    /**
     * Halaman login dapat diakses dan memuat kartu akun demo sintetis.
     */
    public function test_login_page_renders_with_demo_cards(): void
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
        $response->assertSee('mahasiswa@demo.magangnusa.id');
        $response->assertSee('adminprodi@demo.magangnusa.id');
        $response->assertSee('perusahaan@demo.magangnusa.id');
        $response->assertSee('admin@demo.magangnusa.id');
    }

    /**
     * Pengguna belum login diarahkan ke /login saat membuka rute terproteksi.
     */
    public function test_unauthenticated_users_are_redirected_to_login(): void
    {
        $this->get('/mahasiswa/dashboard')->assertRedirect('/login');
        $this->get('/admin-prodi/dashboard')->assertRedirect('/login');
        $this->get('/perusahaan/dashboard')->assertRedirect('/login');
        $this->get('/admin-sistem/dashboard')->assertRedirect('/login');
    }

    /**
     * Mahasiswa dapat membuka dashboard mahasiswa dan diblokir (403) dari dashboard peran lain.
     */
    public function test_mahasiswa_can_access_own_dashboard_and_is_blocked_from_other_roles(): void
    {
        $mahasiswa = User::where('email', 'mahasiswa@demo.magangnusa.id')->firstOrFail();

        $this->actingAs($mahasiswa)
            ->get('/mahasiswa/dashboard')
            ->assertStatus(200)
            ->assertSee('Fulan Mahasiswa')
            ->assertSee('12250110001');

        $this->actingAs($mahasiswa)
            ->get('/admin-prodi/dashboard')
            ->assertStatus(403);

        $this->actingAs($mahasiswa)
            ->get('/perusahaan/dashboard')
            ->assertStatus(403);

        $this->actingAs($mahasiswa)
            ->get('/admin-sistem/dashboard')
            ->assertStatus(403);
    }

    /**
     * Admin Prodi dapat membuka dashboard admin prodi dan diblokir dari dashboard lain.
     */
    public function test_admin_prodi_can_access_own_dashboard_and_is_blocked_from_others(): void
    {
        $adminProdi = User::where('email', 'adminprodi@demo.magangnusa.id')->firstOrFail();

        $this->actingAs($adminProdi)
            ->get('/admin-prodi/dashboard')
            ->assertStatus(200)
            ->assertSee('Dr. Ahmad Pengelola, M.Kom')
            ->assertSee('Sistem Informasi (S1)');

        $this->actingAs($adminProdi)
            ->get('/mahasiswa/dashboard')
            ->assertStatus(403);

        $this->actingAs($adminProdi)
            ->get('/perusahaan/dashboard')
            ->assertStatus(403);
    }

    /**
     * Admin Perusahaan dapat membuka dashboard perusahaan dan diblokir dari dashboard lain.
     */
    public function test_perusahaan_can_access_own_dashboard_and_is_blocked_from_others(): void
    {
        $perusahaan = User::where('email', 'perusahaan@demo.magangnusa.id')->firstOrFail();

        $this->actingAs($perusahaan)
            ->get('/perusahaan/dashboard')
            ->assertStatus(200)
            ->assertSee('PT Teknologi Nusantara Solusi');

        $this->actingAs($perusahaan)
            ->get('/admin-prodi/dashboard')
            ->assertStatus(403);

        $this->actingAs($perusahaan)
            ->get('/mahasiswa/dashboard')
            ->assertStatus(403);
    }

    /**
     * Admin Sistem dapat membuka dashboard admin sistem.
     */
    public function test_admin_sistem_can_access_own_dashboard(): void
    {
        $adminSistem = User::where('email', 'admin@demo.magangnusa.id')->firstOrFail();

        $this->actingAs($adminSistem)
            ->get('/admin-sistem/dashboard')
            ->assertStatus(200)
            ->assertSee('Platform-Wide Governance');
    }

    /**
     * Fitur demo login 1-klik berfungsi dan mengarahkan ke dashboard yang tepat.
     */
    public function test_demo_login_redirects_to_correct_dashboard(): void
    {
        $this->get('/demo-login/mahasiswa')->assertRedirect('/mahasiswa/dashboard');
        $this->assertAuthenticated();

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();

        $this->get('/demo-login/admin_prodi')->assertRedirect('/admin-prodi/dashboard');
        $this->assertAuthenticated();

        $this->post('/logout')->assertRedirect('/login');

        $this->get('/demo-login/perusahaan')->assertRedirect('/perusahaan/dashboard');
        $this->assertAuthenticated();

        $this->post('/logout')->assertRedirect('/login');

        $this->get('/demo-login/admin_sistem')->assertRedirect('/admin-sistem/dashboard');
        $this->assertAuthenticated();
    }

    /**
     * Pengguna yang sudah login dapat langsung berpindah peran melalui Demo Switcher tanpa harus logout manual.
     */
    public function test_authenticated_user_can_switch_roles_directly_via_demo_login_without_logout(): void
    {
        $this->get('/demo-login/mahasiswa')->assertRedirect('/mahasiswa/dashboard');
        $this->assertEquals(User::ROLE_MAHASISWA, auth()->user()->role);

        // Langsung klik ganti peran ke perusahaan saat masih login mahasiswa
        $this->get('/demo-login/perusahaan')->assertRedirect('/perusahaan/dashboard');
        $this->assertEquals(User::ROLE_PERUSAHAAN, auth()->user()->role);

        // Langsung klik ganti peran ke admin_prodi tanpa logout
        $this->get('/demo-login/admin_prodi')->assertRedirect('/admin-prodi/dashboard');
        $this->assertEquals(User::ROLE_ADMIN_PRODI, auth()->user()->role);
    }
}
