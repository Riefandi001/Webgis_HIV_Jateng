<?php

namespace Database\Seeders;

use App\Models\KasusLeptospirosis;
use Illuminate\Database\Seeder;

class KasusLeptospirosisSeeder extends Seeder
{
    /**
     * @var array<int, array{kode_kec: string, nama_kecamatan: string, kab_kota: string, status_risiko_banjir: string, kasus_dasar: int, kepadatan_penduduk: int}>
     */
    private const DISTRICTS = [
        ['kode_kec' => '33.74.11', 'nama_kecamatan' => 'Banyumanik', 'kab_kota' => 'Kota Semarang', 'status_risiko_banjir' => 'Sedang', 'kasus_dasar' => 6, 'kepadatan_penduduk' => 4600],
        ['kode_kec' => '33.74.08', 'nama_kecamatan' => 'Candisari', 'kab_kota' => 'Kota Semarang', 'status_risiko_banjir' => 'Rendah', 'kasus_dasar' => 3, 'kepadatan_penduduk' => 11600],
        ['kode_kec' => '33.74.09', 'nama_kecamatan' => 'Gajahmungkur', 'kab_kota' => 'Kota Semarang', 'status_risiko_banjir' => 'Rendah', 'kasus_dasar' => 2, 'kepadatan_penduduk' => 9000],
        ['kode_kec' => '33.74.04', 'nama_kecamatan' => 'Gayamsari', 'kab_kota' => 'Kota Semarang', 'status_risiko_banjir' => 'Tinggi', 'kasus_dasar' => 12, 'kepadatan_penduduk' => 12800],
        ['kode_kec' => '33.74.05', 'nama_kecamatan' => 'Genuk', 'kab_kota' => 'Kota Semarang', 'status_risiko_banjir' => 'Tinggi', 'kasus_dasar' => 14, 'kepadatan_penduduk' => 4300],
        ['kode_kec' => '33.74.12', 'nama_kecamatan' => 'Gunungpati', 'kab_kota' => 'Kota Semarang', 'status_risiko_banjir' => 'Rendah', 'kasus_dasar' => 3, 'kepadatan_penduduk' => 2000],
        ['kode_kec' => '33.74.14', 'nama_kecamatan' => 'Mijen', 'kab_kota' => 'Kota Semarang', 'status_risiko_banjir' => 'Rendah', 'kasus_dasar' => 2, 'kepadatan_penduduk' => 1400],
        ['kode_kec' => '33.74.15', 'nama_kecamatan' => 'Ngaliyan', 'kab_kota' => 'Kota Semarang', 'status_risiko_banjir' => 'Sedang', 'kasus_dasar' => 6, 'kepadatan_penduduk' => 3900],
        ['kode_kec' => '33.74.06', 'nama_kecamatan' => 'Pedurungan', 'kab_kota' => 'Kota Semarang', 'status_risiko_banjir' => 'Tinggi', 'kasus_dasar' => 11, 'kepadatan_penduduk' => 9500],
        ['kode_kec' => '33.74.13', 'nama_kecamatan' => 'Semarang Barat', 'kab_kota' => 'Kota Semarang', 'status_risiko_banjir' => 'Sedang', 'kasus_dasar' => 7, 'kepadatan_penduduk' => 8500],
        ['kode_kec' => '33.74.07', 'nama_kecamatan' => 'Semarang Selatan', 'kab_kota' => 'Kota Semarang', 'status_risiko_banjir' => 'Rendah', 'kasus_dasar' => 4, 'kepadatan_penduduk' => 12100],
        ['kode_kec' => '33.74.01', 'nama_kecamatan' => 'Semarang Tengah', 'kab_kota' => 'Kota Semarang', 'status_risiko_banjir' => 'Sedang', 'kasus_dasar' => 6, 'kepadatan_penduduk' => 10200],
        ['kode_kec' => '33.74.03', 'nama_kecamatan' => 'Semarang Timur', 'kab_kota' => 'Kota Semarang', 'status_risiko_banjir' => 'Tinggi', 'kasus_dasar' => 10, 'kepadatan_penduduk' => 10600],
        ['kode_kec' => '33.74.02', 'nama_kecamatan' => 'Semarang Utara', 'kab_kota' => 'Kota Semarang', 'status_risiko_banjir' => 'Tinggi', 'kasus_dasar' => 13, 'kepadatan_penduduk' => 10100],
        ['kode_kec' => '33.74.10', 'nama_kecamatan' => 'Tembalang', 'kab_kota' => 'Kota Semarang', 'status_risiko_banjir' => 'Sedang', 'kasus_dasar' => 7, 'kepadatan_penduduk' => 4900],
        ['kode_kec' => '33.74.16', 'nama_kecamatan' => 'Tugu', 'kab_kota' => 'Kota Semarang', 'status_risiko_banjir' => 'Tinggi', 'kasus_dasar' => 9, 'kepadatan_penduduk' => 1400],
        ['kode_kec' => '33.22.10', 'nama_kecamatan' => 'Ambarawa', 'kab_kota' => 'Kabupaten Semarang', 'status_risiko_banjir' => 'Tinggi', 'kasus_dasar' => 12, 'kepadatan_penduduk' => 2800],
        ['kode_kec' => '33.22.16', 'nama_kecamatan' => 'Bancak', 'kab_kota' => 'Kabupaten Semarang', 'status_risiko_banjir' => 'Rendah', 'kasus_dasar' => 1, 'kepadatan_penduduk' => 250],
        ['kode_kec' => '33.22.20', 'nama_kecamatan' => 'Bandungan', 'kab_kota' => 'Kabupaten Semarang', 'status_risiko_banjir' => 'Sedang', 'kasus_dasar' => 5, 'kepadatan_penduduk' => 1500],
        ['kode_kec' => '33.22.07', 'nama_kecamatan' => 'Banyubiru', 'kab_kota' => 'Kabupaten Semarang', 'status_risiko_banjir' => 'Sedang', 'kasus_dasar' => 4, 'kepadatan_penduduk' => 700],
        ['kode_kec' => '33.22.11', 'nama_kecamatan' => 'Bawen', 'kab_kota' => 'Kabupaten Semarang', 'status_risiko_banjir' => 'Sedang', 'kasus_dasar' => 6, 'kepadatan_penduduk' => 1500],
        ['kode_kec' => '33.22.13', 'nama_kecamatan' => 'Bergas', 'kab_kota' => 'Kabupaten Semarang', 'status_risiko_banjir' => 'Sedang', 'kasus_dasar' => 5, 'kepadatan_penduduk' => 1800],
        ['kode_kec' => '33.22.12', 'nama_kecamatan' => 'Bringin', 'kab_kota' => 'Kabupaten Semarang', 'status_risiko_banjir' => 'Rendah', 'kasus_dasar' => 2, 'kepadatan_penduduk' => 700],
        ['kode_kec' => '33.22.01', 'nama_kecamatan' => 'Getasan', 'kab_kota' => 'Kabupaten Semarang', 'status_risiko_banjir' => 'Rendah', 'kasus_dasar' => 2, 'kepadatan_penduduk' => 700],
        ['kode_kec' => '33.22.08', 'nama_kecamatan' => 'Jambu', 'kab_kota' => 'Kabupaten Semarang', 'status_risiko_banjir' => 'Rendah', 'kasus_dasar' => 1, 'kepadatan_penduduk' => 400],
        ['kode_kec' => '33.22.17', 'nama_kecamatan' => 'Kaliwungu', 'kab_kota' => 'Kabupaten Semarang', 'status_risiko_banjir' => 'Rendah', 'kasus_dasar' => 1, 'kepadatan_penduduk' => 600],
        ['kode_kec' => '33.22.05', 'nama_kecamatan' => 'Pabelan', 'kab_kota' => 'Kabupaten Semarang', 'status_risiko_banjir' => 'Rendah', 'kasus_dasar' => 2, 'kepadatan_penduduk' => 900],
        ['kode_kec' => '33.22.15', 'nama_kecamatan' => 'Pringapus', 'kab_kota' => 'Kabupaten Semarang', 'status_risiko_banjir' => 'Sedang', 'kasus_dasar' => 4, 'kepadatan_penduduk' => 1000],
        ['kode_kec' => '33.22.09', 'nama_kecamatan' => 'Sumowono', 'kab_kota' => 'Kabupaten Semarang', 'status_risiko_banjir' => 'Rendah', 'kasus_dasar' => 1, 'kepadatan_penduduk' => 500],
        ['kode_kec' => '33.22.04', 'nama_kecamatan' => 'Suruh', 'kab_kota' => 'Kabupaten Semarang', 'status_risiko_banjir' => 'Rendah', 'kasus_dasar' => 2, 'kepadatan_penduduk' => 750],
        ['kode_kec' => '33.22.03', 'nama_kecamatan' => 'Susukan', 'kab_kota' => 'Kabupaten Semarang', 'status_risiko_banjir' => 'Rendah', 'kasus_dasar' => 1, 'kepadatan_penduduk' => 800],
        ['kode_kec' => '33.22.02', 'nama_kecamatan' => 'Tengaran', 'kab_kota' => 'Kabupaten Semarang', 'status_risiko_banjir' => 'Rendah', 'kasus_dasar' => 3, 'kepadatan_penduduk' => 1300],
        ['kode_kec' => '33.22.06', 'nama_kecamatan' => 'Tuntang', 'kab_kota' => 'Kabupaten Semarang', 'status_risiko_banjir' => 'Sedang', 'kasus_dasar' => 5, 'kepadatan_penduduk' => 1200],
        ['kode_kec' => '33.22.18', 'nama_kecamatan' => 'Ungaran Barat', 'kab_kota' => 'Kabupaten Semarang', 'status_risiko_banjir' => 'Tinggi', 'kasus_dasar' => 10, 'kepadatan_penduduk' => 3000],
        ['kode_kec' => '33.22.19', 'nama_kecamatan' => 'Ungaran Timur', 'kab_kota' => 'Kabupaten Semarang', 'status_risiko_banjir' => 'Sedang', 'kasus_dasar' => 8, 'kepadatan_penduduk' => 2700],
    ];

