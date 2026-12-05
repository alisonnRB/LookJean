<?php

namespace App\Http\Controllers\Loja;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Destaque;
use App\Models\Roupa;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;
use Inertia\Response;

class VitrineController extends Controller
{
    private const ORDENS = ['recentes', 'menor_preco', 'maior_preco', 'nome'];

    public function home(): Response
    {
        return Inertia::render('Loja/Home', [
            'destaques' => Destaque::orderBy('posicao')->get(),
            'novidades' => $this->disponiveis()->latest('id')->take(8)->get(),
            'promocoes' => $this->disponiveis()->where('desconto', '>', 0)->orderByDesc('desconto')->take(4)->get(),
        ]);
    }

    public function catalogo(Request $request): Response
    {
        $filtros = $request->validate([
            'busca' => ['nullable', 'string', 'max:60'],
            'genero' => ['nullable', Rule::in(Categoria::GENEROS)],
            'categoria' => ['nullable', 'string', 'max:80'],
            'tamanho' => ['nullable', Rule::in(Roupa::TAMANHOS)],
            'promocao' => ['nullable', 'boolean'],
            'ordem' => ['nullable', Rule::in(self::ORDENS)],
        ]);

        $consulta = $this->disponiveis();

        if ($busca = $filtros['busca'] ?? null) {
            $termo = '%'.addcslashes($busca, '%_\\').'%';
            $consulta->where(fn (Builder $q) => $q
                ->whereLike('nome', $termo)
                ->orWhereLike('palavras_chave', $termo));
        }

        if ($genero = $filtros['genero'] ?? null) {
            $consulta->whereRelation('categoria', 'genero', $genero);
        }

        if ($categoria = $filtros['categoria'] ?? null) {
            $consulta->whereRelation('categoria', 'slug', $categoria);
        }

        if ($tamanho = $filtros['tamanho'] ?? null) {
            $consulta->whereJsonContains('tamanhos', $tamanho);
        }

        if ($filtros['promocao'] ?? false) {
            $consulta->where('desconto', '>', 0);
        }

        $precoFinal = 'preco * (100 - desconto)';

        match ($filtros['ordem'] ?? 'recentes') {
            'menor_preco' => $consulta->orderByRaw("$precoFinal asc"),
            'maior_preco' => $consulta->orderByRaw("$precoFinal desc"),
            'nome' => $consulta->orderBy('nome'),
            default => $consulta->latest('id'),
        };

        return Inertia::render('Loja/Catalogo', [
            'roupas' => $consulta->orderByDesc('id')->paginate(12)->withQueryString(),
            'filtros' => (object) array_filter($filtros),
            'tamanhos' => Roupa::TAMANHOS,
        ]);
    }

    public function produto(Roupa $roupa): Response
    {
        $roupa->load('categoria');

        $semelhantes = $this->disponiveis()
            ->whereKeyNot($roupa->id)
            ->whereRelation('categoria', 'genero', $roupa->categoria->genero)
            ->orderByRaw('categoria_id = ? desc', [$roupa->categoria_id])
            ->latest('id')
            ->take(4)
            ->get();

        return Inertia::render('Loja/Produto', [
            'roupa' => $roupa,
            'semelhantes' => $semelhantes,
            'tamanhos' => Roupa::TAMANHOS,
        ]);
    }

    private function disponiveis(): Builder
    {
        return Roupa::query()->with('categoria')->where('quantidade', '>', 0);
    }
}
