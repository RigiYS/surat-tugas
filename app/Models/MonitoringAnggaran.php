<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MonitoringAnggaran extends Model
{
    use HasFactory;

    const TYPE = [
        'ANGGARAN' => 'Anggaran',
        'NON_ANGGARAN' => 'Non Anggaran',
        'NON ANGGARAN' => 'Non Anggaran',
    ];

    protected $fillable = [
        'monitoring_s_t_operator_id',
        'type',
        'tim_anggaran_id',
        'nomor_akun_id',
        'anggaran',
        'realisasi',
        'cara_bayar_id',
        'note',
        'status_keuangan',
        'kppn_sp2d'
    ];

    public function monitoring_st_operator()
    {
        return $this->belongsTo(MonitoringSTOperator::class, 'monitoring_s_t_operator_id', 'id');
    }

    public function tim_anggaran()
    {
        return $this->belongsTo(TimAnggaran::class);
    }

    public function nomor_akun()
    {
        return $this->belongsTo(NomorAkun::class);
    }

    public function cara_bayar()
    {
        return $this->belongsTo(CaraBayar::class);
    }
}
