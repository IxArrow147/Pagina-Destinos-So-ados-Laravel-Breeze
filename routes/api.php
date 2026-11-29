<?php

use App\Http\Controllers\Api\V1\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\V1\DestinoController;
use App\Http\Controllers\Api\V1\ReservaController;
use App\Http\Controllers\Api\V1\ResumenController;
use App\Http\Controllers\Api\V1\ClimaController;
use App\Http\Controllers\Api\V1\DepartamentoController;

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

        // routes/api.php, dentro del grupo auth:sanctum (bórrala después de la captura)
        Route::get('debug-sentry', function () {
        abort_unless(request()->user()->role === 'admin', 403);
        throw new \Exception('Prueba de Sentry desde la API v1');
});
    });
});