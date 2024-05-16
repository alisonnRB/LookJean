<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    use HasFactory;

    protected $fillable = [
        'nome',
        'sobrenome',
        'telefone',
        'email',
        'endereco',
        'numero',
        'complemento',
        'bairro',
        'cpf',
        'cep',
    ];
    public function Pedido()
    {
        return $this->hasMany(Pedido::class, 'pedido_id');
    }
}
