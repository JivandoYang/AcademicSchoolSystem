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
        Schema::create('nilai', function (Blueprint $table) {
            $table->id('id_nilai');
            $table->unsignedBigInteger('id_mapel_siswa_guru');
            $table->unsignedTinyInteger('nilai_tugas')->nullable();
            $table->unsignedTinyInteger('nilai_harian')->nullable();
            $table->unsignedTinyInteger('nilai_uts')->nullable();
            $table->unsignedTinyInteger('nilai_uas')->nullable();
            $table->unsignedTinyInteger('nilai_akhir')->nullable();
            $table->unique(['id_mapel_siswa_guru']);
            $table->foreign('id_mapel_siswa_guru')->references('id_mapel_siswa_guru')->on('mapel_siswa_guru')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nilai');
    }
};
