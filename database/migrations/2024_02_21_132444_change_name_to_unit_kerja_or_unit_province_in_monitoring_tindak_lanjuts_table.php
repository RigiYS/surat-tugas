<?php

use App\Models\UnitKerja;
use App\Models\UnitProvince;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ChangeNameToUnitKerjaOrUnitProvinceInMonitoringTindakLanjutsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('monitoring_tindak_lanjuts', function (Blueprint $table) {
            $table->dropColumn('name');
            $table->foreignIdFor(UnitKerja::class)->nullable()->constrained()->onDelete('SET NULL');
            $table->foreignIdFor(UnitProvince::class)->nullable()->constrained()->onDelete('SET NULL');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('monitoring_tindak_lanjuts', function (Blueprint $table) {
            $table->string('name');
            $table->dropConstrainedForeignId('unit_kerja_id');
            $table->dropConstrainedForeignId('unit_province_id');
        });
    }
}
