<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    const JABATAN_DALAM_TIM = [
        'technical' => 'Pengendali Teknis',
        'leader' => 'Ketua',
        'member' => 'Anggota'
    ];

    const GOLONGAN = [
        'I' => 'I',
        'II' => 'II',
        'III' => 'III',
        'IV' => 'IV',
        'IA' => 'IA',
        'IIA' => 'IIA',
        'IIIA' => 'IIIA',
        'IVA' => 'IVA',
        'IB' => 'IB',
        'IIB' => 'IIB',
        'IIIB' => 'IIIB',
        'IVB' => 'IVB',
        'IC' => 'IC',
        'IIC' => 'IIC',
        'IIIC' => 'IIIC',
        'IVC' => 'IVC',
        'ID' => 'ID',
        'IID' => 'IID',
        'IIID' => 'IIID',
        'IVD' => 'IVD',
        'IE' => 'IE',
        'IIE' => 'IIE',
        'IIIE' => 'IIIE',
        'IVE' => 'IVE',
    ];

    const STATUS_PEGAWAI = [
        'PNS' => 'PNS',
        'PPPK' => 'PPPK',
        'PTT' => 'PTT',
    ];

    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var string[]
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'nip',
        'jabatan_dalam_tim',
        'photo',
        'golongan',
        'unit_kerja_id',
        'jabatan_id',
        'status_pegawai',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function unit_kerja()
    {
        return $this->belongsTo(UnitKerja::class);
    }

    public function jabatan()
    {
        return $this->belongsTo(Jabatan::class);
    }

    public function roles()
    {
        return $this->hasMany(Role::class);
    }
}
