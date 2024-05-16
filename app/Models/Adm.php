<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Adm extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'cpf',
        'senha',
    ];

    protected $hidden = [
        'senha',
    ];
}
