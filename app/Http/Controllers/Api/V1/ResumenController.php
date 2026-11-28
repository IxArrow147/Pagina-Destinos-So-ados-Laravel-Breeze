<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Reserva;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class ResumenController extends Controller
{
    /**
     * Indicadores clave para el dashboard
     */
    public function __invoke(): JsonResponse
    {
        Gate::authorize('viewAny', Reserva::class);

        $totales = DB::table('Reserva')
            ->selectRaw('COUNT(*) as total_reservas,
                         COALESCE(SUM(precio_total), 0) as ingresos_esperados,
                         COALESCE(SUM(abonos_realizados), 0) as abonos_recibidos,
                         COALESCE(SUM(saldo_pendiente), 0) as saldo_pendiente')
            ->first();

        $porEstado = DB::table('Reserva')
            ->select('estado', DB::raw('COUNT(*) as total'))
            ->groupBy('estado')
            ->get();

        $porPaquete = DB::table('Reserva as r')
            ->join('Paquete_Turistico as p', 'r.id_paquete', '=', 'p.id_paquete')
            ->select('p.nombre_comercial as paquete', DB::raw('COUNT(*) as total'))
            ->groupBy('p.id_paquete', 'p.nombre_comercial')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        return response()->json([
            'data' => [
                'total_destinos'     => DB::table('Destino_Turistico')->count(),
                'total_clientes'     => DB::table('Cliente')->count(),
                'total_reservas'     => (int) $totales->total_reservas,
                'ingresos_esperados' => (float) $totales->ingresos_esperados,
                'abonos_recibidos'   => (float) $totales->abonos_recibidos,
                'saldo_pendiente'    => (float) $totales->saldo_pendiente,
                'reservas_por_estado' => $porEstado,
                'paquetes_mas_reservados' => $porPaquete,
            ],
        ]);
    }
}