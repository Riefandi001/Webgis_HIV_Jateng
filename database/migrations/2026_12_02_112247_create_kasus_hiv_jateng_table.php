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
        Schema::create('kasus_hiv_jateng', function (Blueprint $table) {
            $table->id();
            $table->string('kode_wilayah');
            $table->string('kab_kota');
            $table->integer('tahun');
            $table->string('periode');
            $table->integer('jumlah_tes_hiv');
            $table->integer('odhiv_baru');
            $table->decimal('positivity_rate', 5, 2);
            $table->timestamps();

            $table->unique(['kode_wilayah', 'tahun']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kasus_hiv_jateng');
    }
};
