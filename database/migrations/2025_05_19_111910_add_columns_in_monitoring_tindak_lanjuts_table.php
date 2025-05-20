<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsInMonitoringTindakLanjutsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::statement("ALTER TABLE monitoring_tindak_lanjuts MODIFY COLUMN temuan LONGTEXT NULL;");
        DB::statement("ALTER TABLE monitoring_tindak_lanjuts MODIFY COLUMN rekom LONGTEXT NULL;");

        Schema::table('monitoring_tindak_lanjuts', function (Blueprint $table) {
            $table->integer('anggaran')->nullable()->after('unit_province_id');
            $table->integer('tahun_anggaran')->nullable()->after('anggaran');
            $table->longText('catatan')->nullable()->after('setor');
            $table->longText('link_lha')->nullable()->after('catatan');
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
            $table->dropColumn('anggaran');
            $table->dropColumn('tahun_anggaran');
            $table->dropColumn('catatan');
            $table->dropColumn('link_lha');
        });
        DB::statement("ALTER TABLE monitoring_tindak_lanjuts MODIFY COLUMN temuan INTEGER(11) NULL;");
        DB::statement("ALTER TABLE monitoring_tindak_lanjuts MODIFY COLUMN rekom INTEGER(11) NULL;");
    }
}
