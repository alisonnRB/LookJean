<?php

namespace App\Http\Controllers\Loja;

use App\Http\Controllers\Controller;
use App\Http\Requests\CheckoutRequest;
use App\Models\Pedido;
use App\Models\Roupa;
use App\Support\Carrinho;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Checkout SIMULADO: a loja é uma demonstração. Não existe gateway de pagamento,
 * nenhum dado de cartão é pedido e nada é cobrado ou enviado.
 */
class CheckoutController extends Controller
{
    public function __construct(private Carrinho $carrinho) {}

    public function formulario(Request $request): Response|RedirectResponse
    {
        if ($this->carrinho->contar() === 0) {
            return redirect()->route('carrinho');
        }

        $cep = $request->string('cep')->toString();

        return Inertia::render('Loja/Checkout', [
            'itens' => $this->carrinho->itens(),
            'resumo' => $this->carrinho->resumo(preg_match('/^\d{5}-?\d{3}$/', $cep) ? $cep : null),
        ]);
    }

    public function finalizar(CheckoutRequest $request): RedirectResponse
    {
        $dados = $request->validated();

        $pedido = DB::transaction(function () use ($dados) {
            $itens = $this->carrinho->itens();

            if ($itens->isEmpty()) {
                throw ValidationException::withMessages(['carrinho' => 'Seu carrinho está vazio.']);
            }

            // Trava as peças para dois pedidos não venderem o mesmo estoque.
            $roupas = Roupa::whereKey($itens->pluck('roupa.id'))->lockForUpdate()->get()->keyBy('id');

            foreach ($itens->groupBy('roupa.id') as $id => $linhas) {
                $roupa = $roupas[$id];
                $pedidas = $linhas->sum('quantidade');

                if ($roupa->quantidade < $pedidas) {
                    throw ValidationException::withMessages(['carrinho' => "Estoque insuficiente para {$roupa->nome}."]);
                }

                $roupa->decrement('quantidade', $pedidas);
            }

            $subtotal = (int) $itens->sum('total');
            $frete = $this->carrinho->frete($dados['cep'], $subtotal);

            $pedido = Pedido::create([
                ...$dados,
                'codigo' => 'LJ-'.Str::upper(Str::random(12)),
                'subtotal' => $subtotal,
                'frete' => $frete,
                'total' => $subtotal + $frete,
                'status' => 'pago',
            ]);

            $pedido->itens()->createMany($itens->map(fn (array $item) => [
                'roupa_id' => $item['roupa']->id,
                'nome' => $item['roupa']->nome,
                'imagem' => $item['roupa']->imagens[0] ?? null,
                'tamanho' => $item['tamanho'],
                'quantidade' => $item['quantidade'],
                'preco' => $item['roupa']->preco_final,
            ])->all());

            return $pedido;
        });

        $this->carrinho->limpar();
        $request->session()->push('meus_pedidos', $pedido->codigo);

        return redirect()->route('pedido', $pedido->codigo)->with('sucesso', 'Pedido de demonstração registrado!');
    }
}
