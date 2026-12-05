<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Support\Imagem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class CategoriaController extends Controller
{
    public function index(): Response
    {
        // A lista de categorias já é compartilhada com todas as páginas.
        return Inertia::render('Admin/Categorias');
    }

    public function atualizar(Request $request, Categoria $categoria): RedirectResponse
    {
        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:60'],
            'imagem' => ['nullable', ...Imagem::REGRAS],
        ]);

        if ($arquivo = $request->file('imagem')) {
            $anterior = $categoria->imagem;
            $categoria->imagem = Imagem::salvar($arquivo, 'categorias');
            Imagem::apagar($anterior);
        }

        $categoria->nome = $dados['nome'];
        $categoria->save();

        return back()->with('sucesso', 'Categoria atualizada.');
    }
}
