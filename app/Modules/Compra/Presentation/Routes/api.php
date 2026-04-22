<?php

use Illuminate\Support\Facades\Route;
use Modules\Compra\Presentation\Controllers\ContizacionController;
use Modules\Compra\Presentation\Controllers\OrdenCompraController;
use Modules\Compra\Presentation\Controllers\ProveedorController;
use Modules\Compra\Presentation\Controllers\SolicitudCompraController;

Route::prefix('compra')->middleware('auth:sanctum')->group(function () {

    // Solicitudes de compra
    Route::get('/solicitud-compra',      [SolicitudCompraController::class, 'index']);
    Route::get('/solicitud-compra/{id}', [SolicitudCompraController::class, 'show']);

    // Proveedores (CRUD completo)
    Route::get('/proveedor',         [ProveedorController::class, 'index']);
    Route::post('/proveedor',        [ProveedorController::class, 'store']);
    Route::get('/proveedor/{id}',    [ProveedorController::class, 'show']);
    Route::put('/proveedor/{id}',    [ProveedorController::class, 'update']);
    Route::delete('/proveedor/{id}', [ProveedorController::class, 'destroy']);

    // Cotizaciones
    Route::get('/cotizacion',                         [ContizacionController::class, 'index']);
    Route::post('/cotizacion',                        [ContizacionController::class, 'store']);
    Route::get('/cotizacion/{id}',                    [ContizacionController::class, 'show']);
    Route::put('/cotizacion/{id}',                    [ContizacionController::class, 'update']);
    Route::delete('/cotizacion/{id}',                 [ContizacionController::class, 'destroy']);
    Route::get('/cotizacion/{id}/solicitud-compra',   [ContizacionController::class, 'showByIdSolicitudCompra']);

    // Órdenes de compra
    Route::get('/orden-compra',         [OrdenCompraController::class, 'index']);
    Route::post('/orden-compra/{id}',   [OrdenCompraController::class, 'store']);
    Route::get('/orden-compra/{id}',    [OrdenCompraController::class, 'show']);
    Route::put('/orden-compra/{id}',    [OrdenCompraController::class, 'update']);
    Route::delete('/orden-compra/{id}', [OrdenCompraController::class, 'destroy']);
});
