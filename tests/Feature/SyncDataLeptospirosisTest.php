<?php

namespace Tests\Feature;

use App\Models\KasusLeptospirosis;
use Database\Seeders\KasusLeptospirosisSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SyncDataLeptospirosisTest extends TestCase
{
    use RefreshDatabase;

    public function test_sync_command_fails_without_a_configured_external_source(): void
    {
        config(['services.leptospirosis.external_csv_url' => null]);
        Http::preventStrayRequests();

        $this->artisan('leptospirosis:sync')
            ->assertFailed();

        Http::assertNothingSent();
    }

    public function test_sync_command_imports_csv_and_caches_weather_and_last_sync(): void
    {
        $this->seed(KasusLeptospirosisSeeder::class);
        $this->fakeSyncRequests(
            "kode_kec,tahun,jumlah_kasus,jumlah_meninggal,status_risiko_banjir\n"
                ."33.74.05,2026,18,1,Tinggi\n",
        );

        $this->artisan('leptospirosis:sync')
            ->assertSuccessful();

        $this->assertDatabaseHas('kasus_leptospirosis', [
            'kode_kec' => '33.74.05',
            'nama_kecamatan' => 'Genuk',
            'kab_kota' => 'Kota Semarang',
            'tahun' => '2026',
            'jumlah_kasus' => 18,
            'jumlah_meninggal' => 1,
            'status_risiko_banjir' => 'Tinggi',
        ]);
        $this->assertSame(
            'Tinggi',
            Cache::get(config('services.leptospirosis.cache_keys.weather_alert'))['level'],
        );
        $this->assertSame(
            62.5,
            Cache::get(config('services.leptospirosis.cache_keys.weather_alert'))['max_rainfall_mm'],
        );
        $this->assertNotNull(Cache::get(config('services.leptospirosis.cache_keys.last_synced_at')));

        Http::assertSentCount(2);
        Http::assertSent(fn (Request $request): bool => str_contains($request->url(), 'api.bmkg.go.id')
            && str_contains($request->url(), 'adm4=33.74.01.1001'));
    }

    public function test_sync_command_imports_ckan_json_records(): void
    {
        $this->seed(KasusLeptospirosisSeeder::class);
        $this->fakeSyncRequests(json_encode([
            'success' => true,
            'result' => [
                'records' => [
                    [
                        'kode_kec' => '33.74.05',
                        'tahun' => 2025,
                        'jumlah_kasus' => 15,
                        'jumlah_meninggal' => 1,
                        'status_risiko_banjir' => 'Sedang',
                    ],
                ],
            ],
        ], JSON_THROW_ON_ERROR), 'https://data.example.test/api/3/action/datastore_search?resource_id=demo');

        $this->artisan('leptospirosis:sync')
            ->assertSuccessful();

        $this->assertDatabaseHas('kasus_leptospirosis', [
            'kode_kec' => '33.74.05',
            'tahun' => '2025',
            'jumlah_kasus' => 15,
            'jumlah_meninggal' => 1,
            'status_risiko_banjir' => 'Sedang',
        ]);
        Http::assertSent(fn (Request $request): bool => str_contains($request->url(), 'limit=10000'));
    }

    public function test_sync_command_rejects_out_of_range_year_without_partial_case_updates(): void
    {
        $this->seed(KasusLeptospirosisSeeder::class);
        $this->fakeSyncRequests(
            "kode_kec,tahun,jumlah_kasus,jumlah_meninggal,status_risiko_banjir\n"
                ."33.74.05,2024,99,2,Tinggi\n"
                ."33.74.05,2023,10,0,Rendah\n",
        );

        $this->artisan('leptospirosis:sync')
            ->assertFailed();

        $this->assertSame(105, KasusLeptospirosis::query()->count());
        $this->assertDatabaseHas('kasus_leptospirosis', [
            'kode_kec' => '33.74.05',
            'tahun' => '2024',
            'jumlah_kasus' => 14,
        ]);
        $this->assertNull(Cache::get(config('services.leptospirosis.cache_keys.last_synced_at')));
    }

    private function fakeSyncRequests(
        string $caseResponse,
        string $externalUrl = 'https://data.example.test/cases.csv',
    ): void {
        config([
            'services.leptospirosis.external_csv_url' => $externalUrl,
            'services.leptospirosis.bmkg.adm4_codes' => ['33.74.01.1001'],
        ]);

        Cache::forget(config('services.leptospirosis.cache_keys.last_synced_at'));
        Cache::forget(config('services.leptospirosis.cache_keys.weather_alert'));
        Http::preventStrayRequests();
        Http::fake([
            'api.bmkg.go.id/publik/prakiraan-cuaca*' => Http::response([
                'lokasi' => ['kotkab' => 'Kota Semarang'],
                'data' => [
                    [
                        'cuaca' => [
                            [
                                ['weather' => 63, 'weather_desc' => 'Hujan Lebat', 'tp' => 62.5],
                                ['weather' => 2, 'weather_desc' => 'Cerah Berawan', 'tp' => 0],
                            ],
                        ],
                    ],
                ],
            ]),
            'data.example.test/*' => Http::response($caseResponse),
        ]);
    }
}
