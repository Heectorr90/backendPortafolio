<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\ArticleController;
use App\Http\Controllers\Api\CategoryController;
use App\Http\Controllers\Api\MediaController;

// CORS preflight
Route::options('{any}', function (Request $request) {
    return response()->json([], 204);
})->where('any', '.*');



// =====================
// AUTH
// =====================
Route::prefix('auth')->group(function () {

    // Públicas
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    // Protegidas
    Route::middleware('auth:api')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);
    });
});


// =====================
// PUBLICO (BLOG)
// =====================

// Categorías públicas
Route::get('/categories', [CategoryController::class, 'index']);
Route::get('/categories/{id}', [CategoryController::class, 'show']);

// Artículos públicos
Route::get('/articles', [ArticleController::class, 'index']);
Route::get('/articles/{id}', [ArticleController::class, 'show']);

// =====================
// PROTEGIDO (TODO)
// =====================
Route::middleware('auth:api')->group(function () {
    // ===== MEDIA =====
    Route::apiResource('media', MediaController::class);

    // ===== DASHBOARD =====
    Route::get('/dashboards', [DashboardController::class, 'index']);
    Route::post('/dashboards', [DashboardController::class, 'store']);
    Route::put('/dashboards/{id}', [DashboardController::class, 'update']);
    Route::delete('/dashboards/{id}', [DashboardController::class, 'destroy']);


    // ===== ARTÍCULOS =====
    Route::post('/articles', [ArticleController::class, 'store']);
    Route::put('/articles/{id}', [ArticleController::class, 'update']);
    Route::delete('/articles/{id}', [ArticleController::class, 'destroy']);


    // ===== CATEGORÍAS =====
    Route::post('/categories', [CategoryController::class, 'store']);
    Route::put('/categories/{id}', [CategoryController::class, 'update']);
    Route::delete('/categories/{id}', [CategoryController::class, 'destroy']);
});

