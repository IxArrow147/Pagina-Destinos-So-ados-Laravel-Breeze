<?php

use App\Http\Controllers\Api\V1\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\DestinoController;
use App\Http\Controllers\Api\V1\ReservaController;
use App\Http\Controllers\Api\V1\ResumenController;
use App\Http\Controllers\Api\V1\ClimaController;
use App\Http\Controllers\Api\V1\DepartamentoController;
use App\Http\Controllers\Api\V1\CatalogoController;
use App\Http\Controllers\Api\V2\ReservaController as ReservaV2Controller;
use App\Http\Controllers\Api\V2\ReporteController;

Route::prefix('v1')->middleware('throttle:api')->group(function () {

    // Pública (con límite estricto)
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:login');

    // Protegidas
        Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);

        // Aquí irán Destinos, Reservas, Paquetes, resumen y clima
        Route::apiResource('destinos', DestinoController::class)
        ->parameters(['destinos' => 'destino'])
        ->names('api.destinos');

        Route::post('destinos/{destino}/imagen', [DestinoController::class, 'imagen'])
            ->name('api.destinos.imagen');

        Route::apiResource('reservas', ReservaController::class)
            ->parameters(['reservas' => 'reserva'])
            ->names('api.reservas');
    
        Route::get('resumen', ResumenController::class);
        Route::get('destinos/{destino}/clima', ClimaController::class);
        Route::get('departamentos', DepartamentoController::class);

        Route::get('catalogos', CatalogoController::class);    
    });
});

Route::prefix('v2')->middleware(['throttle:api', 'auth:sanctum'])->group(function () {
    Route::get('reservas/reporte', [ReporteController::class, 'reservas']);
    Route::get('reservas', [ReservaV2Controller::class, 'index']);
});