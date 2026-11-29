<?php

namespace App\Http\Controllers;

use App\Models\FasilitasPendukung;
use Illuminate\View\View;

class FasilitasController extends Controller
{
    public function index(): View
    {
        $fasilitasPendukung = FasilitasPendukung::query()
            ->orderBy('jenis')
            ->orderBy('nama_fasilitas')
            ->get();

        return view('fasilitas.index', compact('fasilitasPendukung'));
    }
}
