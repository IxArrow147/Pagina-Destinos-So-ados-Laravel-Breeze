<?php

use App\Http\Controllers\Api\V1\AuthController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->middleware('throttle:api')->group(function () {

    // Pública (con límite estricto)
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');

    // Protegidas
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);

        // Aquí irán Destinos, Reservas, Paquetes, resumen y clima
    });
});