<?php

namespace Tests\Feature;

use App\Models\KasusHivJateng;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HivJatengAnalysisControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withSession(['turnstile_verified' => true]);
    }

    public function test_analysis_page_lists_35_regions_and_compares_2024_to_2026(): void
    {
        $this->createYearlyRecords();

        $this->get('/analisis')
            ->assertOk()
            ->assertViewIs('hiv-jateng.analysis')
            ->assertSee('Perubahan 2024–2026 (%)')
            ->assertSee('Bandingkan 2 Kabupaten/Kota')
            ->assertSee('ODHIV Baru 2026')
            ->assertViewHas('rows', static function (array $rows): bool {
                $semarang = collect($rows)->firstWhere('kode_wilayah', '33.74');

                return count($rows) === 35
                    && $semarang['perubahan_2024_2026_persen'] === 100.0
                    && $semarang['tahun']['2026']['odhiv_baru'] === 20;
            });
    }

    public function test_analysis_search_filters_regions_and_csv_export_matches_the_filter(): void
    {
        $this->createYearlyRecords();

        $this->get('/analisis?q=Kota%20Semarang')
            ->assertOk()
            ->assertSee('Kota Semarang')
            ->assertViewHas('rows', static fn (array $rows): bool => count($rows) === 1);

        $response = $this->get(route('analisis.export', ['q' => 'Kota Semarang']))
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $lines = array_values(array_filter(explode("\n", trim($response->streamedContent()))));

        $this->assertSame([
            'kode_wilayah',
            'kab_kota',
            'odhiv_baru_2024',
            'odhiv_baru_2025',
            'perubahan_2024_2026_persen',
            'odhiv_baru_2026',
            'positivity_rate_2026',
        ], str_getcsv(ltrim($lines[0], "\xEF\xBB\xBF")));
        $this->assertSame(['33.74', 'Kota Semarang', '10', '15', '100', '20', '1.67'], str_getcsv($lines[1]));
        $this->assertCount(2, $lines);
    }

    public function test_region_list_filters_cities_and_detail_compares_against_2026_average_and_rank(): void
    {
        $this->createYearlyRecords();

        $this->get('/wilayah?jenis=kota')
            ->assertOk()
            ->assertViewHas('regions', static fn (array $regions): bool => count($regions) === 6)
            ->assertSee('Kota Semarang')
            ->assertDontSee('Kabupaten Semarang');

        $this->get('/wilayah?kode=33.74')
            ->assertOk()
            ->assertViewIs('hiv-jateng.regions')
            ->assertSee('Rata-rata per Wilayah 2026')
            ->assertSee('35,00')
            ->assertSee('2 dari 2')
            ->assertViewHas('detailRank', 2);
    }

    public function test_information_page_explains_indicators_methodology_and_service_flow(): void
    {
        $this->get('/informasi')
            ->assertOk()
            ->assertViewIs('hiv-jateng.informasi')
            ->assertSee('Jumlah Tes HIV')
            ->assertSee('ODHIV Baru')
            ->assertSee('Positivity Rate')
            ->assertSee('Dinas Kesehatan Provinsi Jawa Tengah')
            ->assertSee('VCT/PDP');
    }

    private function createYearlyRecords(): void
    {
        foreach ([
            ['33.74', 2024, 1000, 10, '1.00'],
            ['33.74', 2025, 1100, 15, '1.36'],
            ['33.74', 2026, 1200, 20, '1.67'],
            ['33.22', 2024, 1000, 30, '3.00'],
            ['33.22', 2025, 1200, 40, '3.33'],
            ['33.22', 2026, 1400, 50, '3.57'],
        ] as [$code, $year, $tests, $newOdhiv, $rate]) {
            KasusHivJateng::query()->create([
                'kode_wilayah' => $code,
                'kab_kota' => config('hiv_jateng.regions')[$code],
                'tahun' => $year,
                'periode' => "Tahunan {$year}",
                'jumlah_tes_hiv' => $tests,
                'odhiv_baru' => $newOdhiv,
                'positivity_rate' => $rate,
            ]);
        }
    }
}
