<?php

use App\Models\Categoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\MidiaController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\RoupaController;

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
    Route::post('',[CatalogoController::class, 'update'])->middleware('authed');;
    Route::get('',[CatalogoController::class, 'read']);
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
});