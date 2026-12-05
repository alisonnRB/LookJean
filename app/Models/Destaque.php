<?php

namespace App\Models;

use App\Support\Imagem;
use Illuminate\Database\Eloquent\Attributes\Appends;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['posicao', 'imagem', 'titulo', 'link'])]
#[Appends(['imagem_url'])]
class Destaque extends Model
{
    public const POSICOES = 5;

    protected function imagemUrl(): Attribute
    {
        return Attribute::get(fn () => Imagem::url($this->imagem));
    }
}
