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
        Schema::create('jenis_kemampuan_tryout', function (Blueprint $table) {
            $table->unsignedBigInteger('id_tryout');
            $table->unsignedBigInteger('id_kemampuan');
            $table->double('nilai_kemampuan');
            $table->foreign('id_tryout')->references('id_tryout')->on('tryout')->onDelete('restrict');
            $table->foreign('id_kemampuan')->references('id_kemampuan')->on('jenis_kemampuan')->onDelete('restrict');
            $table->timestamps();
            $table->unique(['id_tryout', 'id_kemampuan']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('jenis_kemampuan_tryout', function (Blueprint $table) {
            $table->dropForeign(['id_tryout']);
            $table->dropForeign(['id_kemampuan']);
        });
        Schema::dropIfExists('jenis_kemampuan_tryout');
    }
};
