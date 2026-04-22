<?php

use Illuminate\Support\Facades\Route;
use Modules\RRHH\Presentation\Controllers\BoletaPagoController;
use Modules\RRHH\Presentation\Controllers\CargoController;
use Modules\RRHH\Presentation\Controllers\EmpleadoController;
use Modules\RRHH\Presentation\Controllers\NominaController;

Route::prefix('rrhh')->middleware('auth:sanctum')->group(function () {

    // Cargos
    Route::get('/cargos',          [CargoController::class, 'index']);
    Route::post('/cargos',         [CargoController::class, 'store']);
    Route::get('/cargos/{id}',     [CargoController::class, 'show']);
    Route::put('/cargos/{id}',     [CargoController::class, 'update']);
    Route::delete('/cargos/{id}',  [CargoController::class, 'destroy']);

    // Empleados
    Route::get('/empleados',        [EmpleadoController::class, 'index']);
    Route::post('/empleados',       [EmpleadoController::class, 'store']);
    Route::get('/empleados/{id}',   [EmpleadoController::class, 'show']);
    Route::put('/empleados/{id}',   [EmpleadoController::class, 'update']);
    Route::delete('/empleados/{id}',[EmpleadoController::class, 'destroy']);

    // Filtros de empleados por rol
    Route::get('/vendedores',   [EmpleadoController::class, 'indexVendedores']);
    Route::get('/supervisores', [EmpleadoController::class, 'indexSupervisores']);
    Route::get('/choferes',     [EmpleadoController::class, 'indexChofer']);
    Route::get('/tecnicos',     [EmpleadoController::class, 'indexTecnicos']);

    // Equipos operativos
    Route::get('/equipos-operativos',  [EmpleadoController::class, 'consultarEquipoOperativo']);
    Route::post('/equipos-operativos', [EmpleadoController::class, 'asignarEquipoOperativo']);

    // Asistencia
    Route::get('/asistencia',  [EmpleadoController::class, 'consultarAsistencia']);
    Route::post('/asistencia', [EmpleadoController::class, 'registrarAsistencia']);

    // Nómina
    Route::get('/nomina',                [NominaController::class, 'index']);
    Route::post('/nomina',               [NominaController::class, 'store']);
    Route::get('/nomina/{id}',           [NominaController::class, 'show']);
    Route::post('/nomina/{id}/cerrar',   [NominaController::class, 'cerrarNomina']);
    Route::get('/nomina/{id}/reporte',   [NominaController::class, 'reportePDF']);

    // Boletas de pago
    Route::get('/boleta-pago',      [BoletaPagoController::class, 'index']);
    Route::post('/boleta-pago',     [BoletaPagoController::class, 'store']);
    Route::get('/boleta-pago/{id}', [BoletaPagoController::class, 'show']);
});
