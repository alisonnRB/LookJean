<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\RoupaRequest;
use App\Models\Roupa;
use App\Support\Imagem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class RoupaController extends Controller
{
    public function index(Request $request): Response
    {
        $busca = $request->string('busca')->limit(60, '')->toString();

        $roupas = Roupa::with('categoria')
            ->when($busca, fn ($q) => $q->whereLike('nome', '%'.addcslashes($busca, '%_\\').'%'))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return Inertia::render('Admin/Estoque', ['roupas' => $roupas, 'busca' => $busca]);
    }

    public function create(): Response
    {
        return $this->formulario(null);
    }

    public function edit(Roupa $roupa): Response
    {
        return $this->formulario($roupa);
    }

    public function store(RoupaRequest $request): RedirectResponse
    {
        $this->salvar($request, new Roupa);

        return redirect()->route('admin.roupas.index')->with('sucesso', 'Roupa cadastrada com sucesso!');
    }

    public function update(RoupaRequest $request, Roupa $roupa): RedirectResponse
    {
        $this->salvar($request, $roupa);

        return redirect()->route('admin.roupas.index')->with('sucesso', 'Roupa atualizada.');
    }

    public function destroy(Roupa $roupa): RedirectResponse
    {
        // Os arquivos ficam no disco: pedidos antigos ainda mostram a foto.
        $roupa->delete();

        return back()->with('sucesso', 'Roupa excluída.');
    }

    private function formulario(?Roupa $roupa): Response
    {
        return Inertia::render('Admin/RoupaForm', [
            'roupa' => $roupa,
            'tamanhos' => Roupa::TAMANHOS,
        ]);
    }

    private function salvar(RoupaRequest $request, Roupa $roupa): void
    {
        $dados = $request->validated();

        // Só aceita manter imagens que já pertencem a esta peça.
        $imagens = array_values(array_intersect($roupa->exists ? $roupa->imagens : [], $dados['manter'] ?? []));
        $novas = $request->file('novas', []);

        if (count($imagens) + count($novas) > RoupaRequest::MAX_IMAGENS) {
            throw ValidationException::withMessages(['novas' => 'Cada peça pode ter no máximo 5 imagens.']);
        }

        foreach ($novas as $arquivo) {
            $imagens[] = Imagem::salvar($arquivo, 'roupas');
        }

        $roupa->fill([
            'nome' => $dados['nome'],
            'categoria_id' => $dados['categoria_id'],
            'preco' => (int) round($dados['preco'] * 100),
            'desconto' => $dados['desconto'],
            'quantidade' => $dados['quantidade'],
            'tamanhos' => array_values(array_intersect(Roupa::TAMANHOS, $dados['tamanhos'])),
            'descricao' => array_values($dados['descricao']),
            'palavras_chave' => $dados['palavras_chave'] ?? '',
            'imagens' => $imagens,
        ]);

        if (! $roupa->exists) {
            $roupa->slug = Str::slug($dados['nome']).'-'.Str::lower(Str::random(5));
        }

        $roupa->save();
    }
}
