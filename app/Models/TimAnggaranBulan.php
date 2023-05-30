<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TimAnggaranBulan extends Model
{
    use HasFactory;

    protected $fillable = ['tim_anggaran_id', 'month', 'year', 'anggaran'];

    public function tim_anggaran()
    {
        return $this->belongsTo(TimAnggaran::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
