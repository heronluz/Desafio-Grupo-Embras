<?php

use App\Http\Controllers\EstadoController;
use App\Http\Controllers\PublicidadeController;
use Illuminate\Support\Facades\Route;

Route::apiResource('estados', EstadoController::class);
Route::apiResource('publicidades', PublicidadeController::class);
Route::post('publicidades/{publicidade}/encerrar', [PublicidadeController::class, 'encerrar']);
