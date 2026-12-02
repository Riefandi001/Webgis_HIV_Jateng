<?php

namespace Tests\Feature;

use App\Models\FaskesRujukan;
use App\Models\KasusLeptospirosis;
use App\Models\TitikRawanBanjir;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PetaControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_displays_the_leptospirosis_surveillance_dashboard(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertViewIs('peta.index')
            ->assertSee('WebGIS Surveilans Kasus Leptospirosis')
            ->assertSee('Total Kasus Leptospirosis')
            ->assertSee('Cari kecamatan')
            ->assertSee('Poligon Kasus')
            ->assertSee('Zona Buffer Banjir/Rob')
            ->assertSee('Rekapitulasi per Kecamatan')
            ->assertSee('Total Keseluruhan')
            ->assertSee('Faskes Terdekat')
            ->assertSee('/api/data-peta?tahun=')
            ->assertSee('semarang_35_kecamatan.geojson')
            ->assertSee('L.latLngBounds([[-7.55, 110.20], [-6.90, 110.70]])', false)
            ->assertSee('maxBoundsViscosity: 1.0', false)
            ->assertSee('minZoom: 10', false)
            ->assertSee('feature.properties.kecamatan', false)
            ->assertSee('function normalizeDistrictName', false)
            ->assertSee("L.control.zoom({ position: 'topright' })", false)
            ->assertSee('setupMapSizeControl', false)
            ->assertSee('Dinas Kesehatan dan BPBD Kota/Kabupaten Semarang')
            ->assertDontSee('Login Admin')
            ->assertDontSee('Dashboard Admin');
    }

    public function test_api_returns_all_35_case_districts_matching_geojson_names_case_insensitively(): void
    {
        $this->seed();

        $response = $this->getJson('/api/data-peta?tahun=2026');

        $response->assertOk()
            ->assertJsonCount(35, 'kasus_per_kecamatan');

        $geoJson = json_decode(
            file_get_contents(public_path('geojson/semarang_35_kecamatan.geojson')),
            true,
            flags: JSON_THROW_ON_ERROR,
        );
        $expectedNames = collect($geoJson['features'])
            ->map(fn (array $feature): string => strtolower(trim($feature['properties']['kecamatan'])))
            ->sort()
            ->values()
            ->all();
        $actualNames = collect($response->json('kasus_per_kecamatan'))
            ->map(fn (array $district): string => strtolower(trim($district['nama_kecamatan'])))
            ->sort()
            ->values()
            ->all();

        $this->assertSame($expectedNames, $actualNames);
    }

    public function test_api_returns_cases_facilities_flood_points_and_year_summary(): void
    {
        KasusLeptospirosis::query()->create([
            'kode_kec' => '33.74.05',
            'nama_kecamatan' => 'Genuk',
            'kab_kota' => 'Kota Semarang',
            'tahun' => 2026,
            'jumlah_kasus' => 12,
            'jumlah_meninggal' => 2,
            'status_risiko_banjir' => 'Tinggi',
            'kepadatan_penduduk' => 4300,
        ]);
        KasusLeptospirosis::query()->create([
            'kode_kec' => '33.22.01',
            'nama_kecamatan' => 'Getasan',
            'kab_kota' => 'Kabupaten Semarang',
            'tahun' => 2026,
            'jumlah_kasus' => 8,
            'jumlah_meninggal' => 0,
            'status_risiko_banjir' => 'Rendah',
            'kepadatan_penduduk' => 700,
        ]);
        FaskesRujukan::query()->create([
            'nama_faskes' => 'RSUP Dr. Kariadi',
            'jenis' => 'RSUP',
            'kab_kota' => 'Kota Semarang',
            'kecamatan' => 'Semarang Selatan',
            'alamat' => 'Jl. Dr. Sutomo No. 16',
            'latitude' => -6.993459,
            'longitude' => 110.4089685,
            'layanan_leptospirosis' => ['IGD 24 Jam'],
        ]);
        TitikRawanBanjir::query()->create([
            'nama_lokasi' => 'Tambak Lorok',
            'kecamatan' => 'Semarang Utara',
            'kab_kota' => 'Kota Semarang',
            'jenis_genangan' => 'Banjir Rob',
            'latitude' => -6.9501056,
            'longitude' => 110.426974,
            'radius_risiko_meter' => 1500,
        ]);

        $response = $this->getJson('/api/data-peta?tahun=2026');

        $response->assertOk()
            ->assertJsonPath('tahun', 2026)
            ->assertJsonCount(2, 'kasus_per_kecamatan')
            ->assertJsonPath('kasus_per_kecamatan.0.nama_kecamatan', 'Getasan')
            ->assertJsonPath('kasus_per_kecamatan.1.status_risiko_banjir', 'Tinggi')
            ->assertJsonCount(1, 'faskes_rujukans')
            ->assertJsonPath('faskes_rujukans.0.layanan_leptospirosis.0', 'IGD 24 Jam')
            ->assertJsonCount(1, 'titik_rawan_banjirs')
            ->assertJsonPath('titik_rawan_banjirs.0.jenis_genangan', 'Banjir Rob')
            ->assertJsonPath('rekapitulasi.total_kasus', 20)
            ->assertJsonPath('rekapitulasi.total_meninggal', 2)
            ->assertJsonPath('rekapitulasi.cfr_persen', 10)
            ->assertJsonPath('rekapitulasi.total_kecamatan_risiko_tinggi', 1)
            ->assertJsonPath('rekapitulasi.total_faskes', 1)
            ->assertJsonPath('metadata.kasus', 'Data simulasi deterministik untuk demonstrasi, bukan laporan surveilans resmi.');
    }

    public function test_api_defaults_to_2026_when_no_year_is_provided(): void
    {
        KasusLeptospirosis::query()->create([
            'kode_kec' => '33.74.05',
            'nama_kecamatan' => 'Genuk',
            'kab_kota' => 'Kota Semarang',
            'tahun' => 2024,
            'jumlah_kasus' => 10,
            'jumlah_meninggal' => 0,
            'status_risiko_banjir' => 'Tinggi',
            'kepadatan_penduduk' => 4300,
        ]);
        KasusLeptospirosis::query()->create([
            'kode_kec' => '33.74.05',
            'nama_kecamatan' => 'Genuk',
            'kab_kota' => 'Kota Semarang',
            'tahun' => 2026,
            'jumlah_kasus' => 25,
            'jumlah_meninggal' => 1,
            'status_risiko_banjir' => 'Tinggi',
            'kepadatan_penduduk' => 4300,
        ]);

        $this->getJson('/api/data-peta')
            ->assertOk()
            ->assertJsonPath('tahun', 2026)
            ->assertJsonPath('rekapitulasi.total_kasus', 25);
    }

    public function test_api_returns_zero_cfr_when_no_cases_are_recorded(): void
    {
        $this->getJson('/api/data-peta?tahun=2024')
            ->assertOk()
            ->assertJsonPath('rekapitulasi.total_kasus', 0)
            ->assertJsonPath('rekapitulasi.total_meninggal', 0)
            ->assertJsonPath('rekapitulasi.cfr_persen', 0);
    }

    public function test_api_rejects_year_outside_supported_period(): void
    {
        $this->getJson('/api/data-peta?tahun=2023')
            ->assertUnprocessable()
            ->assertInvalid(['tahun']);
    }

    public function test_statistics_and_facility_pages_use_the_new_surveillance_domain(): void
    {
        FaskesRujukan::query()->create([
            'nama_faskes' => 'RSUP Dr. Kariadi',
            'jenis' => 'RSUP',
            'kab_kota' => 'Kota Semarang',
            'kecamatan' => 'Semarang Selatan',
            'alamat' => 'Jl. Dr. Sutomo No. 16',
            'latitude' => -6.993459,
            'longitude' => 110.4089685,
            'layanan_leptospirosis' => ['IGD 24 Jam'],
        ]);

        $this->get('/statistik')
            ->assertOk()
            ->assertSee('Tren kasus leptospirosis')
            ->assertSee('2024–2026');

        $this->get('/fasilitas')
            ->assertOk()
            ->assertSee('Faskes Rujukan Leptospirosis')
            ->assertSee('RSUP Dr. Kariadi')
            ->assertSee('IGD 24 Jam');
    }
}
