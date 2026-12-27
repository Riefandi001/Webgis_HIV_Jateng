<?php

namespace Tests\Feature;

use App\Models\KasusHivJateng;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HivJatengControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withSession(['turnstile_verified' => true]);
    }

    public function test_public_dashboard_renders_yearly_statistics_and_jawa_tengah_map(): void
    {
        $this->createRecord('33.74', 'Kota Semarang', 2026, 1200, 24, '2.00');
        $this->createRecord('33.22', 'Kabupaten Semarang', 2026, 800, 8, '1.00');
        $this->createRecord('33.74', 'Kota Semarang', 2024, 500, 5, '1.00');

        $this->get('/')
            ->assertOk()
            ->assertViewIs('hiv-jateng.index')
            ->assertSee('WebGIS Pemetaan Penyebaran HIV')
            ->assertSee('Total Di Tes HIV')
            ->assertSee('2.000')
            ->assertSee('Total ODHIV Baru')
            ->assertSee('32')
            ->assertSee('Positivity Rate Rata-rata')
            ->assertSee('Wilayah Kasus Tertinggi')
            ->assertSee('Kota Semarang')
            ->assertSee('Rekapitulasi 35 Kabupaten/Kota')
            ->assertSee('Total Jawa Tengah')
            ->assertSee('Unduh Data CSV')
            ->assertSee('Unduh Data Excel (.xls)')
            ->assertSee('Dinas Kesehatan Provinsi Jawa Tengah')
            ->assertSee('Peta Surveilans')
            ->assertSee('Analisis & Perbandingan', false)
            ->assertSee('Profil 35 Wilayah')
            ->assertSee('Informasi Surveilans')
            ->assertSee('Perbandingan Data Antar Tahun (2024–2026)')
            ->assertSee('annual-comparison-chart', false)
            ->assertSee('top-regions-chart', false)
            ->assertSee('data-geojson-url="/geojson/jateng_35_kabkota.geojson"', false)
            ->assertSee('data-api-url="/api/hiv-jateng?tahun=2026"', false)
            ->assertSee('const mapBounds = L.latLngBounds([[-8.35, 108.50], [-6.35, 111.75]])', false)
            ->assertSee('maxBounds: mapBounds', false)
            ->assertSee('maxBoundsViscosity: 1.0', false)
            ->assertSee('minZoom: 8', false)
            ->assertSee("L.control.zoom({ position: 'topright' })", false)
            ->assertSee('#fef08a', false)
            ->assertSee('#fdba74', false)
            ->assertSee('#f97316', false)
            ->assertSee('#dc2626', false)
            ->assertSee('#7f1d1d', false)
            ->assertSee('#cbd5e1', false)
            ->assertSee("color: '#1e293b'", false)
            ->assertSee('weight: 1.5', false)
            ->assertSee('weight: 3', false)
            ->assertSee('Lihat Tren Wilayah');
    }

    public function test_api_filters_years_and_aggregates_all_years_by_region(): void
    {
        $this->createRecord('33.74', 'Kota Semarang', 2024, 500, 5, '1.00');
        $this->createRecord('33.74', 'Kota Semarang', 2025, 600, 12, '2.00');
        $this->createRecord('33.22', 'Kabupaten Semarang', 2025, 400, 4, '1.00');

        $this->getJson('/api/hiv-jateng?tahun=2025')
            ->assertOk()
            ->assertJsonPath('tahun', 2025)
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('summary.total_tes_hiv', 1000)
            ->assertJsonPath('summary.total_odhiv_baru', 16);

        $this->getJson('/api/hiv-jateng?tahun=semua')
            ->assertOk()
            ->assertJsonPath('tahun', 'semua')
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.1.kode_wilayah', '33.74')
            ->assertJsonPath('data.1.jumlah_tes_hiv', 1100)
            ->assertJsonPath('data.1.odhiv_baru', 17)
            ->assertJsonPath('summary.total_tes_hiv', 1500)
            ->assertJsonPath('summary.total_odhiv_baru', 21);
    }

    public function test_dashboard_aggregates_statistics_when_all_years_are_selected(): void
    {
        $this->createRecord('33.74', 'Kota Semarang', 2024, 500, 5, '1.00');
        $this->createRecord('33.74', 'Kota Semarang', 2026, 1200, 24, '2.00');

        $this->get('/?tahun=semua')
            ->assertOk()
            ->assertSee('<option value="semua" selected>Semua Tahun</option>', false)
            ->assertSee('Akumulasi 2024–2026')
            ->assertSee('1.700')
            ->assertSee('29')
            ->assertSee('Total Jawa Tengah');
    }

    public function test_api_returns_unprocessable_entity_for_unsupported_year(): void
    {
        $this->getJson('/api/hiv-jateng?tahun=2023')
            ->assertUnprocessable()
            ->assertInvalid(['tahun']);
    }

    public function test_api_keeps_similar_city_and_county_names_distinct_by_region_code(): void
    {
        $this->createRecord('33.22', 'Kota Semarang', 2026, 800, 8, '1.00');
        $this->createRecord('33.74', 'Kabupaten Semarang', 2026, 1200, 24, '2.00');

        $regions = collect($this->getJson('/api/hiv-jateng?tahun=2026')
            ->assertOk()
            ->json('data'))
            ->keyBy('kode_wilayah');

        $this->assertSame('Kabupaten Semarang', $regions->get('33.22')['kab_kota']);
        $this->assertSame('Kota Semarang', $regions->get('33.74')['kab_kota']);
    }

    public function test_csv_download_contains_only_the_selected_year(): void
    {
        $this->createRecord('33.74', 'Kota Semarang', 2024, 500, 5, '1.00');
        $this->createRecord('33.74', 'Kota Semarang', 2026, 1200, 24, '2.00');

        $response = $this->get('/unduh/hiv-jateng.csv?tahun=2026')
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');

        $content = $response->streamedContent();

        $lines = array_values(array_filter(explode("\n", trim($content))));
        $header = str_getcsv(ltrim($lines[0], "\xEF\xBB\xBF"));
        $record = str_getcsv($lines[1]);

        $this->assertSame([
            'Kode Wilayah',
            'Kabupaten/Kota',
            'Tahun',
            'Periode',
            'Jumlah Tes HIV',
            'ODHIV Baru',
            'Positivity Rate (%)',
        ], $header);
        $this->assertSame(['33.74', 'Kota Semarang', '2026', 'Tahunan', '1200', '24', '2.00'], $record);
        $this->assertCount(2, $lines);
    }

    public function test_excel_download_returns_an_excel_table_for_the_selected_year(): void
    {
        $this->createRecord('33.74', 'Kota Semarang', 2024, 500, 5, '1.00');
        $this->createRecord('33.74', 'Kota Semarang', 2026, 1200, 24, '2.00');

        $response = $this->get('/unduh/hiv-jateng.xls?tahun=2024')
            ->assertOk()
            ->assertHeader('content-type', 'application/vnd.ms-excel; charset=UTF-8');

        $content = $response->streamedContent();

        $this->assertStringContainsString('<table>', $content);
        $this->assertStringContainsString('<td>2024</td>', $content);
        $this->assertStringContainsString('<td>500</td>', $content);
        $this->assertStringNotContainsString('<td>2026</td>', $content);
    }

    private function createRecord(
        string $code,
        string $region,
        int $year,
        int $tests,
        int $newOdhiv,
        string $positivityRate,
    ): KasusHivJateng {
        return KasusHivJateng::query()->create([
            'kode_wilayah' => $code,
            'kab_kota' => $region,
            'tahun' => $year,
            'periode' => 'Tahunan',
            'jumlah_tes_hiv' => $tests,
            'odhiv_baru' => $newOdhiv,
            'positivity_rate' => $positivityRate,
        ]);
    }
}
