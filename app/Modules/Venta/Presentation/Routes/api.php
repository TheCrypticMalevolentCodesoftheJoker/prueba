<?php

use Illuminate\Support\Facades\Route;
use Modules\Venta\Presentation\Controllers\ContratoController;
use Modules\Venta\Presentation\Controllers\ContratoPagoController;
use Modules\Venta\Presentation\Controllers\FacturaController;

Route::prefix('venta')->middleware('auth:sanctum')->group(function () {

    // Contratos
    Route::get('/contrato',          [ContratoController::class, 'index']);
    Route::post('/contrato',         [ContratoController::class, 'store']);
    Route::get('/contrato/{id}',     [ContratoController::class, 'show']);
    Route::put('/contrato/{id}',     [ContratoController::class, 'update']);
    Route::delete('/contrato/{id}',  [ContratoController::class, 'destroy']);

    // Pagos de Contrato
    Route::get('/contrato-pago',         [ContratoPagoController::class, 'index']);
    Route::post('/contrato-pago',        [ContratoPagoController::class, 'store']);
    Route::get('/contrato-pago/{id}',    [ContratoPagoController::class, 'show']);
    Route::put('/contrato-pago/{id}',    [ContratoPagoController::class, 'update']);
    Route::delete('/contrato-pago/{id}', [ContratoPagoController::class, 'destroy']);

    // Facturas
    Route::get('/factura',          [FacturaController::class, 'index']);
    Route::post('/factura',         [FacturaController::class, 'store']);
    Route::get('/factura/{id}',     [FacturaController::class, 'show']);
    Route::put('/factura/{id}',     [FacturaController::class, 'update']);
    Route::delete('/factura/{id}',  [FacturaController::class, 'destroy']);
});
