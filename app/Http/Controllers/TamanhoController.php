<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Tamanho;

class TamanhoController extends Controller
{
    //
    public function create($list)
    {
        $tamanho = Tamanho::create([
            'gg' => $list[0],
            'xg' => $list[1],
            'xgg' => $list[2],
            'xlg' => $list[3],
        ]);

        return $tamanho->id;
    }

    public function update(Request $request)
    {
        $request->validate([
            'index' => 'required|integer',
            'tamanhos' => 'required|array',
            'tamanhos.*' => 'boolean',
        ]);

        $Tamanho = Tamanho::findOrFail($request->index);
        $newTamanho = $request->input('tamanhos');

        $Tamanho->update([
            'gg' => $newTamanho[0],
            'xg' => $newTamanho[1],
            'xgg' => $newTamanho[2],
            'xlg' => $newTamanho[3],
        ]);

        return response()->json([
            'message' => 'Tamanho de roupa atuzalizado com sucesso!',
        ]);
    }

    public function delete($index){
        
        $tamanho = Tamanho::findOrFail($index);
        $tamanho->delete();

    }
}
