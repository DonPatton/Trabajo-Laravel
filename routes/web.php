<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MuebleController; // IMPORTANTE
use App\Http\Controllers\VentaController;

Route::get('/', function () {
    return view('home');
});

Route::get('/muebles', [MuebleController::class, 'index']);

Route::get('/muebles/create', [MuebleController::class, 'create']);

Route::post('/muebles', [MuebleController::class, 'store']);

Route::get('/muebles/{mueble}/edit', [MuebleController::class, 'edit']);

Route::put('/muebles/{mueble}', [MuebleController::class, 'update']);

Route::delete('/muebles/{mueble}', [MuebleController::class, 'destroy']);




Route::get('/ventas', [VentaController::class, 'index']);

Route::get('/ventas/create', [VentaController::class, 'create']);

Route::post('/ventas', [VentaController::class, 'store']);

Route::get('/ventas/{venta}/edit', [VentaController::class, 'edit']);

Route::put('/ventas/{venta}', [VentaController::class, 'update']);

Route::delete('/ventas/{venta}', [VentaController::class, 'destroy']);