    /**
     * Seed simulated cases for all 35 Semarang districts for 2024–2026.
     */
    public function run(): void
    {
        $records = [];
        $timestamp = now()->toDateTimeString();

        foreach (self::DISTRICTS as $districtIndex => $district) {
            foreach ([2024 => 1.0, 2025 => 1.12, 2026 => 1.24] as $year => $trend) {
                $cases = (int) round($district['kasus_dasar'] * $trend);
                $deaths = min(
                    $cases,
                    (int) round($cases * 0.05)
                        + ($cases >= 8 && ($districtIndex + $year) % 17 === 0 ? 1 : 0),
                );

                $records[] = [
                    'kode_kec' => $district['kode_kec'],
                    'nama_kecamatan' => $district['nama_kecamatan'],
                    'kab_kota' => $district['kab_kota'],
                    'tahun' => (string) $year,
                    'jumlah_kasus' => $cases,
                    'jumlah_meninggal' => $deaths,
                    'status_risiko_banjir' => $district['status_risiko_banjir'],
                    'kepadatan_penduduk' => $district['kepadatan_penduduk'],
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ];
            }
        }

        KasusLeptospirosis::query()->upsert(
            $records,
            ['kode_kec', 'tahun'],
            [
                'nama_kecamatan',
                'kab_kota',
                'jumlah_kasus',
                'jumlah_meninggal',
                'status_risiko_banjir',
                'kepadatan_penduduk',
                'updated_at',
            ],
        );
    }
}
