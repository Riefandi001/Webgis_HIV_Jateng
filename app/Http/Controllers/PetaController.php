<?php

namespace App\Http\Controllers;

use App\Models\FasilitasPendukung;
use App\Models\Kecamatan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PetaController extends Controller
{
    public function index(): View
    {
        return view('peta.index');
    }

    public function dataPeta(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'tahun' => ['sometimes', 'integer', Rule::in([2024, 2025, 2026])],
        ]);

        $tahun = (int) ($validated['tahun'] ?? 2026);

        $kecamatans = Kecamatan::query()
            ->where('tahun', $tahun)
            ->orderBy('kode_kecamatan')
            ->get([
                'kode_kecamatan',
                'nama_kecamatan',
                'tahun',
                'jumlah_tunarungu',
                'kategori_ringan',
                'kategori_sedang',
                'kategori_berat',
                'pengguna_abd',
                'pengguna_bisindo',
            ]);

        $fasilitasPendukung = FasilitasPendukung::query()
            ->orderBy('jenis')
            ->orderBy('nama_fasilitas')
            ->get([
                'nama_fasilitas',
                'jenis',
                'alamat',
                'latitude',
                'longitude',
                'aksesibilitas',
            ]);

        $summary = [
            'total_tunarungu' => $kecamatans->sum('jumlah_tunarungu'),
            'total_ringan' => $kecamatans->sum('kategori_ringan'),
            'total_sedang' => $kecamatans->sum('kategori_sedang'),
            'total_berat' => $kecamatans->sum('kategori_berat'),
            'total_abd' => $kecamatans->sum('pengguna_abd'),
            'total_bisindo' => $kecamatans->sum('pengguna_bisindo'),
            'total_fasilitas' => $fasilitasPendukung->count(),
        ];

        return response()->json([
            'tahun' => $tahun,
            'kecamatans' => $kecamatans,
            'fasilitas_pendukung' => $fasilitasPendukung,
            'summary' => $summary,
            'rekapitulasi' => $summary,
        ]);
    }
}
