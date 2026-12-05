<?php

namespace App\Models;

use App\Support\Imagem;
use Illuminate\Database\Eloquent\Attributes\Appends;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['categoria_id', 'nome', 'slug', 'preco', 'desconto', 'tamanhos', 'descricao', 'palavras_chave', 'quantidade', 'imagens'])]
#[Appends(['preco_final', 'imagens_urls'])]
class Roupa extends Model
{
    public const TAMANHOS = ['GG', 'XG', 'XGG', 'XLG'];

    protected function casts(): array
    {
        return [
            'preco' => 'integer',
            'desconto' => 'integer',
            'quantidade' => 'integer',
            'tamanhos' => 'array',
            'descricao' => 'array',
            'imagens' => 'array',
        ];
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    protected function precoFinal(): Attribute
    {
        return Attribute::get(fn () => (int) round($this->preco * (100 - $this->desconto) / 100));
    }

    protected function imagensUrls(): Attribute
    {
        return Attribute::get(fn () => array_map(Imagem::url(...), $this->imagens ?? []));
    }
}
