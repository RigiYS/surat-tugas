<?php

use App\Models\CaraBayar;
use App\Models\MonitoringSTOperator;
use App\Models\NomorAkun;
use App\Models\TimAnggaran;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateMonitoringAnggaransTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('monitoring_anggarans', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(MonitoringSTOperator::class)->constrained()->onDelete('CASCADE');
            $table->string('type', 15);
            $table->foreignIdFor(TimAnggaran::class)->constrained();
            $table->foreignIdFor(NomorAkun::class)->nullable()->constrained()->onDelete('SET NULL');
            $table->double('anggaran')->nullable();
            $table->double('realisasi')->nullable();
            $table->boolean('status_keuangan')->default(false);
            $table->boolean('kppn_sp2d')->default(false);
            $table->foreignIdFor(CaraBayar::class)->nullable()->constrained()->onDelete('SET NULL');
            $table->text('note')->nullable();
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
        Schema::dropIfExists('monitoring_anggarans');
    }
}
