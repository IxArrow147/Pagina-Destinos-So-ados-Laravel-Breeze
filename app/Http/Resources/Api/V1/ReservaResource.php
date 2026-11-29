<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\Reserva;

/**
 * @mixin Reserva
 */
class ReservaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                     => $this->id_reserva,
            'numero_reserva'         => $this->numero_reserva,
            'fecha_creacion'         => $this->fecha_creacion,
            'fecha_inicio'           => $this->fecha_inicio,
            'fecha_fin'              => $this->fecha_fin,
            'cantidad_adultos'       => $this->cantidad_adultos,
            'cantidad_ninos'         => $this->cantidad_ninos,
            'solicitudes_especiales' => $this->solicitudes_especiales,
            'precio_total'           => (float) $this->precio_total,
            'abonos_realizados'      => (float) $this->abonos_realizados,
            'saldo_pendiente'        => (float) $this->saldo_pendiente,
            'estado'                 => $this->estado,
            'id_metodo_pago'         => $this->id_metodo_pago,
            'id_guia'                => $this->id_guia,
            'cliente' => $this->whenLoaded('cliente', fn () => [
                'id'     => $this->cliente->id_cliente,
                'nombre' => $this->cliente->nombres_razon_social,
            ]),
            'paquete' => $this->whenLoaded('paquete', fn () => [
                'id'     => $this->paquete->id_paquete,
                'nombre' => $this->paquete->nombre_comercial,
            ]),
        ];
    }
}