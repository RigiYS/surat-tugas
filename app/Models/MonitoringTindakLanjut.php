<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MonitoringTindakLanjut extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'temuan',
        'rekom',
        'status_tl_s',
        'status_tl_bs',
        'status_tl_bd',
        'status_tl_tptd',
        'jumlah',
        'setor',
        'created_at',
        'updated_at',
    ];
}
