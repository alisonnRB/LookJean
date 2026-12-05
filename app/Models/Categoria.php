<?php

namespace App\Models;

use App\Support\Imagem;
use Illuminate\Database\Eloquent\Attributes\Appends;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['nome', 'slug', 'genero', 'imagem', 'destaque'])]
#[Appends(['imagem_url'])]
class Categoria extends Model
{
    public const GENEROS = ['feminino', 'masculino'];

    protected function casts(): array
    {
        return ['destaque' => 'boolean'];
    }

    public function roupas(): HasMany
    {
        return $this->hasMany(Roupa::class);
    }

    protected function imagemUrl(): Attribute
    {
        return Attribute::get(fn () => Imagem::url($this->imagem));
    }
}
