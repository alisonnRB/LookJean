<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Catalogo;
use Illuminate\Support\Facades\Storage;

class CatalogoController extends Controller
{
    public function read(){
        $catalogo = Catalogo::select('imagem')->get();

        return response()->json([
            'data' => $catalogo,
        ]);
    }

    public function update(Request $request)
    {

        $request->validate([
            'imagem' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $image = $request->file('imagem');

        if (!$request->index && !$image) {
            return response()->json([
                'error' => 'Erro de Request',
            ], 401);
        }

        $imageName = Str::uuid() . '.' . $image->getClientOriginalExtension();
        $image->storeAs('public/images/catalogo', $imageName);

        $catalogo = Catalogo::find($request->index);
        if ($catalogo && $catalogo->imagem) {
            Storage::delete('public/images/catalogo/' . $catalogo->imagem);
        }

        Catalogo::where('id', $request->index)->update([
            'imagem' =>  $imageName,
        ]);

        return response()->json([
            'message' => 'Catalogo atualizado com sucesso!',
        ]);
    }
}