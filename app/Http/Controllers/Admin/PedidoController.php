<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class PedidoController extends Controller
{
    public function index(Request $request): Response
    {
        $status = $request->string('status')->toString();
        $status = in_array($status, Pedido::STATUS, true) ? $status : null;

        return Inertia::render('Admin/Pedidos', [
            'pedidos' => Pedido::with('itens')
                ->when($status, fn ($q) => $q->where('status', $status))
                ->latest('id')
                ->paginate(15)
                ->withQueryString(),
            'status' => $status,
        ]);
    }

    public function atualizar(Request $request, Pedido $pedido): RedirectResponse
    {
        $dados = $request->validate([
            'status' => ['required', Rule::in(Pedido::STATUS)],
            'codigo_rastreio' => ['nullable', 'required_if:status,enviado', 'string', 'max:40'],
        ]);

        $pedido->update($dados);

        return back()->with('sucesso', "Pedido {$pedido->codigo} atualizado.");
    }
}
