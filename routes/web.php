<?php

use App\Http\Controllers\MetodoAditivoController;
use App\Http\Controllers\NormalAlturasController;
use App\Http\Controllers\SimulacionRepresaAditivoController;
use App\Http\Controllers\SimulacionRepresaVonNeumannController;
use App\Http\Controllers\VonNeumannController;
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

Route::get('/distribuciones/normal-alturas', [NormalAlturasController::class, 'create'])
    ->name('distribuciones.normal-alturas.create');

Route::post('/distribuciones/normal-alturas', [NormalAlturasController::class, 'store'])
    ->name('distribuciones.normal-alturas.store');

Route::get('/distribuciones/normal-alturas/historial', [NormalAlturasController::class, 'index'])
    ->name('distribuciones.normal-alturas.index');

Route::get('/distribuciones/normal-alturas/{id}', [NormalAlturasController::class, 'show'])
    ->name('distribuciones.normal-alturas.show');

Route::get('/modelos/represa-aditivo', [SimulacionRepresaAditivoController::class, 'create'])
    ->name('modelos.represa-aditivo.create');

Route::post('/modelos/represa-aditivo', [SimulacionRepresaAditivoController::class, 'store'])
    ->name('modelos.represa-aditivo.store');

Route::get('/modelos/represa-von-neumann', [SimulacionRepresaVonNeumannController::class, 'create'])
    ->name('modelos.represa-von-neumann.create');

Route::post('/modelos/represa-von-neumann', [SimulacionRepresaVonNeumannController::class, 'store'])
    ->name('modelos.represa-von-neumann.store');




Route::get('/von-neumann', [VonNeumannController::class, 'index']);
Route::post('/von-neumann', [VonNeumannController::class, 'store']);
