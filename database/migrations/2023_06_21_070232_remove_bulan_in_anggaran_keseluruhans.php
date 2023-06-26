<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class RemoveBulanInAnggaranKeseluruhans extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('anggaran_keseluruhans', function (Blueprint $table) {
            $table->dropColumn('bulan');
            $table->integer('tahun');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('anggaran_keseluruhans', function (Blueprint $table) {
            $table->integer('bulan');
            $table->dropColumn('tahun');
        });
    }
}
