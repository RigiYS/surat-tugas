<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MonitoringSTOperator extends Model
{
    use HasFactory;

    protected $fillable = [
        'no_st',
        'start_date',
        'end_date',
        'kegiatan',
        'lokasi',
        'file_undangan',
        'file_st',
        'created_at',
        'updated_at'
    ];

    public function users()
    {
        return $this->hasMany(MonitoringSTOperatorUsers::class, 'monitoring_s_t_operator_id', 'id');
    }

    public function kegiatan()
    {
        return $this->hasOne(MonitoringKegiatan::class, 'monitoring_s_t_operator_id', 'id');
    }

    public function anggaran()
    {
        return $this->hasMany(MonitoringAnggaran::class, 'monitoring_s_t_operator_id', 'id');
    }

    public function anggaran_non_anggaran()
    {
        return $this->hasOne(MonitoringAnggaran::class, 'monitoring_s_t_operator_id', 'id')->where('type', MonitoringAnggaran::TYPE['NON ANGGARAN']);
    }

    public function anggaran_anggaran()
    {
        return $this->hasOne(MonitoringAnggaran::class, 'monitoring_s_t_operator_id', 'id')->where('type', MonitoringAnggaran::TYPE['ANGGARAN']);
    }
}
