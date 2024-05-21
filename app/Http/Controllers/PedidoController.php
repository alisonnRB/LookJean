<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Pedido;
use App\Models\Compra;

use App\Http\Controllers\ClienteController;
use App\Http\Controllers\CompraController;


use PagSeguro\Configuration\Configure;
use PagSeguro\Domains\Requests\Payment;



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

    // public function payment(Request $request){

    //     $request->validate([
    //         'payment_method' => 'required|string|in:card,boleto,pix',
    //         'pedido' => 'required|id',
    //     ]);

    //     $paymentMethod = $request->input('payment_method');
    //     $pedido = Compra::with(['pedido', 'cliente'])->where('id', $request->input('id') );
    
    //     // Processa o pagamento
    //     switch ($paymentMethod) {
    //         case 'card':
    //             return $this->processCardPayment($pedido, $request);
    //         case 'boleto':
    //             return $this->processBoletoPayment($pedido, $request);
    //         case 'pix':
    //             return $this->processPixPayment($pedido, $request);
    //         default:
    //             return response()->json(['error' => 'Método de pagamento inválido.'], 400);
    //     }

    // }
    
    // private function processCardPayment($pedido, Request $request)
    // {
    //     $request->validate([
    //         'card_number' => 'required|string',
    //         'card_expiry_date' => 'required|string',
    //         'card_cvv' => 'required|string',
    //         'card_holder_name' => 'required|string',
    //         'card_holder_birthdate' => 'required|date',
    //         'card_holder_cpf' => 'required|string',
    //         'card_token' => 'required|string',
    //     ]);

    //     // Configurar o ambiente do PagSeguro
    //     $payment = new Payment();

    //     // Adicionar itens ao pagamento
    //     $items = Compra::where('pedido_id', $pedido->id)->get();
    //     foreach ($items as $item) {
    //         $payment->addItems()->withParameters(
    //             $item->id, 'Produto ' . $item->id, $item->quantidade, $item->preco
    //         );
    //     }

    //     $payment->setSender()->setName($request->input('card_holder_name'))
    //         ->setEmail($pedido->cliente->email)
    //         ->setPhone()->withParameters($pedido->cliente->telefone)
    //         ->setDocument()->withParameters('CPF', $request->input('card_holder_cpf'));

    //     $payment->setShipping()->setCost()->withParameters('0.00');
    //     $payment->setCurrency('BRL');

    //     $payment->setCreditCard()
    //         ->setToken($request->input('card_token'))
    //         ->setInstallment()->withParameters('1', $items->sum('preco'));

    //     $payment->setHolder()->setBirthdate($request->input('card_holder_birthdate'))
    //         ->setName($request->input('card_holder_name'))
    //         ->setDocument()->withParameters('CPF', $request->input('card_holder_cpf'));

    //     $result = $payment->register(Configure::getAccountCredentials());

    //     if ($result->getStatus() == '3') { // Status de pagamento aprovado
    //         $pedido->update(['status' => 'approved']);
    //     } else {
    //         $pedido->update(['status' => 'failed']);
    //     }

    //     return response()->json($result);
    // }
}
