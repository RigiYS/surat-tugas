<?php

use App\Models\IndukUnitKerja;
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
        Schema::create('tim_anggarans', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->foreignIdFor(IndukUnitKerja::class)->constrained()->onDelete('CASCADE');
            $table->foreignIdFor(User::class)->nullable()->constrained()->onDelete('SET NULL');
            $table->double('anggaran');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tim_anggarans');
    }
};
