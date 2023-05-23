<?php

use App\Models\Jabatan;
use App\Models\UnitKerja;
use App\Models\User;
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
        Schema::table('users', function (Blueprint $table) {
            $table->string('nip');
            $table->foreignIdFor(UnitKerja::class)->constrained()->onDelete('RESTRICT');
            $table->foreignIdFor(Jabatan::class)->constrained()->onDelete('RESTRICT');
            $table->string('jabatan_dalam_tim', 50);
            $table->string('status_pegawai', 10);
            $table->string('golongan', 10);
            $table->string('photo')->nullable();
            $table->foreignIdFor(User::class)->nullable()->constrained()->onDelete('SET NULL');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('nip');
            $table->dropConstrainedForeignId(UnitKerja::class)->constrained()->onDelete('RESTRICT');
            $table->dropConstrainedForeignId(Jabatan::class)->constrained()->onDelete('RESTRICT');
            $table->string('jabatan_dalam_tim');
            $table->string('status_pegawai');
            $table->string('photo')->nullable();
            $table->dropConstrainedForeignId(User::class)->nullable()->constrained()->onDelete('SET NULL');
        });
    }
};
