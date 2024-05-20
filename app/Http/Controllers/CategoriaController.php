<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categoria;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class CategoriaController extends Controller
{
    //
    public function Read()
    {
        $categorias = Categoria::select('nome', 'imagem', 'genero')->get('');
        return $categorias;
    }

    public function update(Request $request)
    {
        $request->validate([
            'imagem' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $nome = $request->only('nome');
        $image = $request->only('imagem');

        $image = $request->file('imagem');

        if (!$request->index) {
            return response()->json([
                'error' => 'Erro de Request',
            ], 401);
        }

        if ($image) {
            $this->imageUpdate($image, $request->index);
        }

        if ($nome) {
            $this->nameUpdate($nome, $request->index);
        }

        return response()->json([
            'message' => 'Categoria atualizada com sucesso!',
        ]);
    }

    private function imageUpdate($image, $index)
    {
        $imageName = Str::uuid() . '.' . $image->getClientOriginalExtension();
        $image->storeAs('public/images/categoria', $imageName);

        $categoria = Categoria::find($index);
        if ($categoria && $categoria->imagem) {
            Storage::delete('public/images/categoria/' . $categoria->imagem);
        }

        Categoria::where('id', $index)->update([
            'imagem' => $imageName,
        ]);
    }

    private function nameUpdate($nome, $index)
    {
        Categoria::where('id', $index)->update([
            'nome' => $nome,
        ]);
    }
}
