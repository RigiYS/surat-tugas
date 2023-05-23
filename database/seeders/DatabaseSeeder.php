<?php

namespace Database\Seeders;

use App\Models\IndukUnitKerja;
use App\Models\Jabatan;
use App\Models\UnitKerja;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        $induk_unit_kerja = IndukUnitKerja::create([
            'name' => 'Induk Test',
            'user_id' => null
        ]);
        $unit_kerja = UnitKerja::create([
            'name' => 'Test',
            'induk_unit_kerja_id' => $induk_unit_kerja->id,
            'user_id' => null,
        ]);
        $jabatan = Jabatan::create([
            'name' => 'Jabatan Test',
            'user_id' => null,
            'unit_kerja_id' => $unit_kerja->id
        ]);

        User::create([
            'name' => 'Admin',
            'email' => 'admin@softui.com',
            'password' => bcrypt('secret'),
            'phone' => '0877121212',
            'nip' => '671',
            'jabatan_dalam_tim' => User::JABATAN_DALAM_TIM['leader'],
            'golongan' => User::GOLONGAN['I'],
            'status_pegawai' => User::STATUS_PEGAWAI['PNS'],
            'photo' => null,
            'unit_kerja_id' => $unit_kerja->id,
            'jabatan_id' => $jabatan->id,
        ]);
    }
}
