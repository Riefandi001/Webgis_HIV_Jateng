<?php

namespace Tests\Feature;

use App\Models\FasilitasPendukung;
use App\Models\Kecamatan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PetaControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_displays_the_map(): void
    {
        $response = $this->get('/');

        $response->assertOk()
            ->assertViewIs('peta.index')
            ->assertSee('Peta WebGIS Penyandang Tunarungu')
            ->assertSee('Kabupaten Semarang')
            ->assertSee('/geojson/kecamatan.geojson')
            ->assertSee('/api/data-peta?tahun=')
            ->assertSee('feature.properties.kecamatan')
            ->assertSee('setView([-7.25, 110.42], 11)')
            ->assertSee('tahun-filter')
            ->assertSee('jenis-filter')
            ->assertSee('district-search')
            ->assertSee('nearest-facility-button')
            ->assertSee('Total Akhir')
            ->assertSee('choropleth-map-legend')
            ->assertSee('Kontras tinggi')
            ->assertSee('increase-font');
    }

    public function test_statistics_and_facility_directory_are_public_pages(): void
    {
        FasilitasPendukung::factory()->create([
            'nama_fasilitas' => 'RSUD dr. Gondo Suwarno Ungaran',
            'jenis' => 'RSUD',
            'latitude' => -7.1387304,
            'longitude' => 110.4055899,
        ]);

        $this->get('/statistik')
            ->assertOk()
            ->assertSee('Dashboard Statistik')
            ->assertSee('trend-chart')
            ->assertSee('district-chart')
            ->assertSee('communication-chart');

        $this->get('/fasilitas')
            ->assertOk()
            ->assertSee('Direktori Fasilitas Pendukung')
            ->assertSee('RSUD dr. Gondo Suwarno Ungaran')
            ->assertSee('Buka Rute Google Maps')
            ->assertSee('facility-search')
            ->assertSee('facility-type');
    }

    public function test_api_returns_statistics_for_the_requested_year_and_facility_coordinates(): void
    {
        Kecamatan::factory()->create([
            'kode_kecamatan' => '33.22.01',
            'nama_kecamatan' => 'Getasan',
            'tahun' => 2024,
            'jumlah_tunarungu' => 12,
            'kategori_ringan' => 6,
            'kategori_sedang' => 4,
            'kategori_berat' => 2,
            'pengguna_abd' => 3,
            'pengguna_bisindo' => 8,
        ]);

        Kecamatan::factory()->create([
            'kode_kecamatan' => '33.22.01',
            'nama_kecamatan' => 'Getasan',
            'tahun' => 2026,
            'jumlah_tunarungu' => 20,
            'kategori_ringan' => 10,
            'kategori_sedang' => 6,
            'kategori_berat' => 4,
            'pengguna_abd' => 7,
            'pengguna_bisindo' => 12,
        ]);

        FasilitasPendukung::factory()->create([
            'nama_fasilitas' => 'RSUD dr. Gondo Suwarno Ungaran',
            'jenis' => 'RSUD',
            'latitude' => -7.1389,
            'longitude' => 110.4055,
        ]);

        $response = $this->getJson('/api/data-peta?tahun=2026');

        $response->assertOk()
            ->assertJsonPath('tahun', 2026)
            ->assertJsonCount(1, 'kecamatans')
            ->assertJsonPath('kecamatans.0.nama_kecamatan', 'Getasan')
            ->assertJsonCount(1, 'fasilitas_pendukung')
            ->assertJsonPath('fasilitas_pendukung.0.nama_fasilitas', 'RSUD dr. Gondo Suwarno Ungaran')
            ->assertJsonPath('fasilitas_pendukung.0.latitude', -7.1389)
            ->assertJsonPath('fasilitas_pendukung.0.longitude', 110.4055)
            ->assertJsonPath('rekapitulasi.total_tunarungu', 20)
            ->assertJsonPath('rekapitulasi.total_ringan', 10)
            ->assertJsonPath('rekapitulasi.total_sedang', 6)
            ->assertJsonPath('rekapitulasi.total_berat', 4)
            ->assertJsonPath('rekapitulasi.total_abd', 7)
            ->assertJsonPath('rekapitulasi.total_bisindo', 12)
            ->assertJsonPath('rekapitulasi.total_fasilitas', 1)
            ->assertJsonPath('summary.total_tunarungu', 20)
            ->assertJsonPath('summary.total_fasilitas', 1);
    }

    public function test_api_defaults_to_2026_when_no_year_is_provided(): void
    {
        Kecamatan::factory()->create([
            'kode_kecamatan' => '33.22.01',
            'nama_kecamatan' => 'Getasan',
            'tahun' => 2024,
            'jumlah_tunarungu' => 10,
        ]);
        Kecamatan::factory()->create([
            'kode_kecamatan' => '33.22.01',
            'nama_kecamatan' => 'Getasan',
            'tahun' => 2026,
            'jumlah_tunarungu' => 25,
        ]);

        $response = $this->getJson('/api/data-peta');

        $response->assertOk()
            ->assertJsonPath('tahun', 2026)
            ->assertJsonPath('rekapitulasi.total_tunarungu', 25);
    }

    public function test_api_rejects_year_outside_supported_period_with_validation_error(): void
    {
        $response = $this->getJson('/api/data-peta?tahun=2023');

        $response->assertUnprocessable()
            ->assertInvalid(['tahun']);
    }
}
