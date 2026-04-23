<?php

use App\Http\Controllers\MetodoAditivoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/generadores/aditivo', [MetodoAditivoController::class, 'create'])
    ->name('generadores.aditivo.create');

Route::post('/generadores/aditivo', [MetodoAditivoController::class, 'store'])
    ->name('generadores.aditivo.store');

Route::get('/generadores/aditivo/historial', [MetodoAditivoController::class, 'index'])
    ->name('generadores.aditivo.index');

Route::get('/generadores/aditivo/{id}', [MetodoAditivoController::class, 'show'])
    ->name('generadores.aditivo.show');
