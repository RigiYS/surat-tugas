<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TimAnggaran extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'anggaran', 'user_id', 'anggaran', 'created_at', 'updated_at'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function induk()
    {
        return $this->belongsTo(IndukUnitKerja::class, 'induk_unit_kerja_id', 'id');
    }

    public function anggaran()
    {
        return $this->hasMany(TimAnggaranBulan::class, 'tim_anggaran_id', 'id');
    }

    public function monitoring_anggaran()
    {
        return $this->hasMany(MonitoringAnggaran::class, 'tim_anggaran_id', 'id');
    }
}
