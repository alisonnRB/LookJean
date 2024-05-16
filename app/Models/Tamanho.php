<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Tamanho extends Model
{
    use HasFactory;

    protected $fillable = [
      'gg',
      'xg',
      'xgg',
      'xlg',  
    ];

    public function roupas()
    {
        return $this->hasMany(Roupa::class, 'tamanho_id');
    }
}
