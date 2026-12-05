<?php

namespace App\Http\Middleware;

use App\Models\Categoria;
use App\Models\Midia;
use App\Support\Carrinho;
use Illuminate\Http\Request;
use Inertia\Middleware;

class CompartilharDados extends Middleware
{
    protected $rootView = 'app';

    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            // Só o nome de usuário vai para o navegador.
            'adm' => fn () => $request->user()?->only('usuario'),
            'carrinhoTotal' => fn () => app(Carrinho::class)->contar(),
            'categorias' => fn () => Categoria::orderBy('id')->get(['id', 'nome', 'slug', 'genero', 'imagem', 'destaque']),
            'midias' => fn () => Midia::first()?->only('telefone', 'whatsapp', 'instagram', 'facebook', 'email'),
            'flash' => [
                'sucesso' => fn () => $request->session()->get('sucesso'),
                'erro' => fn () => $request->session()->get('erro'),
                'adicionado' => fn () => $request->session()->get('adicionado'),
            ],
        ];
    }
}
