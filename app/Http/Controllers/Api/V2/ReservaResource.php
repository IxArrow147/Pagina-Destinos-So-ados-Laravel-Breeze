<?php

namespace App\Http\Resources\Api\V2;

use App\Models\Reserva;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Reserva
 */
class ReservaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'      => $this->id_reserva,
            'numero'  => $this->numero_reserva,
            'estado'  => $this->estado,
            'periodo' => ['inicio' => $this->fecha_inicio, 'fin' => $this->fecha_fin],
            'personas' => ['adultos' => $this->cantidad_adultos, 'ninos' => $this->cantidad_ninos],
            'montos'  => [
                'total'  => (float) $this->precio_total,
                'abonos' => (float) $this->abonos_realizados,
                'saldo'  => (float) $this->saldo_pendiente,
                'pagada' => (float) $this->saldo_pendiente <= 0,
            ],
            'cliente' => $this->whenLoaded('cliente', fn () => [
                'id' => $this->cliente->id_cliente,
                'nombre' => $this->cliente->nombres_razon_social,
            ]),
            'paquete' => $this->whenLoaded('paquete', fn () => [
                'id' => $this->paquete->id_paquete,
                'nombre' => $this->paquete->nombre_comercial,
            ]),
            'creada_en' => $this->fecha_creacion,
        ];
    }
}