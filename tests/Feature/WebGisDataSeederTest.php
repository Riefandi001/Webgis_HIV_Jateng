<?php

namespace Tests\Feature;

use App\Models\FaskesRujukan;
use App\Models\KasusLeptospirosis;
use App\Models\TitikRawanBanjir;
use Database\Seeders\LegacyWebGisSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebGisDataSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_legacy_seeder_loads_all_districts_for_each_surveillance_year(): void
    {
        $this->seed(LegacyWebGisSeeder::class);

        $expectedNames = [
            'Ambarawa',
            'Bancak',
            'Bandungan',
            'Banyubiru',
            'Banyumanik',
            'Bawen',
            'Bergas',
            'Bringin',
            'Candisari',
            'Gajahmungkur',
            'Gayamsari',
            'Genuk',
            'Getasan',
            'Gunungpati',
            'Jambu',
            'Kaliwungu',
            'Mijen',
            'Ngaliyan',
            'Pabelan',
            'Pedurungan',
            'Pringapus',
            'Semarang Barat',
            'Semarang Selatan',
            'Semarang Tengah',
            'Semarang Timur',
            'Semarang Utara',
            'Sumowono',
            'Suruh',
            'Susukan',
            'Tembalang',
            'Tengaran',
            'Tugu',
            'Tuntang',
            'Ungaran Barat',
            'Ungaran Timur',
        ];
        $this->assertSame(105, KasusLeptospirosis::count());
        foreach ([2024, 2025, 2026] as $year) {
            $actualNames = KasusLeptospirosis::query()
                ->where('tahun', $year)
                ->orderBy('nama_kecamatan')
                ->pluck('nama_kecamatan')
                ->all();

            $this->assertSame($expectedNames, $actualNames);
        }

        $this->assertDatabaseHas('kasus_leptospirosis', [
            'kode_kec' => '33.74.05',
            'nama_kecamatan' => 'Genuk',
            'kab_kota' => 'Kota Semarang',
            'tahun' => 2026,
            'status_risiko_banjir' => 'Tinggi',
        ]);

        $geoJson = json_decode(
            file_get_contents(public_path('geojson/semarang_35_kecamatan.geojson')),
            true,
            flags: JSON_THROW_ON_ERROR,
        );
        $expectedDistricts = [];
        foreach ($geoJson['features'] as $feature) {
            $properties = $feature['properties'];
            $expectedDistricts[$properties['kode_kec']] = [
                'nama_kecamatan' => $properties['kecamatan'],
                'kab_kota' => $properties['kab_kota'] === 'Semarang' ? 'Kabupaten Semarang' : 'Kota Semarang',
            ];
        }

        $actualDistricts = KasusLeptospirosis::query()
            ->where('tahun', 2026)
            ->orderBy('kode_kec')
            ->get(['kode_kec', 'nama_kecamatan', 'kab_kota'])
            ->mapWithKeys(fn (KasusLeptospirosis $case): array => [
                $case->kode_kec => [
                    'nama_kecamatan' => $case->nama_kecamatan,
                    'kab_kota' => $case->kab_kota,
                ],
            ])
            ->all();
        ksort($expectedDistricts);
        ksort($actualDistricts);

        $this->assertSame($expectedDistricts, $actualDistricts);
        $this->assertDatabaseHas('kasus_leptospirosis', [
            'kode_kec' => '33.22.10',
            'nama_kecamatan' => 'Ambarawa',
            'kab_kota' => 'Kabupaten Semarang',
            'tahun' => 2024,
            'status_risiko_banjir' => 'Tinggi',
        ]);
        $this->assertSame(
            ['Rendah', 'Sedang', 'Tinggi'],
            KasusLeptospirosis::query()
                ->distinct()
                ->orderBy('status_risiko_banjir')
                ->pluck('status_risiko_banjir')
                ->all(),
        );
        $this->assertGreaterThan(
            1,
            KasusLeptospirosis::query()->distinct()->count('kepadatan_penduduk'),
        );
    }

    public function test_legacy_seeder_loads_referral_facilities_and_flood_points(): void
    {
        $this->seed(LegacyWebGisSeeder::class);

        $this->assertSame(19, FaskesRujukan::count());
        $this->assertSame(12, TitikRawanBanjir::count());
        $this->assertDatabaseHas('faskes_rujukans', [
            'nama_faskes' => 'RSUP Dr. Kariadi',
            'jenis' => 'RSUP',
        ]);
        $this->assertDatabaseHas('faskes_rujukans', [
            'nama_faskes' => 'RSUD KRMT Wongsonegoro',
            'jenis' => 'RSUD',
        ]);
        $this->assertDatabaseHas('faskes_rujukans', [
            'nama_faskes' => 'RSUD dr. Gondo Suwarno',
            'kab_kota' => 'Kabupaten Semarang',
        ]);
        $this->assertDatabaseHas('titik_rawan_banjirs', [
            'nama_lokasi' => 'Tambak Lorok, Tanjung Mas',
            'jenis_genangan' => 'Banjir Rob',
        ]);
    }

    public function test_legacy_seeder_is_repeatable_without_duplicate_records(): void
    {
        $this->seed(LegacyWebGisSeeder::class);
        $this->seed(LegacyWebGisSeeder::class);

        $this->assertSame(105, KasusLeptospirosis::count());
        $this->assertSame(19, FaskesRujukan::count());
        $this->assertSame(12, TitikRawanBanjir::count());
    }
}
