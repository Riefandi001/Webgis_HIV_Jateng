<?php

namespace Database\Seeders;

use App\Models\Kecamatan;
use Illuminate\Database\Seeder;
use RuntimeException;

class KecamatanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $geoJsonPath = public_path('geojson/kecamatan.geojson');

        if (! is_file($geoJsonPath)) {
            throw new RuntimeException('GeoJSON kecamatan tidak ditemukan: '.$geoJsonPath);
        }

        $geoJsonContents = file_get_contents($geoJsonPath);

        if ($geoJsonContents === false) {
            throw new RuntimeException('GeoJSON kecamatan tidak dapat dibaca: '.$geoJsonPath);
        }

        $geoJson = json_decode($geoJsonContents, true, flags: JSON_THROW_ON_ERROR);

        if (! is_array($geoJson)) {
            throw new RuntimeException('GeoJSON kecamatan harus berisi object FeatureCollection.');
        }

        $features = $geoJson['features'] ?? null;

        if (! is_array($features) || count($features) !== 19) {
            throw new RuntimeException('GeoJSON harus memuat tepat 19 fitur kecamatan.');
        }

        $kecamatans = array_map(function (array $feature): array {
            $kode = trim((string) ($feature['properties']['kode_kec'] ?? ''));
            $nama = trim((string) ($feature['properties']['kecamatan'] ?? ''));

            if ($kode === '' || $nama === '') {
                throw new RuntimeException('Setiap fitur GeoJSON harus memiliki kode_kec dan kecamatan.');
            }

            return ['kode' => $kode, 'nama' => $nama];
        }, $features);

        $codes = array_column($kecamatans, 'kode');
        Kecamatan::query()
            ->whereIn('tahun', [2024, 2025, 2026])
            ->whereNotIn('kode_kecamatan', $codes)
            ->delete();

        foreach ($kecamatans as $kecamatan) {
            $jumlahDasar = 45 + (hexdec(substr(sha1($kecamatan['kode']), 0, 6)) % 91);

            foreach ([2024 => 1.0, 2025 => 1.05, 2026 => 1.1] as $tahun => $faktor) {
                $jumlahTunarungu = (int) round($jumlahDasar * $faktor);
                $kategoriRingan = (int) round($jumlahTunarungu * 0.5);
                $kategoriSedang = (int) round($jumlahTunarungu * 0.3);

                Kecamatan::updateOrCreate(
                    [
                        'kode_kecamatan' => $kecamatan['kode'],
                        'tahun' => $tahun,
                    ],
                    [
                        'nama_kecamatan' => $kecamatan['nama'],
                        'jumlah_tunarungu' => $jumlahTunarungu,
                        'kategori_ringan' => $kategoriRingan,
                        'kategori_sedang' => $kategoriSedang,
                        'kategori_berat' => $jumlahTunarungu - $kategoriRingan - $kategoriSedang,
                        'pengguna_abd' => (int) round($jumlahTunarungu * 0.24),
                        'pengguna_bisindo' => (int) round($jumlahTunarungu * 0.31),
                    ],
                );
            }
        }
    }
}
