<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MonitoringKegiatan extends Model
{
    use HasFactory;

    protected $fillable = [
        'monitoring_s_t_operator_id',
        'file_kegiatan',
        'file_rahasia'
    ];

    public function monitoring_st_operator()
    {
        return $this->belongsTo(MonitoringSTOperator::class, 'monitoring_s_t_operator_id', 'id');
    }

    public function tim_anggaran()
    {
        return $this->belongsTo(TimAnggaran::class, 'tim_anggaran_id', 'id');
    }
}
