<?php

use Illuminate\Support\Facades\Route;
use Modules\Logistica\Presentation\Controllers\DespachoController;
use Modules\Logistica\Presentation\Controllers\MaterialPendienteController;
use Modules\Logistica\Presentation\Controllers\TrasladoController;

Route::prefix('logistica')->middleware('auth:sanctum')->group(function () {

    // Material pendiente
    Route::get('/material-pendiente',      [MaterialPendienteController::class, 'index']);
    Route::get('/material-pendiente/{id}', [MaterialPendienteController::class, 'show']);

    // Traslados
    Route::get('/traslado',                 [TrasladoController::class, 'index']);
    Route::post('/traslado',                [TrasladoController::class, 'store']);
    Route::get('/traslado/{id}',            [TrasladoController::class, 'show']);
    Route::patch('/traslado/{id}/llegada',  [TrasladoController::class, 'confirmarLlegada']);

    // Despachos
    Route::get('/despacho',                  [DespachoController::class, 'index']);
    Route::get('/despacho/{id}',             [DespachoController::class, 'show']);
    Route::get('/despacho/{id}/solicitud',   [DespachoController::class, 'showBySolicitud']);
    Route::patch('/despacho/{id}/entrega',   [DespachoController::class, 'entregarDespacho']);
});
