<?php

namespace Tests\Feature;

use App\Models\FasilitasPendukung;
use App\Models\Kecamatan;
use Database\Seeders\FasilitasPendukungSeeder;
use Database\Seeders\KecamatanSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebGisDataSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeders_create_three_years_of_consistent_kecamatan_data_and_facilities(): void
    {
        Kecamatan::factory()->create([
            'kode_kecamatan' => '327301',
            'nama_kecamatan' => 'Bandung Kulon',
            'tahun' => 2024,
        ]);
        FasilitasPendukung::factory()->create([
            'nama_fasilitas' => 'RSUD Kota Bandung',
        ]);
        Kecamatan::factory()->create([
            'kode_kecamatan' => '337410',
            'nama_kecamatan' => 'Tembalang',
            'tahun' => 2026,
        ]);
        FasilitasPendukung::factory()->create([
            'nama_fasilitas' => 'RSUD Simulasi Pedurungan',
        ]);

        $this->seed();
        $this->seed(KecamatanSeeder::class);
        $this->seed(FasilitasPendukungSeeder::class);

        $this->assertSame(57, Kecamatan::count());
        $this->assertSame(19, Kecamatan::where('tahun', 2024)->count());
        $this->assertSame(19, Kecamatan::where('tahun', 2025)->count());
        $this->assertSame(19, Kecamatan::where('tahun', 2026)->count());
        $this->assertSame(
            0,
            Kecamatan::query()
                ->whereRaw('jumlah_tunarungu != kategori_ringan + kategori_sedang + kategori_berat')
                ->count(),
        );
        $this->assertSame(
            0,
            Kecamatan::query()->whereBetween('kode_kecamatan', ['327301', '327330'])->count(),
        );
        $this->assertDatabaseMissing('kecamatans', [
            'kode_kecamatan' => '337410',
            'tahun' => 2026,
        ]);

        $this->assertSame(12, FasilitasPendukung::count());
        $this->assertDatabaseMissing('fasilitas_pendukungs', [
            'nama_fasilitas' => 'RSUD Kota Bandung',
        ]);
        $this->assertDatabaseMissing('fasilitas_pendukungs', [
            'nama_fasilitas' => 'RSUD Simulasi Pedurungan',
        ]);
        $this->assertSame(
            0,
            FasilitasPendukung::query()
                ->whereNotIn('jenis', ['Poli THT', 'RSUD', 'SLB-B', 'Layanan JBI'])
                ->count(),
        );

        $geoJson = json_decode(
            file_get_contents(public_path('geojson/kecamatan.geojson')),
            true,
            flags: JSON_THROW_ON_ERROR,
        );
        $geoJsonDistricts = [];
        foreach ($geoJson['features'] as $feature) {
            $geoJsonDistricts[$feature['properties']['kode_kec']] = $feature['properties']['kecamatan'];
        }

        $seededDistricts = Kecamatan::query()
            ->where('tahun', 2024)
            ->get(['kode_kecamatan', 'nama_kecamatan'])
            ->mapWithKeys(fn (Kecamatan $kecamatan): array => [
                $kecamatan->kode_kecamatan => $kecamatan->nama_kecamatan,
            ])
            ->all();
        ksort($geoJsonDistricts);
        ksort($seededDistricts);

        $this->assertSame($geoJsonDistricts, $seededDistricts);
        $outsideFacilities = FasilitasPendukung::query()
            ->get()
            ->filter(fn (FasilitasPendukung $fasilitas): bool => ! $this->geoJsonContainsPoint(
                $geoJson['features'],
                $fasilitas->longitude,
                $fasilitas->latitude,
            ));

        $this->assertSame(0, $outsideFacilities->count());
    }

    /**
     * @param  array<int, array<string, mixed>>  $features
     */
    private function geoJsonContainsPoint(array $features, float $longitude, float $latitude): bool
    {
        foreach ($features as $feature) {
            $geometry = $feature['geometry'];
            $polygons = $geometry['type'] === 'Polygon'
                ? [$geometry['coordinates']]
                : $geometry['coordinates'];

            foreach ($polygons as $polygon) {
                if (! $this->pointIsInRing($longitude, $latitude, $polygon[0])) {
                    continue;
                }

                foreach (array_slice($polygon, 1) as $hole) {
                    if ($this->pointIsInRing($longitude, $latitude, $hole)) {
                        continue 2;
                    }
                }

                return true;
            }
        }

        return false;
    }

    /**
     * @param  array<int, array{0: float, 1: float}>  $ring
     */
    private function pointIsInRing(float $longitude, float $latitude, array $ring): bool
    {
        $inside = false;
        $previousIndex = count($ring) - 1;

        foreach ($ring as $currentIndex => $position) {
            $previous = $ring[$previousIndex];
            $crossesLatitude = ($position[1] > $latitude) !== ($previous[1] > $latitude);

            if (
                $crossesLatitude
                && $longitude < ($previous[0] - $position[0]) * ($latitude - $position[1])
                    / ($previous[1] - $position[1]) + $position[0]
            ) {
                $inside = ! $inside;
            }

            $previousIndex = $currentIndex;
        }

        return $inside;
    }
}
