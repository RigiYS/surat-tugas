<?php

use App\Models\MonitoringSTOperator;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMonitoringKegiatansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('monitoring_kegiatans', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(MonitoringSTOperator::class)->constrained()->onDelete('CASCADE');
            $table->string('file_kegiatan', 100);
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
        Schema::dropIfExists('monitoring_kegiatans');
    }
}
