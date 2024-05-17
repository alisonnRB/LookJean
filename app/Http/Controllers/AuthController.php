<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Adm;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    //

    public function login(Request $request)
    {
        $credentials = $request->only('usuario', 'cpf', 'senha');
        $adm = Adm::where('usuario', $credentials['usuario'])->first();

        if ($adm && Hash::check($credentials['senha'], $adm->senha)) {
            // return response()->json([
            //     'data' => [$adm, 'sim'],
            // ]);
        }

        return response()->json([
            'error' => 'Credenciais inválidas',
        ], 401);
    }


    public function logout(Request $request)
    {
        return response()->json([
            'data' => 'deslogado',
        ]);
    }
}
