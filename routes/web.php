<?php

use App\Http\Controllers\VonNeumannController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/von-neumann');

Route::get('/von-neumann', [VonNeumannController::class, 'index']);
Route::post('/von-neumann', [VonNeumannController::class, 'store']);











//test von neumann
