<?php

use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\MidiaController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\RoupaController;
use App\Http\Controllers\TamanhoController;
use App\Http\Controllers\DescricaoController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\EnvioController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('auth')->group(function () {
    Route::post('login', [AuthController::class, 'login']);
    Route::post('logout', [AuthController::class, 'logout']);
    Route::post('me', [AuthController::class, 'me']);
});

Route::prefix('catalogo')->group(function () {
    Route::post('', [CatalogoController::class, 'update'])->middleware('authed');
    ;
    Route::get('', [CatalogoController::class, 'read']);
});

Route::prefix('midia')->group(function () {
    Route::put('', [MidiaController::class, 'update'])->middleware('authed');
    Route::get('', [MidiaController::class, 'read']);
});

Route::prefix('categoria')->group(function () {
    Route::get('', [CategoriaController::class, 'read']);
    Route::post('', [CategoriaController::class, 'update'])->middleware('authed');
});

Route::prefix('roupas')->group(function () {
    Route::post('', [RoupaController::class, 'create'])->middleware('authed');
    Route::post('imagem', [RoupaController::class, 'imageUpdate'])->middleware('authed');
    Route::patch('quantidade', [RoupaController::class, 'quantidadeUpdate'])->middleware('authed');
    Route::patch('keywords', [RoupaController::class, 'keywordsUpdate'])->middleware('authed');
    Route::patch('categoria', [RoupaController::class, 'categoriaUpdate'])->middleware('authed');
    Route::patch('promotional', [RoupaController::class, 'promotionUpdate'])->middleware('authed');

    Route::post('tamanho', [TamanhoController::class, 'update'])->middleware('authed');
    Route::post('descricao', [DescricaoController::class, 'update'])->middleware('authed');

    Route::get('', [RoupaController::class, 'read']);
    Route::get('uniq', [RoupaController::class, 'readUniq']);

    Route::delete('', [RoupaController::class, 'delete'])->middleware('authed');
});

Route::prefix('cart')->group(function () {
    Route::get('', [CartController::class, 'read']);
    Route::post('', [CartController::class, 'add']);
    Route::delete('', [CartController::class, 'remove']);
});

Route::prefix('pedido')->group(function () {
    Route::post('', [PedidoController::class, 'create'])->middleware('authed');
    Route::post('payment', [PedidoController::class, 'pay']);
    Route::post(env('ROUTE_PATH'), [PedidoController::class, 'state']);

    Route::get('',[PedidoController::class, 'read'])->middleware('authed');
});

Route::prefix('envio')->group(function () {
    Route::put('', [EnvioController::class, 'send'])->middleware('authed');
    Route::delete('', [EnvioController::class, 'receive']);
    Route::get('', [EnvioController::class, 'read'])->middleware('authed');
    Route::get('cpf', [EnvioController::class, 'readCpf']);
});