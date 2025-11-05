<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('siswa', function (Blueprint $table) {
            $table->smallInteger('nis')->primary();
            $table->unsignedBigInteger('id_kelas')->nullable();
            $table->unsignedBigInteger('id_ortu');
            $table->unsignedBigInteger('id_user');
            $table->string('nisn');
            $table->string('nama_siswa');
            $table->enum('jenis_kelamin', ['Laki', 'Perempuan']);
            $table->string('agama');
            $table->string('no_telp', 18);
            $table->string('nama_gambar')->nullable();
            $table->string('path_gambar')->nullable();
            $table->timestamps();

            $table->foreign('id_kelas')->references('id_kelas')->on('kelas')->onDelete('restrict');
            $table->foreign('id_ortu')->references('id_ortu')->on('orang_tua')->onDelete('restrict');
            $table->foreign('id_user')->references('id_user')->on('users')->onDelete('restrict');
        });
    }

    public function down(): void
    {
        Schema::table('siswa', function (Blueprint $table) {
            $table->dropForeign(['id_kelas']);
            $table->dropForeign(['id_ortu']);
            $table->dropForeign(['id_user']);
        });
        Schema::dropIfExists('siswa');
    }
};
