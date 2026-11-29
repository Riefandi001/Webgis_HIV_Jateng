<?php

namespace Database\Seeders;

use App\Models\FasilitasPendukung;
use Illuminate\Database\Seeder;

class FasilitasPendukungSeeder extends Seeder
{
    /** @var array<int, array{nama_fasilitas: string, jenis: string, alamat: string, latitude: float, longitude: float, aksesibilitas: string}> */
    private array $fasilitas = [
        [
            'nama_fasilitas' => 'RSUD dr. Gondo Suwarno Ungaran',
            'jenis' => 'RSUD',
            'alamat' => 'Jl. Diponegoro No. 125, Genuk, Ungaran Barat, Kabupaten Semarang.',
            'latitude' => -7.1387304,
            'longitude' => 110.4055899,
            'aksesibilitas' => 'Konfirmasi ketersediaan layanan dan aksesibilitas langsung kepada rumah sakit.',
        ],
        [
            'nama_fasilitas' => 'RSUD dr. Gunawan Mangunkusumo Ambarawa',
            'jenis' => 'RSUD',
            'alamat' => 'Jl. Kartini No. 101, Lodoyong, Ambarawa, Kabupaten Semarang.',
            'latitude' => -7.2678032,
            'longitude' => 110.4082718,
            'aksesibilitas' => 'Konfirmasi ketersediaan layanan dan aksesibilitas langsung kepada rumah sakit.',
        ],
        [
            'nama_fasilitas' => 'Poli THT RSUD dr. Gondo Suwarno',
            'jenis' => 'Poli THT',
            'alamat' => 'RSUD dr. Gondo Suwarno, Ungaran Barat, Kabupaten Semarang.',
            'latitude' => -7.1387304,
            'longitude' => 110.4055899,
            'aksesibilitas' => 'Konfirmasi jadwal poli THT dan kebutuhan komunikasi sebelum berkunjung.',
        ],
        [
            'nama_fasilitas' => 'Poli THT RSUD dr. Gunawan Mangunkusumo',
            'jenis' => 'Poli THT',
            'alamat' => 'RSUD dr. Gunawan Mangunkusumo, Ambarawa, Kabupaten Semarang.',
            'latitude' => -7.2678032,
            'longitude' => 110.4082718,
            'aksesibilitas' => 'Konfirmasi jadwal poli THT dan kebutuhan komunikasi sebelum berkunjung.',
        ],
        [
            'nama_fasilitas' => 'Poli THT Puskesmas Ungaran',
            'jenis' => 'Poli THT',
            'alamat' => 'Wilayah Ungaran, Kabupaten Semarang.',
            'latitude' => -7.1293618,
            'longitude' => 110.4091075,
            'aksesibilitas' => 'Konfirmasi jadwal layanan THT ke puskesmas sebelum berkunjung.',
        ],
        [
            'nama_fasilitas' => 'Poli THT Puskesmas Bawen',
            'jenis' => 'Poli THT',
            'alamat' => 'Wilayah Bawen, Kabupaten Semarang.',
            'latitude' => -7.2463031,
            'longitude' => 110.4305228,
            'aksesibilitas' => 'Konfirmasi jadwal layanan THT ke puskesmas sebelum berkunjung.',
        ],
        [
            'nama_fasilitas' => 'Poli THT Puskesmas Bergas',
            'jenis' => 'Poli THT',
            'alamat' => 'Wilayah Bergas, Kabupaten Semarang.',
            'latitude' => -7.1891257,
            'longitude' => 110.4255983,
            'aksesibilitas' => 'Konfirmasi jadwal layanan THT ke puskesmas sebelum berkunjung.',
        ],
        [
            'nama_fasilitas' => 'SLB Negeri Ungaran',
            'jenis' => 'SLB-B',
            'alamat' => 'Wilayah Ungaran, Kabupaten Semarang.',
            'latitude' => -7.1385401,
            'longitude' => 110.4028576,
            'aksesibilitas' => 'Sekolah luar biasa; konfirmasi informasi penerimaan dan aksesibilitas langsung ke sekolah.',
        ],
        [
            'nama_fasilitas' => 'SLB BC Bina Putera Ambarawa',
            'jenis' => 'SLB-B',
            'alamat' => 'Wilayah Ambarawa, Kabupaten Semarang.',
            'latitude' => -7.2568832,
            'longitude' => 110.4212807,
            'aksesibilitas' => 'Sekolah luar biasa; konfirmasi informasi penerimaan dan aksesibilitas langsung ke sekolah.',
        ],
        [
            'nama_fasilitas' => 'Praktik dr. Rikha Limiyah, Sp. THT, Bawen',
            'jenis' => 'Poli THT',
            'alamat' => 'Wilayah Bawen, Kabupaten Semarang.',
            'latitude' => -7.2472098,
            'longitude' => 110.4343136,
            'aksesibilitas' => 'Konfirmasi jadwal praktik dan kebutuhan komunikasi langsung kepada penyedia layanan.',
        ],
        [
            'nama_fasilitas' => 'Praktik dr. Muhammad Khavid, Sp. THT, Ungaran',
            'jenis' => 'Poli THT',
            'alamat' => 'Wilayah Ungaran, Kabupaten Semarang.',
            'latitude' => -7.1379624,
            'longitude' => 110.4053195,
            'aksesibilitas' => 'Konfirmasi jadwal praktik dan kebutuhan komunikasi langsung kepada penyedia layanan.',
        ],
        [
            'nama_fasilitas' => 'Layanan JBI Pengadilan Agama Ambarawa',
            'jenis' => 'Layanan JBI',
            'alamat' => 'Pengadilan Agama Ambarawa, Kabupaten Semarang.',
            'latitude' => -7.262455,
            'longitude' => 110.3894853,
            'aksesibilitas' => 'Pendampingan JBI tersedia untuk agenda tertentu atau berdasarkan permintaan; konfirmasi ke Pengadilan Agama Ambarawa.',
        ],
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        FasilitasPendukung::query()
            ->whereIn('nama_fasilitas', array_merge(array_column($this->fasilitas, 'nama_fasilitas'), [
                'RSUD Kota Bandung',
                'Poli THT Simulasi Cicendo',
                'Poli THT Simulasi Buahbatu',
                'Poli THT Simulasi Coblong',
                'SLB-B Simulasi Cicendo',
                'SLB-B Simulasi Antapani',
                'SLB-B Simulasi Lengkong',
                'Layanan JBI Simulasi Pusat Kota',
                'Layanan JBI Simulasi Bandung Timur',
                'Layanan JBI Simulasi Bandung Selatan',
                'RSUD Simulasi Pedurungan',
                'Poli THT Simulasi Tembalang',
                'Poli THT Simulasi Banyumanik',
                'Poli THT Simulasi Gayamsari',
                'Poli THT Simulasi Candisari',
                'SLB-B Simulasi Tembalang',
                'SLB-B Simulasi Pedurungan',
                'SLB-B Simulasi Candisari',
                'Layanan JBI Simulasi Gayamsari',
                'Layanan JBI Simulasi Banyumanik',
            ]))
            ->delete();

        foreach ($this->fasilitas as $fasilitas) {
            FasilitasPendukung::updateOrCreate(
                ['nama_fasilitas' => $fasilitas['nama_fasilitas']],
                $fasilitas,
            );
        }
    }
}
