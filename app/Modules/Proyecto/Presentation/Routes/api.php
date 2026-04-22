<?php

use Illuminate\Support\Facades\Route;
use Modules\Proyecto\Presentation\Controllers\ProyectoController;
use Modules\Proyecto\Presentation\Controllers\TareaProyectoController;

Route::prefix('proyecto')->middleware('auth:sanctum')->group(function () {

    // Proyectos
    Route::get('/',                   [ProyectoController::class, 'index']);
    Route::get('/{id}',               [ProyectoController::class, 'show']);
    Route::put('/{id}',               [ProyectoController::class, 'update']);
    Route::delete('/{id}',            [ProyectoController::class, 'destroy']);
    Route::post('/{id}/finalizar',    [ProyectoController::class, 'finalizarProyecto']);

    // Tareas de proyecto
    Route::get('/{proyectoId}/tarea',        [TareaProyectoController::class, 'indexByProyecto']);
    Route::post('/{proyectoId}/tarea',       [TareaProyectoController::class, 'store']);
    Route::get('/tarea/{id}',                [TareaProyectoController::class, 'show']);
    Route::put('/tarea/{id}',                [TareaProyectoController::class, 'update']);
    Route::delete('/tarea/{id}',             [TareaProyectoController::class, 'destroy']);
});
