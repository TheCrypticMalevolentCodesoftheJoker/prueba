<?php

use Illuminate\Support\Facades\Route;
use Modules\CRM\Presentation\Controllers\ClienteController;
use Modules\CRM\Presentation\Controllers\ClienteIncidenciaController;
use Modules\CRM\Presentation\Controllers\LeadController;
use Modules\CRM\Presentation\Controllers\LeadComunicacionController;

Route::prefix('crm')->middleware('auth:sanctum')->group(function () {

    // Leads
    Route::get('/lead',          [LeadController::class, 'index']);
    Route::post('/lead',         [LeadController::class, 'store']);
    Route::get('/lead/{id}',     [LeadController::class, 'show']);
    Route::put('/lead/{id}',     [LeadController::class, 'update']);
    Route::delete('/lead/{id}',  [LeadController::class, 'destroy']);

    // Clientes
    Route::get('/cliente',         [ClienteController::class, 'index']);
    Route::post('/cliente',        [ClienteController::class, 'store']);
    Route::get('/cliente/{id}',    [ClienteController::class, 'show']);
    Route::put('/cliente/{id}',    [ClienteController::class, 'update']);
    Route::delete('/cliente/{id}', [ClienteController::class, 'destroy']);

    // Comunicaciones de Lead
    Route::get('/lead-comunicacion',        [LeadComunicacionController::class, 'index']);
    Route::post('/lead-comunicacion',       [LeadComunicacionController::class, 'store']);
    Route::get('/lead-comunicacion/{id}',   [LeadComunicacionController::class, 'show']);
    Route::put('/lead-comunicacion/{id}',   [LeadComunicacionController::class, 'update']);
    Route::delete('/lead-comunicacion/{id}',[LeadComunicacionController::class, 'destroy']);

    // Incidencias de Cliente
    Route::get('/cliente-incidencia',        [ClienteIncidenciaController::class, 'index']);
    Route::post('/cliente-incidencia',       [ClienteIncidenciaController::class, 'store']);
    Route::get('/cliente-incidencia/{id}',   [ClienteIncidenciaController::class, 'show']);
    Route::put('/cliente-incidencia/{id}',   [ClienteIncidenciaController::class, 'update']);
    Route::delete('/cliente-incidencia/{id}',[ClienteIncidenciaController::class, 'destroy']);
});
