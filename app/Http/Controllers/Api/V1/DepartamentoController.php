<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DepartamentoController extends Controller
{
    /**
     * Departamentos de Colombia (consulta API Colombia, con caché de 24 h)
     */
    public function __invoke(): JsonResponse
    {
        try {
            $departamentos = Cache::remember('departamentos', now()->addDay(), function () {
                $lista = Http::acceptJson()
                    ->timeout(5)
                    ->retry(2, 300, throw: false)
                    ->get('https://api-colombia.com/api/v1/Department')
                    ->throw()
                    ->json();

                return collect($lista)
                    ->map(fn ($d) => ['id' => $d['id'], 'nombre' => $d['name']])
                    ->sortBy('nombre')
                    ->values()
                    ->all();
            });
        } catch (ConnectionException|RequestException $e) {
            Log::error('Falla al consultar API Colombia', ['error' => $e->getMessage()]);
            report($e);

            return response()->json([
                'message' => 'El servicio de departamentos no está disponible. Intenta más tarde.',
            ], 503);
        }

        return response()->json(['data' => $departamentos]);
    }
}