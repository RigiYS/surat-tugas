<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubKategoriPengawasan extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'kategori_pengawasan_id', 'user_id', 'created_at', 'updated_at'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function kategori_pengawasan()
    {
        return $this->belongsTo(KategoriPengawasan::class, 'kategori_pengawasan_id', 'id');
    }
}
