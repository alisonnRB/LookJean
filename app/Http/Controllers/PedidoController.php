<?php

namespace App\Http\Controllers;

use App\Models\Compra;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

use Illuminate\Support\Facades\DB;
use App\Models\Pedido;
use App\Models\Envio;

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

    public function read(){
        $pedido = Compra::with([
            'roupa',
            'roupa.descricao',
            'roupa.tamanho',
            'pedido.cliente',
        ])
        ->get();

        return response()->json([
            "pedidos" => $pedido,
        ]);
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
                'id' => $pedido->id,
            ]);


        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Erro ao adicionar roupa: ' . $e->getMessage(),
            ], 500);
        }

    }

    public function pay(Request $request)
    {
        $request->validate([
            "pedido_id" => "required|integer",
        ]);

        $pedidoId = $request->input('pedido_id');
        $pedido = Compra::where('pedido_id', $pedidoId)
            ->with([
                'roupa',
                'roupa.descricao',
                'roupa.tamanho',
                'pedido.cliente',
            ])
            ->get();

        $cliente = $pedido[0]["pedido"]["cliente"];
        $items = [];
        foreach ($pedido as $item) {
            $unit = [
                "title" => $item->roupa->nome,
                "description" => $item->roupa->descricao->desc1 . ", " . $item->roupa->descricao->desc2 . ", " .
                    $item->roupa->descricao->desc3 . ", " . $item->roupa->descricao->desc4 . ", " . $item->roupa->descricao->desc5 . ".",
                "picture_url" => env("APP_URL") . "/" . $item->roupa->imagem1,
                "category_id" => "roupas",
                "quantity" => $item->quantidade,
                "currency_id" => "BRL",
                "unit_price" => ($item->roupa->preco * $item->quantidade) - ((($item->roupa->desconto / 100) * $item->roupa->preco) * $item->quantidade)
            ];
            array_push($items, $unit);
        }

        $items[] = [
            "title" => "Frete",
            "description" => "Custo do frete",
            "category_id" => "frete",
            "quantity" => 1,
            "currency_id" => "BRL",
            "unit_price" => floatval($pedido[0]["pedido"]["frete"])
        ];

        $body = [
            "back_urls" => [
                "success" => "https://google.com/success",
                "pending" => "https://google.com/pending",
                "failure" => "https://google.com/failure"
            ],
            "external_reference" => $pedidoId,
            "notification_url" => env('APP_URL') . "/api/pedido/" . env('ROUTE_PATH'),
            "auto_return" => "approved",
            "items" => $items,
            "payer" => [
                "phone" => [
                    "area_code" => "",
                    "number" => $cliente->telefone
                ],
                "address" => [
                    "zip_code" => $cliente->cep,
                    "street_name" => $cliente->endereco,
                    "street_number" => $cliente->numero
                ],
                "email" => $cliente->email,
                "identification" => [
                    "number" => $cliente->cpf,
                    "type" => "cpf"
                ],
                "name" => $cliente->nome,
                "surname" => $cliente->sobrenome,
            ],
        ];
        $this->send($pedidoId);

        $response = Http::withHeaders([
            'Authorization' => 'Bearer' . " " . env('MERCADOPAGO_TOKEN'),
            'Accept' => 'application/json',
        ])->post(env('MERCADOPAGO_URL'), $body);

        if ($response->successful()) {
            return response()->json([
                "pedido" => $response->json()
            ]);
        } else {
            return response()->json([
                "message" => "Erro na comunicação com o MercadoPago",
                "error" => $response->body()
            ], $response->status());
        }
    }

    public function state(Request $request)
    {
        $data = $request->all();

        if (isset($data['type']) && $data['type'] == 'payment') {

            $externalReference = $data['data']['external_reference'];

            $pedido = Pedido::find($externalReference);

            if ($pedido) {
                $pedido->status = 'pago';
                $pedido->save();

                $this->send($externalReference);
            }
        }
    }
    private function send($id){
        Envio::create([
            "pedido_id" => $id
        ]);
    }

    public function delete($id){
        $pedido = Pedido::findOrFail($id);

        $this->Compra->delete($id);
    
        $pedido->delete();

        $this->Cliente->delete($pedido->cliente_id);
    }

}
