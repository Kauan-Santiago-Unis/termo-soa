<?php

use App\Http\Controllers\JogosController;
use Illuminate\Support\Facades\Route;

Route::post('/iniciar-jogo', [JogosController::class, 'iniciarJogo']);
Route::post('/validar-tentativa', [JogosController::class, 'validarTentativa']);
