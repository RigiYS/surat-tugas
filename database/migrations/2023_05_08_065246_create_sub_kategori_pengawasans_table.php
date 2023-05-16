<?php

use App\Models\KategoriPengawasan;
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
        Schema::create('sub_kategori_pengawasans', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->foreignIdFor(KategoriPengawasan::class)->constrained()->onDelete('CASCADE');
            $table->foreignIdFor(User::class)->nullable()->constrained()->onDelete('SET NULL');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sub_kategori_pengawasans');
    }
};
