<?php

use App\Models\TimAnggaran;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTimAnggaranBulansTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('tim_anggaran_bulans', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(TimAnggaran::class)->constrained()->onDelete('CASCADE');
            $table->integer('month');
            $table->integer('year');
            $table->double('anggaran');
            $table->foreignIdFor(User::class)->nullable()->constrained()->onDelete('SET NULL');
            $table->timestamps();
        });

        Schema::table('tim_anggarans', function (Blueprint $table) {
            $table->dropColumn('anggaran');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('tim_anggaran_bulans');

        Schema::table('tim_anggarans', function (Blueprint $table) {
            $table->double('anggaran');
        });
    }
}
