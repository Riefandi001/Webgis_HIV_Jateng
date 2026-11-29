<?php

namespace Database\Seeders;

use App\Models\Kecamatan;
use Illuminate\Database\Seeder;

class KecamatanSeeder extends Seeder
{
    /**
     * Kecamatan codes and baseline counts are simulated for Kota Bandung.
     *
     * @var array<int, array{kode: string, nama: string, dasar: int}>
     */
    private array $kecamatans = [
        ['kode' => '327301', 'nama' => 'Bandung Kulon', 'dasar' => 114],
        ['kode' => '327302', 'nama' => 'Babakan Ciparay', 'dasar' => 142],
        ['kode' => '327303', 'nama' => 'Bojongloa Kaler', 'dasar' => 108],
        ['kode' => '327304', 'nama' => 'Bojongloa Kidul', 'dasar' => 96],
        ['kode' => '327305', 'nama' => 'Astana Anyar', 'dasar' => 91],
        ['kode' => '327306', 'nama' => 'Regol', 'dasar' => 105],
        ['kode' => '327307', 'nama' => 'Lengkong', 'dasar' => 119],
        ['kode' => '327308', 'nama' => 'Bandung Kidul', 'dasar' => 101],
        ['kode' => '327309', 'nama' => 'Buahbatu', 'dasar' => 137],
        ['kode' => '327310', 'nama' => 'Rancasari', 'dasar' => 110],
        ['kode' => '327311', 'nama' => 'Gedebage', 'dasar' => 76],
        ['kode' => '327312', 'nama' => 'Cibiru', 'dasar' => 129],
        ['kode' => '327313', 'nama' => 'Panyileukan', 'dasar' => 63],
        ['kode' => '327314', 'nama' => 'Ujungberung', 'dasar' => 118],
        ['kode' => '327315', 'nama' => 'Cinambo', 'dasar' => 57],
        ['kode' => '327316', 'nama' => 'Arcamanik', 'dasar' => 106],
        ['kode' => '327317', 'nama' => 'Antapani', 'dasar' => 123],
        ['kode' => '327318', 'nama' => 'Mandalajati', 'dasar' => 89],
        ['kode' => '327319', 'nama' => 'Kiaracondong', 'dasar' => 146],
        ['kode' => '327320', 'nama' => 'Batununggal', 'dasar' => 132],
        ['kode' => '327321', 'nama' => 'Sumur Bandung', 'dasar' => 72],
        ['kode' => '327322', 'nama' => 'Andir', 'dasar' => 114],
        ['kode' => '327323', 'nama' => 'Cicendo', 'dasar' => 109],
        ['kode' => '327324', 'nama' => 'Bandung Wetan', 'dasar' => 68],
        ['kode' => '327325', 'nama' => 'Cibeunying Kidul', 'dasar' => 122],
        ['kode' => '327326', 'nama' => 'Cibeunying Kaler', 'dasar' => 98],
        ['kode' => '327327', 'nama' => 'Coblong', 'dasar' => 135],
        ['kode' => '327328', 'nama' => 'Sukajadi', 'dasar' => 116],
        ['kode' => '327329', 'nama' => 'Sukasari', 'dasar' => 93],
        ['kode' => '327330', 'nama' => 'Cidadap', 'dasar' => 81],
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ($this->kecamatans as $kecamatan) {
            foreach ([2024 => 1.0, 2025 => 1.05, 2026 => 1.1] as $tahun => $faktor) {
                $jumlahTunarungu = (int) round($kecamatan['dasar'] * $faktor);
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
