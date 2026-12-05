<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'codigo', 'nome', 'sobrenome', 'email', 'telefone', 'cep', 'endereco', 'numero', 'complemento', 'bairro', 'cidade',
    'subtotal', 'frete', 'total', 'forma_pagamento', 'status', 'codigo_rastreio',
])]
class Pedido extends Model
{
    public const STATUS = ['pago', 'enviado', 'entregue', 'cancelado'];

    public const FORMAS_PAGAMENTO = ['pix', 'boleto', 'cartao'];

    public function itens(): HasMany
    {
        return $this->hasMany(PedidoItem::class);
    }
}
