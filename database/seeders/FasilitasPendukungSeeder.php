<?php

namespace Database\Seeders;

use App\Models\FasilitasPendukung;
use Illuminate\Database\Seeder;

class FasilitasPendukungSeeder extends Seeder
{
    /**
     * Facility details and coordinates are simulated for Kota Bandung.
     *
     * @var array<int, array{nama_fasilitas: string, jenis: string, alamat: string, latitude: float, longitude: float, aksesibilitas: string}>
     */
    private array $fasilitas = [
        [
            'nama_fasilitas' => 'RSUD Kota Bandung',
            'jenis' => 'RSUD',
            'alamat' => 'Jl. Rumah Sakit No. 22, Ujungberung, Kota Bandung',
            'latitude' => -6.9155,
            'longitude' => 107.7042,
            'aksesibilitas' => 'Papan informasi visual, jalur kursi roda, dan loket prioritas (data simulasi).',
        ],
        [
            'nama_fasilitas' => 'Poli THT Simulasi Cicendo',
            'jenis' => 'Poli THT',
            'alamat' => 'Jl. Cicendo, Cicendo, Kota Bandung',
            'latitude' => -6.9068,
            'longitude' => 107.5987,
            'aksesibilitas' => 'Pendaftaran tertulis dan petugas terlatih berkomunikasi dengan pasien Tuli (data simulasi).',
        ],
        [
            'nama_fasilitas' => 'Poli THT Simulasi Buahbatu',
            'jenis' => 'Poli THT',
            'alamat' => 'Jl. Buahbatu, Buahbatu, Kota Bandung',
            'latitude' => -6.9541,
            'longitude' => 107.6321,
            'aksesibilitas' => 'Tersedia informasi antrean visual dan akses tanpa anak tangga (data simulasi).',
        ],
        [
            'nama_fasilitas' => 'Poli THT Simulasi Coblong',
            'jenis' => 'Poli THT',
            'alamat' => 'Jl. Dipati Ukur, Coblong, Kota Bandung',
            'latitude' => -6.8917,
            'longitude' => 107.6152,
            'aksesibilitas' => 'Formulir konsultasi tertulis dan ruang tunggu dengan layar pemanggil (data simulasi).',
        ],
        [
            'nama_fasilitas' => 'SLB-B Simulasi Cicendo',
            'jenis' => 'SLB-B',
            'alamat' => 'Jl. Pasirkaliki, Cicendo, Kota Bandung',
            'latitude' => -6.9046,
            'longitude' => 107.5965,
            'aksesibilitas' => 'Pembelajaran menggunakan BISINDO, dukungan visual, dan akses kursi roda (data simulasi).',
        ],
        [
            'nama_fasilitas' => 'SLB-B Simulasi Antapani',
            'jenis' => 'SLB-B',
            'alamat' => 'Jl. Purwakarta, Antapani, Kota Bandung',
            'latitude' => -6.9162,
            'longitude' => 107.6644,
            'aksesibilitas' => 'Tersedia ruang belajar visual dan pendamping komunikasi (data simulasi).',
        ],
        [
            'nama_fasilitas' => 'SLB-B Simulasi Lengkong',
            'jenis' => 'SLB-B',
            'alamat' => 'Jl. Karapitan, Lengkong, Kota Bandung',
            'latitude' => -6.9312,
            'longitude' => 107.6164,
            'aksesibilitas' => 'Informasi layanan tertulis, ruang kelas visual, dan jalur landai (data simulasi).',
        ],
        [
            'nama_fasilitas' => 'Layanan JBI Simulasi Pusat Kota',
            'jenis' => 'Layanan JBI',
            'alamat' => 'Jl. Merdeka, Sumur Bandung, Kota Bandung',
            'latitude' => -6.9089,
            'longitude' => 107.6098,
            'aksesibilitas' => 'Pendampingan Juru Bahasa Isyarat dengan pemesanan sebelumnya (data simulasi).',
        ],
        [
            'nama_fasilitas' => 'Layanan JBI Simulasi Bandung Timur',
            'jenis' => 'Layanan JBI',
            'alamat' => 'Jl. AH Nasution, Mandalajati, Kota Bandung',
            'latitude' => -6.9001,
            'longitude' => 107.6815,
            'aksesibilitas' => 'Layanan JBI untuk konsultasi dan administrasi, tersedia berdasarkan jadwal (data simulasi).',
        ],
        [
            'nama_fasilitas' => 'Layanan JBI Simulasi Bandung Selatan',
            'jenis' => 'Layanan JBI',
            'alamat' => 'Jl. Terusan Buahbatu, Bandung Kidul, Kota Bandung',
            'latitude' => -6.9653,
            'longitude' => 107.6382,
            'aksesibilitas' => 'Penerjemah BISINDO dapat dijadwalkan untuk kunjungan layanan publik (data simulasi).',
        ],
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ($this->fasilitas as $fasilitas) {
            FasilitasPendukung::updateOrCreate(
                ['nama_fasilitas' => $fasilitas['nama_fasilitas']],
                $fasilitas,
            );
        }
    }
}
