<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Models\Roupa;

use App\Http\Controllers\TamanhoController;
use App\Http\Controllers\DescricaoController;

class RoupaController extends Controller
{
    private $Tamanho;
    private $Descricao;

    public function __construct()
    {
        $this->Tamanho = new TamanhoController();
        $this->Descricao = new DescricaoController();
    }

    public function read(Request $request)
    {
        $request->validate([
            'word' => 'nullable|string',
            'categoria' => 'nullable|integer'
        ]);

        $roupas = Roupa::with(['tamanho', 'descricao', 'categoria']);

        if($request->word){
            $roupas ->where('nome', 'LIKE', "%$request->word%")
            ->orWhere('keywords', 'LIKE', "%$request->word%");
        }

        if($request->categoria){
            $roupas->where('categoria_id', $request->categoria);
        }

        $roupas = $roupas->where('quantidade', '>', 0)->get();

        return response()->json($roupas);
    }

    public function readUniq(Request $request)
    {
        $request->validate([
            'index' => 'required|integer'
        ]);

        $roupas = Roupa::where('id', $request->index)->with(['tamanho', 'descricao', 'categoria']);
        $roupas = $roupas->where('quantidade', '>', 0)->get();
        return response()->json($roupas);
    }

    public function create(Request $request)
    {
        $request->validate([
            'tamanhos' => 'required|array',
            'tamanhos.*' => 'boolean',
            'descricao' => 'required|array',
            'descricao.*' => 'string',
            'nome' => 'required|string',
            'preco' => 'required|numeric',
            'keywords' => 'required|string',
            'quantidade' => 'required|integer',
            'categoria' => 'required|integer|exists:categorias,id',
            'imagem1' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'imagem2' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'imagem3' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'imagem4' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'imagem5' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        DB::beginTransaction();

        try {
            $tamanhos = $request->input('tamanhos');
            $tamanhos_id = $this->Tamanho->create($tamanhos);

            $descricao = $request->input('descricao');
            $descricao_id = $this->Descricao->create($descricao);

            $images = $this->imagesSave($request);

            Roupa::create([
                "nome" => $request->nome,
                "preco" => $request->preco,
                "keywords" => $request->keywords,
                "tamanho_id" => $tamanhos_id,
                "descricao_id" => $descricao_id,
                "quantidade" => $request->quantidade,
                "categoria_id" => $request->categoria,
                "imagem1" => $images[0] ?? null,
                "imagem2" => $images[1] ?? null,
                "imagem3" => $images[2] ?? null,
                "imagem4" => $images[3] ?? null,
                "imagem5" => $images[4] ?? null,
            ]);

            DB::commit();

            return response()->json([
                'message' => 'Roupa adicionada com sucesso!',
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Erro ao adicionar roupa: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function imageUpdate(Request $request)
    {
        $request->validate([
            'index' => 'required|integer|exists:roupas,id',
            'imagem1' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'imagem2' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'imagem3' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'imagem4' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'imagem5' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $roupa = Roupa::findOrFail($request->index);
        $oldImages = $roupa->only(['imagem1', 'imagem2', 'imagem3', 'imagem4', 'imagem5']);
        $imagesName = $this->imagesSave($request, $oldImages);

        $roupa->update([
            'imagem1' => $imagesName[0] ?? $oldImages["imagem1"],
            'imagem2' => $imagesName[1] ?? $oldImages["imagem2"],
            'imagem3' => $imagesName[2] ?? $oldImages["imagem3"],
            'imagem4' => $imagesName[3] ?? $oldImages["imagem4"],
            'imagem5' => $imagesName[4] ?? $oldImages["imagem5"],
        ]);

        return response()->json([
            'message' => 'Imagens da roupa atualizadas com sucesso!',
        ]);
    }

    public function quantidadeUpdate(Request $request)
    {
        $request->validate([
            'index' => 'required|integer|exists:roupas,id',
            'quantidade' => 'required|integer',
        ]);

        $roupa = Roupa::findOrFail($request->index);
        $roupa->update([
            'quantidade' => $request->quantidade,
        ]);

        return response()->json([
            'message' => 'Quantidade de roupa atualizada',
        ]);

    }

    public function precoUpdate(Request $request)
    {
        $request->validate([
            'index' => 'required|integer|exists:roupas,id',
            'preco' => 'required|numeric',
        ]);

        $roupa = Roupa::findOrFail($request->index);
        $roupa->update([
            'preco' => $request->preco,
        ]);

        return response()->json([
            'message' => 'Quantidade de roupa atualizada',
        ]);
    }

    public function keywordsUpdate(Request $request)
    {
        $request->validate([
            'index' => 'required|integer|exists:roupas,id',
            'keywords' => 'required|string',
        ]);

        $roupa = Roupa::findOrFail($request->index);
        $roupa->update([
            'keywords' => $request->keywords,
        ]);

        return response()->json([
            'message' => 'Keywords de roupa atualizada',
        ]);
    }

    public function categoriaUpdate(Request $request)
    {
        $request->validate([
            'index' => 'required|integer|exists:roupas,id',
            'categoria' => 'required|integer',
        ]);

        $roupa = Roupa::findOrFail($request->index);
        $roupa->update([
            'categoria' => $request->categoria,
        ]);

        return response()->json([
            'message' => 'categoria de roupa atualizada',
        ]);
    }

    public function promotionUpdate(Request $request)
    {
        $request->validate([
            'index' => 'required|integer|exists:roupas,id',
            'promocao' => 'required|integer',
        ]);

        $roupa = Roupa::findOrFail($request->index);
        $roupa->update([
            'promocao' => $request->promocao,
        ]);

        return response()->json([
            'message' => 'Promocao de roupa atualizada',
        ]);
    }

    private function imagesSave($request, $oldImages = [])
    {
        $imageFields = ['imagem1', 'imagem2', 'imagem3', 'imagem4', 'imagem5'];
        $imageListName = [];

        foreach ($imageFields as $index => $imageField) {
            if ($request->hasFile($imageField)) {
                $image = $request->file($imageField);
                $imageName = Str::uuid() . '.' . $image->getClientOriginalExtension();
                $image->storeAs('public/images/roupas', $imageName);
                $imageListName[$index] = $imageName;

                if (isset($oldImages[$imageField])) {
                    Storage::delete('public/images/roupas/' . $oldImages[$imageField]);
                }
            } else {
                $imageListName[$index] = $oldImages[$imageField] ?? null;
            }
        }

        return $imageListName;
    }

    public function delete(Request $request)
    {
        $request->validate([
            'index' => 'required|integer|exists:roupas,id',
        ]);
        DB::beginTransaction();
        try {

            $registro = Roupa::findOrFail($request->index);
            $this->Tamanho->delete($registro->tamanho_id);
            $this->Descricao->delete($registro->descricao_id);

            $registro->delete();

            DB::commit();

            return response()->json(['message' => 'Registro excluído com sucesso!']);
        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json(['message' => 'Erro ao tentar excluir o registro: ' . $e->getMessage()], 500);
        }
    }
}
