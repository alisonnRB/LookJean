<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    //

    public function login(Request $request){
        return response()->json([
            'data' => 'logado',
        ]);
    }

    public function logout(Request $request){
        return response()->json([
            'data' => 'deslogado',
        ]);
    }
}
