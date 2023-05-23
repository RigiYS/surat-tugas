<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Role extends Model
{
    use HasFactory;

    const TYPE = [
        'inspectorat' => 'Inspektorat',
        'operator' => 'Operator',
        'User' => 'User',
    ];

    protected $fillable = ['name', 'user_id'];
}
