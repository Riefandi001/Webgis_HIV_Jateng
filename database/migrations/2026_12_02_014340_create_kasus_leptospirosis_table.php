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
        Schema::create('kasus_leptospirosis', function (Blueprint $table) {
            $table->id();
            $table->string('kode_kec', 10);
            $table->string('nama_kecamatan');
            $table->enum('kab_kota', ['Kota Semarang', 'Kabupaten Semarang']);
            $table->enum('tahun', ['2024', '2025', '2026']);
            $table->unsignedInteger('jumlah_kasus');
            $table->unsignedInteger('jumlah_meninggal');
            $table->enum('status_risiko_banjir', ['Tinggi', 'Sedang', 'Rendah']);
            $table->decimal('kepadatan_penduduk', 10, 2);
            $table->timestamps();

            $table->unique(['kode_kec', 'tahun']);
            $table->index(['kab_kota', 'tahun']);
            $table->index(['tahun', 'status_risiko_banjir']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kasus_leptospirosis');
    }
};
