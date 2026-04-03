<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Api\DashboardController;

Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    Route::middleware('auth:api')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);
    });
});


// DASHBOARDS (PROTEGIDO)
Route::middleware('auth:api')->group(function () {
    // Obtener dashboards
    Route::get('/dashboards', [DashboardController::class, 'index']);
    // Crear
    Route::post('/dashboards', [DashboardController::class, 'store']);
    // UPDATE
    Route::put('/dashboards/{id}', [DashboardController::class, 'update']);
    // Eliminar
    Route::delete('/dashboards/{id}', [DashboardController::class, 'destroy']);

});
