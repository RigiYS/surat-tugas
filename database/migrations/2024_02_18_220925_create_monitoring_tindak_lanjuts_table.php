<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMonitoringTindakLanjutsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('monitoring_tindak_lanjuts', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('temuan')->nullable();
            $table->integer('rekom')->nullable();
            $table->integer('status_tl_s')->nullable();
            $table->integer('status_tl_bs')->nullable();
            $table->integer('status_tl_bd')->nullable();
            $table->integer('status_tl_tptd')->nullable();
            $table->integer('jumlah')->nullable();
            $table->integer('setor')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('monitoring_tindak_lanjuts');
    }
}
