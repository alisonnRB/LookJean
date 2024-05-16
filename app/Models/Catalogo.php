<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Catalogo extends Model
{
    use HasFactory;
    protected $fillable = [
        'imagem1',
        'imagem2',
        'imagem3',
        'imagem4',
        'imagem5',
    ];
}
