<?php

namespace App\Models;

use App\Support\Imagem;
use Illuminate\Database\Eloquent\Attributes\Appends;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['roupa_id', 'nome', 'imagem', 'tamanho', 'quantidade', 'preco'])]
#[Appends(['imagem_url'])]
class PedidoItem extends Model
{
    protected $table = 'pedido_itens';

    public $timestamps = false;

    protected function imagemUrl(): Attribute
    {
        return Attribute::get(fn () => Imagem::url($this->imagem));
    }
}
