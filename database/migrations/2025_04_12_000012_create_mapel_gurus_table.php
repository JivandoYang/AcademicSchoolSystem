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
        Schema::create('mapel_guru', function (Blueprint $table) {
            $table->unsignedBigInteger('id_mapel');
            $table->unsignedBigInteger('id_guru');
            $table->timestamps();
            $table->foreign('id_mapel')->references('id_mapel')->on('mata_pelajaran')->onDelete('restrict');
            $table->foreign('id_guru')->references('id_guru')->on('guru')->onDelete('restrict');
            $table->unique(['id_mapel', 'id_guru']);
        });
    }
    
    public function down(): void
    {
        Schema::table('mapel_guru', function (Blueprint $table) {
            $table->dropForeign(['id_mapel']);
            $table->dropForeign(['id_guru']);
        });
        Schema::dropIfExists('mapel_guru');
    }
};
