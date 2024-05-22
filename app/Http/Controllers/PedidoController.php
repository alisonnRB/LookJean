<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Pedido;

use App\Http\Controllers\ClienteController;
use App\Http\Controllers\CompraController;



class PedidoController extends Controller
{
    private $Cliente;
    private $Compra;

    public function __construct()
    {
        $this->Cliente = new ClienteController;
        $this->Compra = new CompraController;
    }
    //
    public function create(Request $request)
    {
        $request->validate([
            'nome' => 'required|string',
            'sobrenome' => 'required|string',
            'telefone' => 'required|string',
            'email' => 'required|string|email',
            'endereco' => 'required|string',
            'numero' => 'required|string',
            'complemento' => 'nullable|string',
            'bairro' => 'required|string',
            'cpf' => 'required|string',
            'cep' => 'required|string',
            'frete' => 'required|numeric',
            'compra' => 'required|array',
            'compra.*.id' => 'required|integer',
            'compra.*.quantidade' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();

        try {
            $cliente = $request->only(['nome', 'sobrenome', 'endereco', 'telefone', 'email', 'complemento', 'numero', 'bairro', 'cpf', 'cep']);
            $cliente = $this->Cliente->create($cliente);

            $pedido = Pedido::create([
                'frete' => $request->input('frete'),
                'cliente_id' => $cliente,
            ]);

            $this->Compra->create($request->input('compra'), $pedido->id);

            DB::commit();

            return response()->json([
                'message' => 'Pedido Feito',
            ]);


        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Erro ao adicionar roupa: ' . $e->getMessage(),
            ], 500);
        }

    }

}
