<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\V1\CategoryController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Rutas API
|--------------------------------------------------------------------------
| Todas las rutas están prefijadas con /api automáticamente por Laravel.
| Se usa versionamiento /v1 para futuras ampliaciones.
*/

// Autenticación (rutas públicas)
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

// Ruta de usuario autenticado (Sanctum)
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// API v1 - Categorías
Route::prefix('v1')->group(function () {

    // Rutas protegidas con Sanctum
    Route::middleware('auth:sanctum')->group(function () {

        // CRUD Resource de categorías
        Route::apiResource('categories', CategoryController::class);

        // Toggle activar/desactivar categoría
        Route::patch('categories/{category}/toggle-active', [CategoryController::class, 'toggleActive']);
    });
});
