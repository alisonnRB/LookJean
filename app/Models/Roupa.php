<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Roupa extends Model
{
    use HasFactory;

    protected $fillable = [
        'nome',
        'preco',
        'desconto',
        'keywords',
        'quantidade',
        'imagem1',
        'imagem2',
        'imagem3',
        'imagem4',
        'imagem5',
        'descricao_id',
        'tamanho_id',
        'categoria_id',
    ];

    public function descricao()
    {
        return $this->belongsTo(Descricao::class, 'descricao_id');
    }

    public function tamanho()
    {
        return $this->belongsTo(Tamanho::class, 'tamanho_id');
    }

    public function catalogo()
    {
        return $this->belongsTo(Catalogo::class, 'catalogo_id');
    }

}
