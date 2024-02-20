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
            $table->integer('temuan');
            $table->integer('rekom');
            $table->integer('status_tl_s');
            $table->integer('status_tl_bs');
            $table->integer('status_tl_bd');
            $table->integer('status_tl_tptd');
            $table->integer('jumlah');
            $table->integer('setor');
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
