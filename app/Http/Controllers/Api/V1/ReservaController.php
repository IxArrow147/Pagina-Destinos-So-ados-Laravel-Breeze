<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreReservaRequest;
use App\Http\Requests\Api\V1\UpdateReservaRequest;
use App\Http\Resources\Api\V1\ReservaResource;
use App\Models\Reserva;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class ReservaController extends Controller
{
    /**
     * Listar reservas (paginado y con filtros)
     *
     * Filtros: q (número de reserva), estado, id_cliente, id_paquete,
     * fecha_desde y fecha_hasta (sobre fecha_inicio), per_page (máx. 100).
     */
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Reserva::class);

        $perPage = min(max($request->integer('per_page', 15), 1), 100);

        $reservas = Reserva::with(['cliente', 'paquete'])
            ->when($request->filled('q'), fn ($q) => $q->where('numero_reserva', 'like', '%'.$request->q.'%'))
            ->when($request->filled('estado'), fn ($q) => $q->where('estado', $request->estado))
            ->when($request->filled('id_cliente'), fn ($q) => $q->where('id_cliente', $request->id_cliente))
            ->when($request->filled('id_paquete'), fn ($q) => $q->where('id_paquete', $request->id_paquete))
            ->when($request->filled('fecha_desde'), fn ($q) => $q->whereDate('fecha_inicio', '>=', $request->fecha_desde))
            ->when($request->filled('fecha_hasta'), fn ($q) => $q->whereDate('fecha_inicio', '<=', $request->fecha_hasta))
            ->orderByDesc('id_reserva')
            ->paginate($perPage)
            ->withQueryString();

        return ReservaResource::collection($reservas);
    }

    /**
     * Ver una reserva
     */
    public function show(Reserva $reserva)
    {
        Gate::authorize('view', $reserva);

        return new ReservaResource($reserva->load(['cliente', 'paquete']));
    }

    /**
     * Crear una reserva (el saldo lo calcula el procedimiento almacenado)
     */
    public function store(StoreReservaRequest $request)
    {
        $d = $request->validated();

        $resultado = DB::select('CALL sp_reserva_insert(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
            $d['numero_reserva'],
            $d['fecha_inicio'],
            $d['fecha_fin'],
            $d['cantidad_adultos'] ?? 1,
            $d['cantidad_ninos'] ?? 0,
            $d['solicitudes_especiales'] ?? null,
            $d['precio_total'],
            $d['abonos_realizados'],
            $d['estado'] ?? 'Confirmada',
            $d['id_cliente'],
            $d['id_metodo_pago'] ?? 1,
            $d['id_paquete'],
            $d['id_guia'] ?? 1,
        ]);

        $reserva = Reserva::with(['cliente', 'paquete'])->findOrFail($resultado[0]->id_generado);

        return (new ReservaResource($reserva))->response()->setStatusCode(201);
    }

    /**
     * Actualizar una reserva (se envían todos los campos obligatorios)
     */
    public function update(UpdateReservaRequest $request, Reserva $reserva)
    {
        $d = $request->validated();

        DB::select('CALL sp_reserva_update(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
            $reserva->id_reserva,
            $d['numero_reserva'],
            $d['fecha_inicio'],
            $d['fecha_fin'],
            $d['cantidad_adultos'] ?? 1,
            $d['cantidad_ninos'] ?? 0,
            $d['solicitudes_especiales'] ?? null,
            $d['precio_total'],
            $d['abonos_realizados'],
            $d['estado'] ?? $reserva->estado,
            $d['id_cliente'],
            $d['id_metodo_pago'] ?? $reserva->id_metodo_pago,
            $d['id_paquete'],
            $d['id_guia'] ?? $reserva->id_guia,
        ]);

        return new ReservaResource($reserva->fresh(['cliente', 'paquete']));
    }

    /**
     * Eliminar una reserva
     */
    public function destroy(Reserva $reserva)
    {
        Gate::authorize('delete', $reserva);

        try {
            DB::select('CALL sp_reserva_delete(?)', [$reserva->id_reserva]);
        } catch (QueryException $e) {
            if ($e->getCode() === '23000') {
                return response()->json([
                    'message' => 'No se puede eliminar: la reserva tiene registros asociados.',
                ], 409);
            }
            throw $e;
        }

        return response()->noContent();
    }
}