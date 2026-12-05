<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Loja;
use Illuminate\Support\Facades\Route;

Route::middleware('throttle:loja')->group(function () {
    Route::get('/', [Loja\VitrineController::class, 'home'])->name('home');
    Route::get('/produtos', [Loja\VitrineController::class, 'catalogo'])->name('produtos');
    Route::get('/produtos/{roupa:slug}', [Loja\VitrineController::class, 'produto'])->name('produto');
    Route::inertia('/informacoes', 'Loja/Informacoes')->name('informacoes');

    Route::get('/carrinho', [Loja\CarrinhoController::class, 'index'])->name('carrinho');
    Route::post('/carrinho', [Loja\CarrinhoController::class, 'adicionar']);
    Route::patch('/carrinho', [Loja\CarrinhoController::class, 'atualizar']);
    Route::delete('/carrinho', [Loja\CarrinhoController::class, 'remover']);

    Route::get('/checkout', [Loja\CheckoutController::class, 'formulario'])->name('checkout');
    Route::post('/checkout', [Loja\CheckoutController::class, 'finalizar'])->middleware('throttle:pedido');

    Route::get('/acompanhar', [Loja\PedidoController::class, 'formulario'])->name('acompanhar');
    Route::post('/acompanhar', [Loja\PedidoController::class, 'buscar'])->middleware('throttle:pedido');
    Route::get('/pedido/{pedido:codigo}', [Loja\PedidoController::class, 'mostrar'])->name('pedido');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/login', [Admin\SessaoController::class, 'formulario'])->name('login');
        Route::post('/login', [Admin\SessaoController::class, 'entrar'])->middleware('throttle:login');
    });

    Route::middleware(['auth', 'auth.session'])->group(function () {
        Route::post('/logout', [Admin\SessaoController::class, 'sair'])->name('logout');

        Route::redirect('/', '/admin/roupas');
        Route::resource('roupas', Admin\RoupaController::class)->except('show')->parameters(['roupas' => 'roupa']);

        Route::get('/pedidos', [Admin\PedidoController::class, 'index'])->name('pedidos');
        Route::patch('/pedidos/{pedido}', [Admin\PedidoController::class, 'atualizar']);

        Route::get('/categorias', [Admin\CategoriaController::class, 'index'])->name('categorias');
        Route::post('/categorias/{categoria}', [Admin\CategoriaController::class, 'atualizar']);

        Route::get('/destaques', [Admin\DestaqueController::class, 'index'])->name('destaques');
        Route::post('/destaques/{posicao}', [Admin\DestaqueController::class, 'salvar'])->whereNumber('posicao');
        Route::delete('/destaques/{posicao}', [Admin\DestaqueController::class, 'remover'])->whereNumber('posicao');

        Route::get('/midias', [Admin\MidiaController::class, 'editar'])->name('midias');
        Route::put('/midias', [Admin\MidiaController::class, 'salvar']);

        Route::get('/vendas', Admin\VendaController::class)->name('vendas');
    });
});
