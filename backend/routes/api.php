<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\RelatorioController;


Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


// Rotas de autenticação (públicas)
Route::post('/login', [AuthController::class, 'login']);

// Rota pública para relatório SQL
Route::get('/relatorio-sql', [RelatorioController::class, 'relatorioSql']);

// Rotas protegidas por autenticação
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // CRUD de usuários protegido
    Route::apiResource('users', UserController::class);

    // CRUD de produtos protegido
    Route::apiResource('products', ProductController::class);

    // Rota especial para produtos de um usuário
    Route::get('/users/{userId}/products', [ProductController::class, 'produtosPorUsuario']);
});
