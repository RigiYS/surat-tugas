<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AsalSurat extends Model
{
    use HasFactory;

    protected $fillable = ['asal', 'keterangan'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
