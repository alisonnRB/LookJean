<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;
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
    //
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
            'categoria' => 'required|integer',
            'imagem1' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'imagem2' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'imagem3' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'imagem4' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'imagem5' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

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

        return response()->json([
            'message' => 'Roupa adicionada com sucesso!',
        ]);
    }

    private function imagesSave($request)
    {
        $imageFields = ['imagem1', 'imagem2', 'imagem3', 'imagem4', 'imagem5'];
        $imageListName = [];

        foreach ($imageFields as $imageField) {
            if ($request->hasFile($imageField)) {
                $image = $request->file($imageField);
                $imageName = Str::uuid() . '.' . $image->getClientOriginalExtension();
                $image->storeAs('public/images/roupas', $imageName);
                $imageListName[] = $imageName;
            }
        }

        return $imageListName;
    }
}
