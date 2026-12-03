<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\FilmeController;
use App\Http\Controllers\IngressoController;
use App\Http\Controllers\SalaController;
use App\Http\Controllers\SessaoController;
use Illuminate\Support\Facades\Route;

/*
 * Rotas da API do BrutalCinema. Todas ficam sob o prefixo /api e respondem em JSON.
 * Rotas protegidas exigem o cabeçalho Authorization: Bearer <token>.
 */

// Públicas
Route::post('/register', [AuthController::class, 'registrar']);
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');

Route::middleware(['auth:sanctum', 'ativo'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'eu']);

    // Consulta: qualquer usuário autenticado
    Route::apiResource('filmes', FilmeController::class)->only(['index', 'show']);
    Route::apiResource('salas', SalaController::class)->only(['index', 'show']);
    Route::apiResource('sessoes', SessaoController::class)->only(['index', 'show'])->parameters(['sessoes' => 'sessao']);
    Route::get('/sessoes/{sessao}/assentos', [SessaoController::class, 'assentos']);

    // Ingressos: o cliente compra para si e vê os seus; admin e funcionário veem todos
    Route::apiResource('ingressos', IngressoController::class)->only(['index', 'show', 'store']);
    Route::delete('/ingressos/{ingresso}', [IngressoController::class, 'destroy'])->middleware('perfil:admin,funcionario');

    // Gestão do catálogo: somente admin
    Route::middleware('perfil:admin')->group(function () {
        Route::apiResource('filmes', FilmeController::class)->only(['store', 'update', 'destroy']);
        Route::apiResource('salas', SalaController::class)->only(['store', 'update', 'destroy']);
        Route::apiResource('sessoes', SessaoController::class)->only(['store', 'update', 'destroy'])->parameters(['sessoes' => 'sessao']);
    });
});
