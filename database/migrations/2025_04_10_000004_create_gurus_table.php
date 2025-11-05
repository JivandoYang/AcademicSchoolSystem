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
        Schema::create('guru', function (Blueprint $table) {
            $table->id('id_guru');
            $table->unsignedBigInteger('id_user');
            $table->string('nama_guru');
            $table->string('nik');
            $table->string('kode_nama', 6);
            $table->string('no_telp', 18);
            $table->boolean('isKPL')->default(false);
            $table->string('nama_gambar')->nullable();
            $table->string('path_gambar')->nullable();

            $table->foreign('id_user')->references('id_user')->on('users')->onDelete('restrict');
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('guru', function (Blueprint $table) {
            $table->dropForeign(['id_user']);
        });
        Schema::dropIfExists('guru');
    }
};
