<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Descricao extends Model
{
    use HasFactory;

    protected $fillable = [
        'desc1',
        'desc2',
        'desc3',
        'desc4',
        'desc5',
    ];

    public function roupas()
    {
        return $this->hasMany(Roupa::class, 'descricao_id');
    }
}
