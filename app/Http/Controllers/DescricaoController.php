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
}
