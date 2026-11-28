<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class ClimaService
{
    private const URL = 'https://api.open-meteo.com/v1/forecast';

    /**
     * Clima actual en una coordenada. Lanza excepción si el servicio falla.
     */
    public function actual(float $lat, float $lon): array
    {
        $clave = 'clima:'.round($lat, 2).':'.round($lon, 2);

        // Si la petición falla, la excepción sale y NO se guarda nada en caché
        return Cache::remember($clave, now()->addMinutes(30), function () use ($lat, $lon) {
            $respuesta = Http::acceptJson()
                ->timeout(5)
                ->retry(2, 300, throw: false)
                ->get(self::URL, [
                    'latitude'  => $lat,
                    'longitude' => $lon,
                    'current'   => 'temperature_2m,apparent_temperature,relative_humidity_2m,weather_code,wind_speed_10m',
                    'timezone'  => 'auto',
                ])
                ->throw();

            $actual = $respuesta->json('current');
            $unidades = $respuesta->json('current_units');

            return [
                'fecha'            => $actual['time'] ?? null,
                'temperatura'      => $actual['temperature_2m'] ?? null,
                'sensacion'        => $actual['apparent_temperature'] ?? null,
                'humedad'          => $actual['relative_humidity_2m'] ?? null,
                'viento'           => $actual['wind_speed_10m'] ?? null,
                'condicion'        => $this->condicion($actual['weather_code'] ?? null),
                'unidades'         => [
                    'temperatura' => $unidades['temperature_2m'] ?? '°C',
                    'humedad'     => $unidades['relative_humidity_2m'] ?? '%',
                    'viento'      => $unidades['wind_speed_10m'] ?? 'km/h',
                ],
            ];
        });
    }

    private function condicion(?int $codigo): string
    {
        return match (true) {
            $codigo === null => 'Sin datos',
            $codigo === 0 => 'Despejado',
            $codigo <= 3 => 'Parcialmente nublado',
            $codigo <= 48 => 'Niebla',
            $codigo <= 57 => 'Llovizna',
            $codigo <= 67 => 'Lluvia',
            $codigo <= 77 => 'Nieve',
            $codigo <= 82 => 'Chubascos',
            $codigo <= 99 => 'Tormenta',
            default => 'Sin datos',
        };
    }
}