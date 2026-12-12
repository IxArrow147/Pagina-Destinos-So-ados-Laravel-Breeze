<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Controllers\Api\V2\Concerns\FiltraReservas;
use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V2\ReservaCollection;
use App\Models\Reserva;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ReservaController extends Controller
{
    use FiltraReservas;

    /**
     * Listar reservas (v2)
     *
     * Filtros: q, estado, id_cliente, id_paquete, fecha_desde, fecha_hasta,
     * con_saldo (solo reservas con saldo pendiente), per_page (máx. 100).
     * Respuesta: `data` más `paginacion` (en v1 era `links` y `meta`).
     */
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Reserva::class);

        $perPage = min(max($request->integer('per_page', 15), 1), 100);

        $reservas = $this->reservasFiltradas($request)
            ->orderByDesc('id_reserva')
            ->paginate($perPage)
            ->withQueryString();

        return new ReservaCollection($reservas);
    }
}