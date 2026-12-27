<?php

use App\Http\Controllers\Admin\HivJatengController as AdminHivJatengController;
use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\FasilitasController;
use App\Http\Controllers\HivJatengController;
use App\Http\Controllers\PetaController;
use App\Http\Controllers\TurnstileVerificationController;
use App\Http\Middleware\EnsureAdmin;
use Illuminate\Support\Facades\Route;

Route::get('/verifikasi', [TurnstileVerificationController::class, 'show'])->name('turnstile.show');
Route::post('/verifikasi', [TurnstileVerificationController::class, 'verify'])->name('turnstile.verify');

Route::get('/', [HivJatengController::class, 'index'])->name('hiv-jateng.index');
Route::get('/legacy', [PetaController::class, 'index'])->name('peta.index');
Route::get('/api/data-peta', [PetaController::class, 'dataPeta'])->name('api.data-peta');
Route::get('/api/hiv-jateng', [HivJatengController::class, 'api'])->name('api.hiv-jateng');
Route::get('/analisis', [HivJatengController::class, 'analysis'])->name('analisis.index');
Route::get('/analisis/unduh.csv', [HivJatengController::class, 'downloadComparisonCsv'])->name('analisis.export');
Route::get('/wilayah', [HivJatengController::class, 'regions'])->name('wilayah.index');
Route::view('/informasi', 'hiv-jateng.informasi')->name('informasi.index');
Route::get('/unduh/hiv-jateng.csv', [HivJatengController::class, 'downloadCsv'])->name('hiv-jateng.export.csv');
Route::get('/unduh/hiv-jateng.xls', [HivJatengController::class, 'downloadExcel'])->name('hiv-jateng.export.excel');
Route::get('/geojson/jateng_35_kabkota.geojson', fn () => response()->file(
    public_path('geojson/jateng_35_kabkota.json'),
    ['Content-Type' => 'application/geo+json'],
))->name('geojson.jateng-kabkota');
Route::view('/statistik', 'statistik.index')->name('statistik.index');
Route::get('/fasilitas', [FasilitasController::class, 'index'])->name('fasilitas.index');

Route::get('/login', [AdminAuthController::class, 'create'])->name('login');
Route::post('/login', [AdminAuthController::class, 'store'])
    ->middleware('throttle:login')
    ->name('login.store');

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', EnsureAdmin::class])
    ->group(function (): void {
        Route::post('/logout', [AdminAuthController::class, 'destroy'])->name('logout');

        Route::get('/hiv/export/csv', [AdminHivJatengController::class, 'downloadCsv'])->name('hiv.export');
        Route::get('/hiv/template/csv', [AdminHivJatengController::class, 'downloadTemplate'])->name('hiv.template');
        Route::post('/hiv/import', [AdminHivJatengController::class, 'importCsv'])->name('hiv.import');

        Route::resource('/hiv', AdminHivJatengController::class)->except(['show']);
    });
