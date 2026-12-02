<?php

use App\Http\Controllers\FasilitasController;
use App\Http\Controllers\PetaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PetaController::class, 'index'])->name('peta.index');
Route::get('/api/data-peta', [PetaController::class, 'dataPeta'])->name('api.data-peta');
Route::view('/statistik', 'statistik.index')->name('statistik.index');
Route::get('/fasilitas', [FasilitasController::class, 'index'])->name('fasilitas.index');
