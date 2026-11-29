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
            ->assertSee('Peta WebGIS Penyandang Tunarungu');
    }

    public function test_api_returns_statistics_for_the_requested_year_and_facility_coordinates(): void
    {
        Kecamatan::factory()->create([
            'kode_kecamatan' => '327301',
            'nama_kecamatan' => 'Bandung Kulon',
            'tahun' => 2024,
        ]);

        Kecamatan::factory()->create([
            'kode_kecamatan' => '327301',
            'nama_kecamatan' => 'Bandung Kulon',
            'tahun' => 2026,
        ]);

        FasilitasPendukung::factory()->create([
            'nama_fasilitas' => 'RSUD Simulasi',
            'jenis' => 'RSUD',
            'latitude' => -6.9155,
            'longitude' => 107.7042,
        ]);

        $response = $this->getJson('/api/data-peta?tahun=2026');

        $response->assertOk()
            ->assertJsonPath('tahun', 2026)
            ->assertJsonCount(1, 'kecamatans')
            ->assertJsonPath('kecamatans.0.nama_kecamatan', 'Bandung Kulon')
            ->assertJsonCount(1, 'fasilitas_pendukung')
            ->assertJsonPath('fasilitas_pendukung.0.nama_fasilitas', 'RSUD Simulasi')
            ->assertJsonPath('fasilitas_pendukung.0.latitude', -6.9155)
            ->assertJsonPath('fasilitas_pendukung.0.longitude', 107.7042);
    }

    public function test_api_rejects_year_outside_supported_period_with_validation_error(): void
    {
        $response = $this->getJson('/api/data-peta?tahun=2023');

        $response->assertUnprocessable()
            ->assertInvalid(['tahun']);
    }
}
