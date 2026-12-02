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
        Schema::create('faskes_rujukans', function (Blueprint $table) {
            $table->id();
            $table->string('nama_faskes');
            $table->enum('jenis', [
                'RSUP',
                'RSUD',
                'Puskesmas Rawat Inap',
                'Puskesmas Non-Rawat Inap',
            ]);
            $table->enum('kab_kota', ['Kota Semarang', 'Kabupaten Semarang']);
            $table->string('kecamatan');
            $table->text('alamat');
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->json('layanan_leptospirosis');
            $table->timestamps();

            $table->unique('nama_faskes');
            $table->index(['kab_kota', 'jenis']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('faskes_rujukans');
    }
};
