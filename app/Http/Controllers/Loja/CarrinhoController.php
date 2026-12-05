<?php

namespace App\Http\Controllers\Loja;

use App\Http\Controllers\Controller;
use App\Models\Roupa;
use App\Support\Carrinho;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class CarrinhoController extends Controller
{
    public function __construct(private Carrinho $carrinho) {}

    public function index(): Response
    {
        return Inertia::render('Loja/Carrinho', [
            'itens' => $this->carrinho->itens(),
            'resumo' => $this->carrinho->resumo(),
        ]);
    }

    public function adicionar(Request $request): RedirectResponse
    {
        $dados = $this->validar($request, comQuantidade: true);
        $roupa = Roupa::findOrFail($dados['id']);
        $atual = $this->carrinho->quantidadeDe($roupa->id, $dados['tamanho']);

        $this->carrinho->definir($roupa, $dados['tamanho'], $atual + $dados['quantidade']);

        return back()->with('adicionado', $roupa->nome);
    }

    public function atualizar(Request $request): RedirectResponse
    {
        $dados = $this->validar($request, comQuantidade: true);

        $this->carrinho->definir(Roupa::findOrFail($dados['id']), $dados['tamanho'], $dados['quantidade']);

        return back();
    }

    public function remover(Request $request): RedirectResponse
    {
        $dados = $this->validar($request);

        $this->carrinho->remover($dados['id'], $dados['tamanho']);

        return back()->with('sucesso', 'Item removido do carrinho.');
    }

    private function validar(Request $request, bool $comQuantidade = false): array
    {
        $dados = $request->validate([
            'id' => ['required', 'integer'],
            'tamanho' => ['required', Rule::in(Roupa::TAMANHOS)],
            ...($comQuantidade ? ['quantidade' => ['required', 'integer', 'min:1', 'max:'.Carrinho::MAX_POR_ITEM]] : []),
        ]);

        $dados['id'] = (int) $dados['id'];

        if ($comQuantidade) {
            $dados['quantidade'] = (int) $dados['quantidade'];
        }

        return $dados;
    }
}
