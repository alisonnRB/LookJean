<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use App\Models\Compra;
use App\Models\Envio;
use App\Models\Cliente;
use App\Models\Pedido;

use App\Http\Controllers\PedidoController;
use Illuminate\Support\Facades\DB;

class EnvioController extends Controller
{
    private $pedidoController;

    public function __construct(PedidoController $pedidoController)
    {
        $this->pedidoController = $pedidoController;
    }

    public function read()
    {
        $envios = Envio::with([
            'pedido',
            'pedido.cliente',
        ])->get()->map(function ($envio) {
            $envio->pedido->compras = Compra::where('pedido_id', $envio->pedido_id)->with([
                'roupa',
                'roupa.descricao',
                'roupa.tamanho',
            ])->get();
            return $envio;
        });

        return response()->json([
            "pedidos" => $envios,
        ]);
    }

    public function readCpf(Request $request)
    {
        $request->validate([
            "cpf" => "required|string",
        ]);

        $cliente = Cliente::where('cpf', $request->cpf)->first();

        if (!$cliente) {
            return response()->json([
                "message" => "Cliente não encontrado",
            ], 404);
        }

        $pedido = Pedido::where('cliente_id', $cliente->id)->first();

        $envios = Envio::where('pedido_id', $pedido->id)->with([
            'pedido',
            'pedido.cliente',
        ])->get()->map(function ($envio) {
            $envio->pedido->compras = Compra::where('pedido_id', $envio->pedido_id)->with([
                'roupa',
                'roupa.descricao',
                'roupa.tamanho',
            ])->get();
            return $envio;
        });


        return response()->json([
            "pedidos" => $envios,
        ]);
    }

    public function send(Request $request)
    {
        $request->validate([
            "envio_id" => "required|integer",
            "codigo" => "required|string",
        ]);

        try {
            $envio = Envio::find($request->input('envio_id'));
            if ($envio) {
                $envio->codigo = $request->input("codigo");
                $envio->status = "a caminho";
                $envio->save();

                return response()->json([
                    "message" => "Envio atualizado com sucesso",
                ], 200);
            } else {
                return response()->json([
                    "error" => "Registro de envio não encontrado",
                ], 404);
            }
        } catch (Exception $e) {
            return response()->json([
                "error" => "Erro ao atualizar o envio",
                "message" => $e->getMessage(),
            ], 500);
        }
    }

    public function receive(Request $request)
    {
        $request->validate([
            "envio_id" => "required|integer",
        ]);

        DB::beginTransaction();

        try {
            $envio = Envio::findOrFail($request->input("envio_id"));
            $envio->delete();
            $this->pedidoController->delete($envio->pedido_id);

            DB::commit();

            return response()->json([
                "message" => "Operação concluída com sucesso",
            ], 200);
        } catch (Exception $e) {
            DB::rollBack();
            return response()->json([
                "error" => "Erro ao deletar o envio",
                "message" => $e->getMessage(),
            ], 500);
        }
    }
}