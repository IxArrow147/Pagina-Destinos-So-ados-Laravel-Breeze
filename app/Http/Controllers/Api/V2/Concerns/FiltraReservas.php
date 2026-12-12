<?php

namespace App\Http\Controllers\Api\V2\Concerns;

use App\Models\Reserva;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

trait FiltraReservas
{
    protected function reservasFiltradas(Request $request): Builder
    {
        return Reserva::with(['cliente', 'paquete'])
            ->when($request->filled('q'), fn ($q) => $q->where('numero_reserva', 'like', '%'.$request->q.'%'))
            ->when($request->filled('estado'), fn ($q) => $q->where('estado', $request->estado))
            ->when($request->filled('id_cliente'), fn ($q) => $q->where('id_cliente', $request->id_cliente))
            ->when($request->filled('id_paquete'), fn ($q) => $q->where('id_paquete', $request->id_paquete))
            ->when($request->filled('fecha_desde'), fn ($q) => $q->whereDate('fecha_inicio', '>=', $request->fecha_desde))
            ->when($request->filled('fecha_hasta'), fn ($q) => $q->whereDate('fecha_inicio', '<=', $request->fecha_hasta))
            // Nuevo en v2
            ->when($request->boolean('con_saldo'), fn ($q) => $q->where('saldo_pendiente', '>', 0));
    }
}