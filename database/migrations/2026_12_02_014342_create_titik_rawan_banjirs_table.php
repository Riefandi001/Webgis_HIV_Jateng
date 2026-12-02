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
        Schema::create('titik_rawan_banjirs', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lokasi');
            $table->string('kecamatan');
            $table->enum('kab_kota', ['Kota Semarang', 'Kabupaten Semarang']);
            $table->enum('jenis_genangan', ['Banjir Rob', 'Luapan Sungai', 'Drainase Buruk']);
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->unsignedSmallInteger('radius_risiko_meter');
            $table->timestamps();

            $table->unique('nama_lokasi');
            $table->index(['kab_kota', 'kecamatan']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('titik_rawan_banjirs');
    }
};
