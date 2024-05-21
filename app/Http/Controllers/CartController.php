<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Roupa;

class CartController extends Controller
{
    public function read(Request $request)
    {

        $cart = $request->session()->get('cart', []);
        $cartDetails = [];
       
        foreach($cart as $itemId => $itemQuantity) {
            $roupa = Roupa::with(['tamanho', 'descricao', 'categoria'])->find($itemId);
            if($roupa) {
                $cartDetails[] = [
                    'item' => $roupa,
                    'quantidade' => $itemQuantity
                ];
            }
        }
    
        return response()->json($cartDetails);
    }

    public function add(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'quantidade' => 'required|integer|min:1'
        ]);

        $item = [
            'id' => $request->id,
            'quantidade' => $request->quantidade
        ];

        $cart = $request->session()->get('cart', []);
        $cart[$request->id] = $item;
        $request->session()->put('cart', $cart);

        return response()->json(['message' => 'Item adicionado ao carrinho!', 'cart' => $cart]);
    }

    public function remove(Request $request)
    {
        $request->validate([
            'id' => 'required|integer'
        ]);

        $cart = $request->session()->get('cart', []);
        if (isset($cart[$request->id])) {
            unset($cart[$request->id]);
            $request->session()->put('cart', $cart);
        }

        return response()->json(['message' => 'Item removido do carrinho!', 'cart' => $cart]);
    }
}
