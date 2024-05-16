<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Envio extends Model
{
    use HasFactory;

    protected $fillable = [
        'pedido_id',
        'status',
        'codigo',
    ];

    public function Pedido()
    {
        return $this->belongsTo(Pedido::class, 'pedido_id');
    }
}
