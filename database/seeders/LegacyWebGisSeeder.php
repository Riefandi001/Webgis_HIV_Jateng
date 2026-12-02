<?php

namespace Database\Seeders;

use App\Models\FaskesRujukan;
use App\Models\TitikRawanBanjir;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LegacyWebGisSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $timestamp = now()->toDateTimeString();

        $this->call(KasusLeptospirosisSeeder::class);
        $this->seedReferralFacilities($timestamp);
        $this->seedFloodRiskLocations($timestamp);
    }

    private function seedReferralFacilities(string $timestamp): void
    {
        $hospitalServices = ['IGD 24 Jam', 'Rawat Inap', 'Penatalaksanaan dan rujukan kasus leptospirosis'];
        $healthCenterServices = ['Pemeriksaan awal', 'Rujukan kasus suspek leptospirosis'];
        $facilities = [
            ['RSUP Dr. Kariadi', 'RSUP', 'Kota Semarang', 'Semarang Selatan', 'Jl. Dr. Sutomo No. 16, Randusari', -6.9934590, 110.4089685, $hospitalServices],
            ['RSUD KRMT Wongsonegoro', 'RSUD', 'Kota Semarang', 'Tembalang', 'Jl. Fatmawati No. 1, Mangunharjo', -7.0339775, 110.4658531, $hospitalServices],
            ['RSUD dr. Gondo Suwarno', 'RSUD', 'Kabupaten Semarang', 'Ungaran Barat', 'Jl. Diponegoro No. 125, Genuk', -7.1387304, 110.4055899, $hospitalServices],
            ['RSUD dr. Gunawan Mangunkusumo', 'RSUD', 'Kabupaten Semarang', 'Ambarawa', 'Jl. R.A. Kartini No. 101, Lodoyong', -7.2678032, 110.4082718, $hospitalServices],
            ['Puskesmas Genuk', 'Puskesmas Non-Rawat Inap', 'Kota Semarang', 'Genuk', 'Jl. Pasar Genuk, Genuksari', -6.9532357, 110.4796242, $healthCenterServices],
            ['Puskesmas Bangetayu Wetan', 'Puskesmas Non-Rawat Inap', 'Kota Semarang', 'Genuk', 'Jl. Banget Mulyo I, Bangetayu Wetan', -6.9830685, 110.4765697, $healthCenterServices],
            ['Puskesmas Bandarharjo', 'Puskesmas Non-Rawat Inap', 'Kota Semarang', 'Semarang Utara', 'Kampung Lengkong Kambing, Dadapsari', -6.9647864, 110.4225633, $healthCenterServices],
            ['Puskesmas Tambakaji', 'Puskesmas Non-Rawat Inap', 'Kota Semarang', 'Ngaliyan', 'Jl. Walisongo, Tambakaji', -6.9833238, 110.3503705, $healthCenterServices],
            ['Puskesmas Kedungmundu', 'Puskesmas Non-Rawat Inap', 'Kota Semarang', 'Tembalang', 'Jl. Kompol R. Soekanto, Sambiroto', -7.0260414, 110.4602739, $healthCenterServices],
            ['Puskesmas Ngesrep', 'Puskesmas Non-Rawat Inap', 'Kota Semarang', 'Banyumanik', 'Jl. Jatingaleh I, Ngesrep', -7.0336142, 110.4185555, $healthCenterServices],
            ['Puskesmas Srondol', 'Puskesmas Non-Rawat Inap', 'Kota Semarang', 'Banyumanik', 'Jl. Setiabudi, Srondol Kulon', -7.0588407, 110.4140973, $healthCenterServices],
            ['Puskesmas Candi Lama', 'Puskesmas Non-Rawat Inap', 'Kota Semarang', 'Candisari', 'Jl. Dr. Wahidin, Jomblang', -7.0132985, 110.4316822, $healthCenterServices],
            ['Puskesmas Kagok', 'Puskesmas Non-Rawat Inap', 'Kota Semarang', 'Candisari', 'Jl. Telomoyo, Wonotingal', -7.0085506, 110.4173139, $healthCenterServices],
            ['Puskesmas Padangsari', 'Puskesmas Non-Rawat Inap', 'Kota Semarang', 'Banyumanik', 'Jl. Meranti Raya, Padangsari', -7.0704199, 110.4217057, $healthCenterServices],
            ['Puskesmas Poncol', 'Puskesmas Non-Rawat Inap', 'Kota Semarang', 'Semarang Utara', 'Jl. Imam Bonjol, Purwosari', -6.9738947, 110.4146029, $healthCenterServices],
            ['Puskesmas Karangayu', 'Puskesmas Non-Rawat Inap', 'Kota Semarang', 'Semarang Barat', 'Jl. Kenconowungu III, Karangayu', -6.9804987, 110.3928160, $healthCenterServices],
            ['Puskesmas Ungaran', 'Puskesmas Non-Rawat Inap', 'Kabupaten Semarang', 'Ungaran Barat', 'Wilayah Ungaran, Kabupaten Semarang', -7.1293618, 110.4091075, $healthCenterServices],
            ['Puskesmas Bawen', 'Puskesmas Non-Rawat Inap', 'Kabupaten Semarang', 'Bawen', 'Wilayah Bawen, Kabupaten Semarang', -7.2463031, 110.4305228, $healthCenterServices],
            ['Puskesmas Bergas', 'Puskesmas Non-Rawat Inap', 'Kabupaten Semarang', 'Bergas', 'Wilayah Bergas, Kabupaten Semarang', -7.1891257, 110.4255983, $healthCenterServices],
        ];

        $records = array_map(fn (array $facility): array => [
            'nama_faskes' => $facility[0],
            'jenis' => $facility[1],
            'kab_kota' => $facility[2],
            'kecamatan' => $facility[3],
            'alamat' => $facility[4],
            'latitude' => $facility[5],
            'longitude' => $facility[6],
            'layanan_leptospirosis' => json_encode($facility[7], JSON_THROW_ON_ERROR),
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ], $facilities);

        FaskesRujukan::query()->upsert(
            $records,
            ['nama_faskes'],
            ['jenis', 'kab_kota', 'kecamatan', 'alamat', 'latitude', 'longitude', 'layanan_leptospirosis', 'updated_at'],
        );
    }

    private function seedFloodRiskLocations(string $timestamp): void
    {
        $locations = [
            ['Tambak Lorok, Tanjung Mas', 'Semarang Utara', 'Kota Semarang', 'Banjir Rob', -6.9501056, 110.4269740, 1500],
            ['Koridor Kaligawe', 'Gayamsari', 'Kota Semarang', 'Luapan Sungai', -6.9625562, 110.4473417, 1200],
            ['Terboyo Wetan', 'Genuk', 'Kota Semarang', 'Banjir Rob', -6.9530218, 110.4699741, 1500],
            ['Genuksari, sekitar Pasar Genuk', 'Genuk', 'Kota Semarang', 'Drainase Buruk', -6.9532357, 110.4796242, 1000],
            ['Sawah Besar', 'Gayamsari', 'Kota Semarang', 'Luapan Sungai', -6.9708179, 110.4466966, 1000],
            ['Muktiharjo Kidul', 'Pedurungan', 'Kota Semarang', 'Luapan Sungai', -6.9737457, 110.4585159, 1200],
            ['Tlogosari Kulon', 'Pedurungan', 'Kota Semarang', 'Drainase Buruk', -6.9829458, 110.4574227, 1000],
            ['Bandarharjo, Semarang Utara', 'Semarang Utara', 'Kota Semarang', 'Banjir Rob', -6.9647864, 110.4225633, 1000],
            ['Koridor Terboyo, Genuk', 'Genuk', 'Kota Semarang', 'Banjir Rob', -6.9519000, 110.4630000, 1500],
            ['Pusat Kecamatan Ungaran Barat', 'Ungaran Barat', 'Kabupaten Semarang', 'Luapan Sungai', -7.1210704, 110.4089760, 1000],
            ['Kawasan Stasiun Ambarawa', 'Ambarawa', 'Kabupaten Semarang', 'Luapan Sungai', -7.2654801, 110.4017316, 1000],
            ['Koridor Bawen', 'Bawen', 'Kabupaten Semarang', 'Drainase Buruk', -7.2463031, 110.4305228, 800],
        ];

        $records = array_map(fn (array $location): array => [
            'nama_lokasi' => $location[0],
            'kecamatan' => $location[1],
            'kab_kota' => $location[2],
            'jenis_genangan' => $location[3],
            'latitude' => $location[4],
            'longitude' => $location[5],
            'radius_risiko_meter' => $location[6],
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ], $locations);

        TitikRawanBanjir::query()->upsert(
            $records,
            ['nama_lokasi'],
            ['kecamatan', 'kab_kota', 'jenis_genangan', 'latitude', 'longitude', 'radius_risiko_meter', 'updated_at'],
        );
    }
}
