<?php

use Illuminate\Support\Facades\Route;
use Modules\KPI\Presentation\Controllers\KPIController;

Route::prefix('kpi')->middleware('auth:sanctum')->group(function () {
    Route::get('/', [KPIController::class, 'index']);
});
