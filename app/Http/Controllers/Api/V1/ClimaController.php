<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Destino;
use App\Services\ClimaService;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Log;

class ClimaController extends Controller
{
    /**
     * Clima actual de un destino (consulta Open-Meteo)
     */
    public function __invoke(Destino $destino, ClimaService $clima): JsonResponse
    {
        Gate::authorize('view', $destino);

        if ($destino->latitud === null || $destino->longitud === null) {
            return response()->json([
                'message' => 'El destino no tiene coordenadas registradas.',
            ], 422);
        }

        try {
            $datos = $clima->actual((float) $destino->latitud, (float) $destino->longitud);
        } catch (ConnectionException|RequestException $e) {
            Log::error('Falla al consultar Open-Meteo', [
                'destino' => $destino->id_destino,
                'error'   => $e->getMessage(),
            ]);
            report($e); // lo envía a Sentry

            return response()->json([
                'message' => 'El servicio de clima no está disponible. Intenta más tarde.',
            ], 503);
        }

        return response()->json([
            'data' => [
                'destino' => ['id' => $destino->id_destino, 'nombre' => $destino->nombre],
                'clima'   => $datos,
            ],
        ]);
    }
}