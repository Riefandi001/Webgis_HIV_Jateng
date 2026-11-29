<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('kecamatans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_kecamatan', 10);
            $table->string('nama_kecamatan');
            $table->enum('tahun', ['2024', '2025', '2026']);
            $table->unsignedInteger('jumlah_tunarungu');
            $table->unsignedInteger('kategori_ringan');
            $table->unsignedInteger('kategori_sedang');
            $table->unsignedInteger('kategori_berat');
            $table->unsignedInteger('pengguna_abd');
            $table->unsignedInteger('pengguna_bisindo');
            $table->timestamps();

            $table->unique(['kode_kecamatan', 'tahun']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kecamatans');
    }
};
