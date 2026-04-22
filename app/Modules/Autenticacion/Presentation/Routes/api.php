<?php

use Illuminate\Support\Facades\Route;
use Modules\Autenticacion\Presentation\Controllers\AutenticacionController;
use Modules\Autenticacion\Presentation\Controllers\RolController;
use Modules\Autenticacion\Presentation\Controllers\UserController;

Route::prefix('autenticacion')->group(function () {

    // Rutas públicas
    Route::post('/login', [AutenticacionController::class, 'login']);

    // Rutas protegidas
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AutenticacionController::class, 'logout']);

        Route::get('/rol', [RolController::class, 'index']);

        Route::get('/', [UserController::class, 'index']);
        Route::post('/', [UserController::class, 'store']);
        Route::get('/{id}', [UserController::class, 'show']);
        Route::put('/{id}', [UserController::class, 'update']);
        Route::delete('/{id}', [UserController::class, 'destroy']);
    });
});
