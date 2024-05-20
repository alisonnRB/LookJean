<?php

namespace App\Http\Controllers;

use App\Models\Tamanho;

class TamanhoController extends Controller
{
    //
    public function create($list){
        $tamanho = Tamanho::create([
            'gg' => $list[0],
            'xg' => $list[1],
            'xgg' => $list[2],
            'xlg' => $list[3],
        ]);

        return $tamanho->id;
    }
}
