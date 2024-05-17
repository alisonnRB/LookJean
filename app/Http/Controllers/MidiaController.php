<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Midia;

class MidiaController extends Controller
{
    //

    public function read(){
        $midias = Midia::select('telefone', 'facebook', 'instagran', 'email')->where('id', 1)->get();

        return response()->json([
            'data' => $midias,
        ]);
    }

    public function update(Request $request)
    {
        $midias = $request->only('telefone', 'facebook', 'instagran', 'email');
        if (!$midias) {
            return response()->json([
                'error' => 'Erro de Request',
            ], 401);
        }

        Midia::where('id', 1)->update([
            'telefone' =>  $midias['telefone'],
            'facebook' =>  $midias['facebook'],
            'instagran' =>  $midias['instagran'],
            'email' =>  $midias['email'],
        ]);

        return response()->json([
            'message' => 'Midias atualizadas com sucesso!',
        ]);
    }
}
