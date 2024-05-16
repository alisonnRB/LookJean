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
    ];

    public function pedido()
    {
        return $this->belongsTo(Pedido::class);
    }

    public function roupa()
    {
        return $this->belongsTo(Roupa::class);
    }
}
