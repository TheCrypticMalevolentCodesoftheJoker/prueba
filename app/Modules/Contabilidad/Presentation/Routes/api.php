<?php

use Illuminate\Support\Facades\Route;
use Modules\Contabilidad\Presentation\Controllers\CentroCostoController;
use Modules\Contabilidad\Presentation\Controllers\CuentaContableController;
use Modules\Contabilidad\Presentation\Controllers\TipoTransaccionController;
use Modules\Contabilidad\Presentation\Controllers\TransaccionContableController;

Route::prefix('contabilidad')->middleware('auth:sanctum')->group(function () {

    // Centros de costo
    Route::get('/centros-costo',          [CentroCostoController::class, 'index']);
    Route::post('/centros-costo',         [CentroCostoController::class, 'store']);
    Route::get('/centros-costo/{id}',     [CentroCostoController::class, 'show']);
    Route::put('/centros-costo/{id}',     [CentroCostoController::class, 'update']);
    Route::delete('/centros-costo/{id}',  [CentroCostoController::class, 'destroy']);

    // Tipos de transacción
    Route::get('/tipos-transaccion',         [TipoTransaccionController::class, 'index']);
    Route::post('/tipos-transaccion',        [TipoTransaccionController::class, 'store']);
    Route::get('/tipos-transaccion/{id}',    [TipoTransaccionController::class, 'show']);
    Route::put('/tipos-transaccion/{id}',    [TipoTransaccionController::class, 'update']);
    Route::delete('/tipos-transaccion/{id}', [TipoTransaccionController::class, 'destroy']);

    // Cuentas contables
    Route::get('/cuentas-contables',         [CuentaContableController::class, 'index']);
    Route::post('/cuentas-contables',        [CuentaContableController::class, 'store']);
    Route::get('/cuentas-contables/{id}',    [CuentaContableController::class, 'show']);
    Route::put('/cuentas-contables/{id}',    [CuentaContableController::class, 'update']);
    Route::delete('/cuentas-contables/{id}', [CuentaContableController::class, 'destroy']);

    // Transacciones contables
    Route::get('/transaccion-contable',         [TransaccionContableController::class, 'index']);
    Route::post('/transaccion-contable',        [TransaccionContableController::class, 'store']);
    Route::get('/transaccion-contable/{id}',    [TransaccionContableController::class, 'show']);
    Route::put('/transaccion-contable/{id}',    [TransaccionContableController::class, 'update']);
    Route::delete('/transaccion-contable/{id}', [TransaccionContableController::class, 'destroy']);
});
