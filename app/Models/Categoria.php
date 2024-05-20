<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    use HasFactory;

    protected $fillable = [
        'nome',
        'imagem',
        'genero',
        'status',
    ];

    public function roupas()
    {
        return $this->hasMany(Roupa::class, 'categoria_id');
    }
}
