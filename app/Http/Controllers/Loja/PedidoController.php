<?php

namespace App\Http\Controllers\Loja;

use App\Http\Controllers\Controller;
use App\Models\Pedido;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class PedidoController extends Controller
{
    public function formulario(): Response
    {
        return Inertia::render('Loja/Acompanhar');
    }

    /** Exige código E e-mail: conhecer só um deles não revela nada. */
    public function buscar(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'codigo' => ['required', 'string', 'max:20'],
            'email' => ['required', 'email', 'max:120'],
        ]);

        $pedido = Pedido::where('codigo', Str::upper(trim($dados['codigo'])))->first();

        if (! $pedido || Str::lower($pedido->email) !== Str::lower($dados['email'])) {
            throw ValidationException::withMessages(['codigo' => 'Não encontramos um pedido com esses dados.']);
        }

        $request->session()->push('meus_pedidos', $pedido->codigo);

        return redirect()->route('pedido', $pedido->codigo);
    }

    public function mostrar(Request $request, Pedido $pedido): Response
    {
        // 404, e não 403, para não confirmar que o código existe.
        abort_unless(in_array($pedido->codigo, $request->session()->get('meus_pedidos', []), true), 404);

        return Inertia::render('Loja/Pedido', ['pedido' => $pedido->load('itens')]);
    }
}
