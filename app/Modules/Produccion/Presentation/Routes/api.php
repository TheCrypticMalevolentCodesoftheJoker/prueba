<?php

use Illuminate\Support\Facades\Route;
use Modules\Produccion\Presentation\Controllers\ProyectoAvanceController;
use Modules\Produccion\Presentation\Controllers\ProyectoIncidenciaController;
use Modules\Produccion\Presentation\Controllers\ProyectoMaterialController;
use Modules\Produccion\Presentation\Controllers\ProyectoSolicitudMaterialController;

Route::prefix('produccion')->middleware('auth:sanctum')->group(function () {

    // Materiales de proyecto
    Route::post('/proyecto-material',                  [ProyectoMaterialController::class, 'store']);
    Route::get('/proyecto-material/{id}',              [ProyectoMaterialController::class, 'show']);
    Route::get('/proyecto-material/proyecto/{id}',     [ProyectoMaterialController::class, 'showByProyecto']);
    Route::delete('/proyecto-material/{id}',           [ProyectoMaterialController::class, 'destroy']);

    // Solicitudes de material desde producción
    Route::get('/solicitud-material',        [ProyectoSolicitudMaterialController::class, 'index']);
    Route::post('/solicitud-material',       [ProyectoSolicitudMaterialController::class, 'store']);
    Route::get('/solicitud-material/{id}',   [ProyectoSolicitudMaterialController::class, 'show']);
    Route::put('/solicitud-material/{id}',   [ProyectoSolicitudMaterialController::class, 'update']);
    Route::delete('/solicitud-material/{id}',[ProyectoSolicitudMaterialController::class, 'destroy']);

    // Avances de proyecto
    Route::get('/proyecto-avance',                    [ProyectoAvanceController::class, 'index']);
    Route::post('/proyecto-avance',                   [ProyectoAvanceController::class, 'store']);
    Route::get('/proyecto-avance/{id}',               [ProyectoAvanceController::class, 'show']);
    Route::get('/proyecto-avance/{id}/proyecto',      [ProyectoAvanceController::class, 'showGetByIdProyecto']);
    Route::put('/proyecto-avance/{id}',               [ProyectoAvanceController::class, 'update']);
    Route::delete('/proyecto-avance/{id}',            [ProyectoAvanceController::class, 'destroy']);

    // Incidencias de proyecto
    Route::get('/proyecto-incidencia',                [ProyectoIncidenciaController::class, 'index']);
    Route::post('/proyecto-incidencia',               [ProyectoIncidenciaController::class, 'store']);
    Route::get('/proyecto-incidencia/{id}',           [ProyectoIncidenciaController::class, 'show']);
    Route::get('/proyecto-incidencia/{id}/proyecto',  [ProyectoIncidenciaController::class, 'showGetByIdProyecto']);
    Route::put('/proyecto-incidencia/{id}',           [ProyectoIncidenciaController::class, 'update']);
    Route::delete('/proyecto-incidencia/{id}',        [ProyectoIncidenciaController::class, 'destroy']);
});
