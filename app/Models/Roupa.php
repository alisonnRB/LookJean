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

    public function tamanho()
    {
        return $this->belongsTo(Tamanho::class);
    }

    public function descricao()
    {
        return $this->belongsTo(Descricao::class);
    }

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    public function compras()
    {
        return $this->hasMany(Compra::class, 'roupa_id');
    }

}
