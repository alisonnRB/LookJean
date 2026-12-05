<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use App\Models\PedidoItem;
use App\Models\Roupa;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Inertia\Response;

class VendaController extends Controller
{
    public function __invoke(): Response
    {
        $validos = Pedido::where('status', '!=', 'cancelado');

        $porCategoria = DB::table('pedido_itens')
            ->join('pedidos', 'pedidos.id', '=', 'pedido_itens.pedido_id')
            ->join('roupas', 'roupas.id', '=', 'pedido_itens.roupa_id')
            ->join('categorias', 'categorias.id', '=', 'roupas.categoria_id')
            ->where('pedidos.status', '!=', 'cancelado')
            ->groupBy('categorias.id', 'categorias.nome', 'categorias.genero')
            ->select('categorias.nome', 'categorias.genero', DB::raw('sum(pedido_itens.quantidade) as itens'))
            ->orderByDesc('itens')
            ->get();

        return Inertia::render('Admin/Vendas', [
            'pedidos' => (clone $validos)->count(),
            'arrecadado' => (int) (clone $validos)->sum('total'),
            'itensVendidos' => (int) PedidoItem::whereIn('pedido_id', (clone $validos)->select('id'))->sum('quantidade'),
            'estoque' => (int) Roupa::sum('quantidade'),
            'porCategoria' => $porCategoria,
        ]);
    }
}
