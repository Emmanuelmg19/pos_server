<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClienteController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InventarioController;
use App\Http\Controllers\VentaController;

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // Disponible para administrador y empleado
    Route::apiResource('clientes', ClienteController::class)->except(['destroy']);
    Route::apiResource('inventario', InventarioController::class)->only(['index', 'show']);
    Route::get('/ventas', [VentaController::class, 'index']);
    Route::get('/ventas/{venta}', [VentaController::class, 'show']);
    Route::post('/ventas', [VentaController::class, 'store']);

    // Exclusivo de administrador
    Route::middleware('admin')->group(function () {
        Route::delete('/clientes/{cliente}', [ClienteController::class, 'destroy']);
        Route::apiResource('inventario', InventarioController::class)->except(['index', 'show']);
        Route::patch('/inventario/{inventario}/ajustar-stock', [InventarioController::class, 'ajustarStock']);
        Route::delete('/ventas/{venta}', [VentaController::class, 'destroy']);
    });
});
