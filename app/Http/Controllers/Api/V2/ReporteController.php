<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Controllers\Api\V2\Concerns\FiltraReservas;
use App\Http\Controllers\Controller;
use App\Models\Reserva;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ReporteController extends Controller
{
    use FiltraReservas;

    /**
     * Reporte de reservas en PDF
     *
     * Filtros: estado, id_cliente, fecha_desde, fecha_hasta (sobre fecha_inicio).
     * Devuelve un archivo `application/pdf` (máximo 500 reservas).
     */
    public function reservas(Request $request)
    {
        Gate::authorize('viewAny', Reserva::class);

        $request->validate([
            'estado'      => ['nullable', 'string', 'max:50'],
            'id_cliente'  => ['nullable', 'integer'],
            'fecha_desde' => ['nullable', 'date'],
            'fecha_hasta' => ['nullable', 'date', 'after_or_equal:fecha_desde'],
        ]);

        $reservas = $this->reservasFiltradas($request)
            ->orderBy('fecha_inicio')
            ->limit(500)
            ->get();

        abort_if($reservas->isEmpty(), 404, 'No hay reservas con esos filtros.');

        $pdf = Pdf::loadView('reportes.reservas', [
            'reservas' => $reservas,
            'filtros'  => $request->only(['estado', 'id_cliente', 'fecha_desde', 'fecha_hasta']),
            'total'    => $reservas->sum('precio_total'),
            'abonos'   => $reservas->sum('abonos_realizados'),
            'saldo'    => $reservas->sum('saldo_pendiente'),
            'generado' => now()->format('Y-m-d H:i'),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('reporte_reservas_'.now()->format('Ymd_His').'.pdf');
    }
}