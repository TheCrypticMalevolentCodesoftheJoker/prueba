<?php

use Illuminate\Support\Facades\Route;
use Modules\Inventario\Presentation\Controllers\AlmacenController;
use Modules\Inventario\Presentation\Controllers\AlmacenMaterialController;
use Modules\Inventario\Presentation\Controllers\InventarioMovimientoController;
use Modules\Inventario\Presentation\Controllers\MaterialController;

Route::prefix('inventario')->middleware('auth:sanctum')->group(function () {

    // Almacenes
    Route::get('/almacen',         [AlmacenController::class, 'index']);
    Route::post('/almacen',        [AlmacenController::class, 'store']);
    Route::get('/almacen/{id}',    [AlmacenController::class, 'show']);
    Route::put('/almacen/{id}',    [AlmacenController::class, 'update']);
    Route::delete('/almacen/{id}', [AlmacenController::class, 'destroy']);

    // Materiales
    Route::get('/material',         [MaterialController::class, 'index']);
    Route::post('/material',        [MaterialController::class, 'store']);
    Route::get('/material/{id}',    [MaterialController::class, 'show']);
    Route::put('/material/{id}',    [MaterialController::class, 'update']);
    Route::delete('/material/{id}', [MaterialController::class, 'destroy']);

    // Stock por almacén
    Route::get('/almacen-material',      [AlmacenMaterialController::class, 'index']);
    Route::get('/almacen-material/{id}', [AlmacenMaterialController::class, 'show']);

    // Movimientos de inventario
    Route::get('/movimiento',      [InventarioMovimientoController::class, 'index']);
    Route::post('/movimiento',     [InventarioMovimientoController::class, 'store']);
    Route::get('/movimiento/{id}', [InventarioMovimientoController::class, 'show']);
});
