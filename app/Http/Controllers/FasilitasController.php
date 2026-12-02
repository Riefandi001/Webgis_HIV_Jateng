<?php

namespace App\Http\Controllers;

use App\Models\FaskesRujukan;
use Illuminate\View\View;

class FasilitasController extends Controller
{
    public function index(): View
    {
        $faskesRujukan = FaskesRujukan::query()
            ->orderBy('kab_kota')
            ->orderBy('jenis')
            ->orderBy('nama_faskes')
            ->get();

        return view('fasilitas.index', compact('faskesRujukan'));
    }
}
