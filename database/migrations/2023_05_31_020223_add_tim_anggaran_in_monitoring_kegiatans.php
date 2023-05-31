<?php

use App\Models\TimAnggaran;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTimAnggaranInMonitoringKegiatans extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('monitoring_kegiatans', function (Blueprint $table) {
            $table->foreignIdFor(TimAnggaran::class)->constrained()->onDelete('RESTRICT');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('monitoring_kegiatans', function (Blueprint $table) {
            $table->dropConstrainedForeignId('tim_anggaran_id');
        });
    }
}
