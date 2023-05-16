<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UnitKerja extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'induk_unit_kerja_id', 'user_id', 'created_at', 'updated_at'];

    public function induk()
    {
        return $this->belongsTo(IndukUnitKerja::class, 'induk_unit_kerja_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
