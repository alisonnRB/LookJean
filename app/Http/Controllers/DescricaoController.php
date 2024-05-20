<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Descricao;

class DescricaoController extends Controller
{
    //
    public function create($list){
        $descricao = Descricao::create([
            'desc1' => $list[0],
            'desc2' => $list[1],
            'desc3' => $list[2],
            'desc4' => $list[3],
            'desc5' => $list[4],
        ]);
        

        return $descricao->id;
    }

    
    public function update(Request $request)
    {
        $request->validate([
            'index' => 'required|integer',
            'descricao' => 'required|array',
            'descricao.*' => 'string',
        ]);

        $Descricao = Descricao::findOrFail($request->index);
        $newDescricao = $request->input('descricao');

        $Descricao->update([
            'desc1' => $newDescricao[0],
            'desc2' => $newDescricao[1],
            'desc3' => $newDescricao[2],
            'desc4' => $newDescricao[3],
            'desc5' => $newDescricao[3],
        ]);

        return response()->json([
            'message' => 'Descricao de roupa atuzalizado com sucesso!',
        ]);
    }

    public function delete($index){
        
        $descricao = Descricao::findOrFail($index);
        $descricao->delete();

    }
}
