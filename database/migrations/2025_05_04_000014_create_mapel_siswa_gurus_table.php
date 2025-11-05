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
        Schema::create('mapel_siswa_guru', function (Blueprint $table) {
            $table->id('id_mapel_siswa_guru');
            $table->smallInteger('nis');
            $table->unsignedBigInteger('id_kelas');
            $table->unsignedBigInteger('id_mapel');
            $table->unsignedBigInteger('id_guru')->nullable();
            
            $table->foreign('id_kelas')->references('id_kelas')->on('kelas')->onDelete('restrict');
            $table->foreign('nis')->references('nis')->on('siswa')->onDelete('restrict') ->onUpdate('cascade');;
            $table->foreign('id_guru')->references('id_guru')->on('guru')->onDelete('restrict');
            $table->foreign('id_mapel')->references('id_mapel')->on('mata_pelajaran')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mapel_siswa_guru');
    }
};
