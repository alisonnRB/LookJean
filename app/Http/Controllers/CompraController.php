<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Exception;
use App\Models\Compra;
use App\Models\Roupa;

class CompraController extends Controller
{
    //
    public function create($list, $id)
    {
        foreach ($list as $item) {
            $roupa = Roupa::find($item['id']);
            $quantidade_roupa = $roupa->quantidade - $item['quantidade'];

            if ($quantidade_roupa < 0) {
                throw new Exception("Quantidade insuficiente para a roupa.");
            }


            $roupa->update([
                'quantidade' => $quantidade_roupa,
            ]);


            Compra::create([
                'roupa_id' => $item['id'],
                'quantidade' => $item['quantidade'],
                'pedido_id' => $id,
            ]);
        }
    }

    public function delete($id){
        Compra::where('pedido_id',$id)->delete();
    }
}
