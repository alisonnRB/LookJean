<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Compra extends Model
{
    use HasFactory;

    protected $fillable = [
        'pedido_id',
        'roupa_id',
        'quantidade'
    ];

    public function pedido()
    {
        return $this->belongsTo(Pedido::class, 'pedido_id');
    }

    public function roupa()
    {
        return $this->belongsTo(Roupa::class, 'roupa_id');
    }
}
