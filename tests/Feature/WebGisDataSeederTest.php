<?php

namespace Tests\Feature;

use App\Models\FaskesRujukan;
use App\Models\KasusLeptospirosis;
use App\Models\TitikRawanBanjir;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebGisDataSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_loads_all_districts_for_each_surveillance_year(): void
    {
        $this->seed();

        $this->assertSame(105, KasusLeptospirosis::count());
        $this->assertSame(35, KasusLeptospirosis::where('tahun', 2024)->count());
        $this->assertSame(35, KasusLeptospirosis::where('tahun', 2025)->count());
        $this->assertSame(35, KasusLeptospirosis::where('tahun', 2026)->count());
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
    }

    public function test_database_seeder_loads_at_least_fifteen_referral_facilities_and_twelve_flood_points(): void
    {
        $this->seed();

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

    public function test_database_seeder_is_repeatable_without_duplicate_records(): void
    {
        $this->seed();
        $this->seed();

        $this->assertSame(105, KasusLeptospirosis::count());
        $this->assertSame(19, FaskesRujukan::count());
        $this->assertSame(12, TitikRawanBanjir::count());
    }
}
