<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Destaque;
use App\Support\Imagem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class DestaqueController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Destaques', [
            'destaques' => Destaque::orderBy('posicao')->get(),
            'posicoes' => Destaque::POSICOES,
        ]);
    }

    public function salvar(Request $request, int $posicao): RedirectResponse
    {
        abort_unless($posicao >= 1 && $posicao <= Destaque::POSICOES, 404);

        $destaque = Destaque::firstWhere('posicao', $posicao) ?? new Destaque(['posicao' => $posicao]);

        $dados = $request->validate([
            'titulo' => ['required', 'string', 'max:120'],
            // Apenas caminhos internos: bloqueia "javascript:" e redirecionamento para fora.
            'link' => ['required', 'string', 'max:200', 'regex:#^/(?![/\\\\])[^\s\\\\]*$#'],
            'imagem' => [$destaque->exists ? 'nullable' : 'required', ...Imagem::REGRAS],
        ]);

        if ($arquivo = $request->file('imagem')) {
            $anterior = $destaque->exists ? $destaque->imagem : null;
            $destaque->imagem = Imagem::salvar($arquivo, 'destaques');
            Imagem::apagar($anterior);
        }

        $destaque->fill(['titulo' => $dados['titulo'], 'link' => $dados['link']])->save();

        return back()->with('sucesso', "Destaque {$posicao} salvo.");
    }

    public function remover(int $posicao): RedirectResponse
    {
        $destaque = Destaque::where('posicao', $posicao)->firstOrFail();
        Imagem::apagar($destaque->imagem);
        $destaque->delete();

        return back()->with('sucesso', "Destaque {$posicao} removido.");
    }
}
