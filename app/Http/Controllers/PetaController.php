<?php

namespace App\Http\Controllers;

use App\Models\FaskesRujukan;
use App\Models\KasusLeptospirosis;
use App\Models\TitikRawanBanjir;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PetaController extends Controller
{
    public function index(): View
    {
        $lastSyncedAt = Cache::get(config('services.leptospirosis.cache_keys.last_synced_at'));
        $weatherAlert = Cache::get(config('services.leptospirosis.cache_keys.weather_alert'));

        return view('peta.index', [
            'lastSyncedAt' => is_string($lastSyncedAt)
                ? Carbon::parse($lastSyncedAt)->timezone(config('app.timezone'))->format('d/m/Y H:i')
                : null,
            'weatherAlert' => is_array($weatherAlert) ? $weatherAlert : null,
        ]);
    }

    public function dataPeta(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'tahun' => ['sometimes', 'integer', Rule::in([2024, 2025, 2026])],
        ]);

        $tahun = (int) ($validated['tahun'] ?? 2026);
        $kasusPerKecamatan = KasusLeptospirosis::query()
            ->where('tahun', (string) $tahun)
            ->orderBy('kode_kec')
            ->get([
                'kode_kec',
                'nama_kecamatan',
                'kab_kota',
                'tahun',
                'jumlah_kasus',
                'jumlah_meninggal',
                'status_risiko_banjir',
                'kepadatan_penduduk',
            ]);
        $faskesRujukan = FaskesRujukan::query()
            ->orderBy('kab_kota')
            ->orderBy('nama_faskes')
            ->get([
                'nama_faskes',
                'jenis',
                'kab_kota',
                'kecamatan',
                'alamat',
                'latitude',
                'longitude',
                'layanan_leptospirosis',
            ]);
        $titikRawanBanjir = TitikRawanBanjir::query()
            ->orderBy('kab_kota')
            ->orderBy('kecamatan')
            ->orderBy('nama_lokasi')
            ->get([
                'nama_lokasi',
                'kecamatan',
                'kab_kota',
                'jenis_genangan',
                'latitude',
                'longitude',
                'radius_risiko_meter',
            ]);
        $totalKasus = $kasusPerKecamatan->sum('jumlah_kasus');
        $totalMeninggal = $kasusPerKecamatan->sum('jumlah_meninggal');

        return response()->json([
            'tahun' => $tahun,
            'kasus_per_kecamatan' => $kasusPerKecamatan,
            'faskes_rujukans' => $faskesRujukan,
            'titik_rawan_banjirs' => $titikRawanBanjir,
            'rekapitulasi' => [
                'total_kasus' => $totalKasus,
                'total_meninggal' => $totalMeninggal,
                'cfr_persen' => $totalKasus === 0 ? 0 : round(($totalMeninggal / $totalKasus) * 100, 2),
                'total_kecamatan_risiko_tinggi' => $kasusPerKecamatan
                    ->where('status_risiko_banjir', 'Tinggi')
                    ->count(),
                'total_faskes' => $faskesRujukan->count(),
            ],
            'metadata' => [
                'kasus' => 'Data simulasi deterministik untuk demonstrasi, bukan laporan surveilans resmi.',
                'lokasi' => 'Koordinat, jenis layanan, dan radius risiko merupakan data referensi/indikatif; verifikasi kepada faskes, BPBD, dan survei lapangan diperlukan.',
            ],
        ]);
    }
}
