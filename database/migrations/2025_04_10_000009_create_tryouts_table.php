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
        Schema::create('tryout', function (Blueprint $table) {
            $table->id('id_tryout');
            $table->smallInteger('nis');
            $table->double('nilai_tryout');
            $table->tinyInteger('periode');
            $table->timestamps();

            $table->foreign('nis')->references('nis')->on('siswa')->onDelete('restrict');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tryout', function (Blueprint $table) {
            $table->dropForeign(['nis']);
        });
        Schema::dropIfExists('tryout');
    }
};
