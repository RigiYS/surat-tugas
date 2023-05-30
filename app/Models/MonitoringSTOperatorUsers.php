<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MonitoringSTOperatorUsers extends Model
{
    use HasFactory;

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function monitoring_operator()
    {
        return $this->belongsTo(MonitoringSTOperator::class, 'monitoring_s_t_operator_id', 'id');
    }
}
