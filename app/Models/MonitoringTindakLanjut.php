<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MonitoringTindakLanjut extends Model
{
    use HasFactory;

    protected $fillable = [
        'anggaran',
        'tahun_anggaran',
        'temuan',
        'rekom',
        'status_tl_s',
        'status_tl_bs',
        'status_tl_bd',
        'status_tl_tptd',
        'jumlah',
        'setor',
        'unit_kerja_id',
        'unit_province_id',
        'catatan',
        'link_lha',
        'created_at',
        'updated_at',
    ];

    public function unit_kerja()
    {
        return $this->belongsTo(UnitKerja::class, 'unit_kerja_id', 'id');
    }

    public function unit_province()
    {
        return $this->belongsTo(UnitProvince::class, 'unit_province_id', 'id');
    }
}
