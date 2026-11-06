<?php

namespace Tests\Feature;

use App\Livewire\OpportunityCatalog;
use App\Models\Opportunity;
use App\Models\User;
use Database\Seeders\MagangNusaDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class OpportunityCatalogTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(MagangNusaDemoSeeder::class);
    }

    /**
     * Halaman katalog dapat dibuka oleh publik dan memuat daftar lowongan.
     */
    public function test_catalog_page_is_accessible_and_lists_opportunities(): void
    {
        $response = $this->get('/peluang');

        $response->assertStatus(200);
        $response->assertSee('Peluang Magang Terverifikasi');
        $response->assertSee('Junior Backend Developer');
        $response->assertSee('PT Teknologi Nusantara Solusi');
    }

    /**
     * Komponen Livewire Katalog dapat mencari peluang berdasarkan kata kunci.
     */
    public function test_catalog_livewire_component_filters_by_search(): void
    {
        Livewire::test(OpportunityCatalog::class)
            ->set('search', 'Laravel')
            ->assertSee('Junior Backend Developer (PHP & Laravel)')
            ->assertDontSee('System Analyst & Business Process Intern');

        Livewire::test(OpportunityCatalog::class)
            ->set('search', 'BPMN')
            ->assertSee('System Analyst & Business Process Intern')
            ->assertDontSee('Junior Backend Developer');
    }

    /**
     * Komponen Livewire Katalog dapat memfilter berdasarkan mode kerja.
     */
    public function test_catalog_livewire_component_filters_by_work_mode(): void
    {
        Livewire::test(OpportunityCatalog::class)
            ->set('workMode', 'wfh')
            ->assertSee('Data Analyst & Business Intelligence Intern')
            ->assertDontSee('System Analyst & Business Process Intern');
    }

    /**
     * Katalog publik Livewire TIDAK MENAMPILKAN lowongan yang telah ditutup atau kadaluarsa.
     */
    public function test_catalog_livewire_component_does_not_display_closed_or_expired_opportunities(): void
    {
        Livewire::test(OpportunityCatalog::class)
            ->assertDontSee('Fullstack Web Developer Intern (Batch 1 Selesai)')
            ->assertDontSee('Telah Berakhir');
    }

    /**
     * Halaman detail peluang menampilkan seluruh informasi, status terpisah, dan syarat perusahaan.
     */
    public function test_opportunity_detail_page_displays_all_required_information(): void
    {
        $opportunity = Opportunity::where('slug', 'junior-backend-developer-laravel-2026')->firstOrFail();

        $response = $this->get('/peluang/' . $opportunity->id);

        $response->assertStatus(200);
        $response->assertSee($opportunity->title);
        $response->assertSee('Status Kerjasama: Mitra Terverifikasi Kampus');
        $response->assertSee('Lowongan Aktif');
        $response->assertSee('Kemampuan Dasar PHP & OOP');
        $response->assertSee('Wajib');
        $response->assertSee('Buka Kanal Lamaran Resmi');
        $response->assertSee($opportunity->official_application_url);
        $response->assertSee('Surat Kerja Sama Kemitraan FST UIN Suska');
    }

    /**
     * Halaman detail menampilkan profil mahasiswa jika diakses dalam keadaan login sebagai mahasiswa.
     */
    public function test_opportunity_detail_shows_student_profile_when_authenticated(): void
    {
        $mahasiswa = User::where('email', 'mahasiswa@demo.magangnusa.id')->firstOrFail();
        $opportunity = Opportunity::firstOrFail();

        $response = $this->actingAs($mahasiswa)->get('/peluang/' . $opportunity->id);

        $response->assertStatus(200);
        $response->assertSee('Profil Anda:');
        $response->assertSee('Fulan Mahasiswa');
        $response->assertSee('12250110001');
    }

    /**
     * Peluang yang terbuka untuk semua jurusan memiliki badge inklusif dan muncul di filter jurusan apapun.
     */
    public function test_opportunity_open_to_all_majors_is_accessible_and_filterable(): void
    {
        $opportunity = Opportunity::where('slug', 'product-operations-growth-intern-2026')->firstOrFail();
        $this->assertTrue($opportunity->is_all_majors);

        // Akses halaman detail publik
        $response = $this->get('/peluang/' . $opportunity->id);
        $response->assertStatus(200);
        $response->assertSee('Terbuka untuk Semua Jurusan (Nasional)');

        // Akses via katalog livewire
        Livewire::test(OpportunityCatalog::class)
            ->assertSee('Product Operations & Digital Growth Intern')
            ->assertSee('Terbuka Semua Jurusan');
    }

    /**
     * Mode tampilan Peta GIS Leaflet dapat diaktifkan dan memuat data koordinat geospasial sebaran magang.
     */
    public function test_catalog_leaflet_map_view_mode_renders_map_container_and_geospatial_data(): void
    {
        Livewire::test(OpportunityCatalog::class)
            ->call('setViewMode', 'map')
            ->assertSet('viewMode', 'map')
            ->assertSee('Peta Sebaran Geospasial Magang Nasional')
            ->assertSee('gis-catalog-leaflet-map');
    }

    /**
     * Halaman rincian lowongan menampilkan peta mini Leaflet jika lowongan memiliki koordinat latitude & longitude.
     */
    public function test_opportunity_detail_page_shows_gis_leaflet_map_when_coordinates_present(): void
    {
        $opportunity = Opportunity::where('slug', 'junior-backend-developer-laravel-2026')->firstOrFail();
        $this->assertNotNull($opportunity->latitude);
        $this->assertNotNull($opportunity->longitude);

        $response = $this->get('/peluang/' . $opportunity->id);
        $response->assertStatus(200);
        $response->assertSee('Lokasi Penugasan (Peta GIS)');
        $response->assertSee('detail-leaflet-map');
        $response->assertSee('Petunjuk Arah');
    }
}
