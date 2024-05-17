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

            $token = $adm->createToken('AuthToken')->plainTextToken;

            return response()->json([
                'data' => $token,
            ]);
        }

        return response()->json([
            'error' => 'Credenciais inválidas',
        ], 401);
    }


    public function logout(Request $request)
    {

        $adm = $request->user('sanctum');

        if ($adm) {
            $adm->tokens()->delete();

            return response()->json([
                'message' => 'Logout realizado com sucesso',
            ]);
        }

        return response()->json([
            'error' => 'Usuário não autenticado',
        ], 401);
    }

    public function me(Request $request){
        $adm = $request->user('sanctum');
        if($adm){
            return response()->json([
                'message' => 'Usuário autenticado',
            ]);
        }

        return response()->json([
            'error' => 'Usuário não autenticado',
        ], 401);
    }
}
