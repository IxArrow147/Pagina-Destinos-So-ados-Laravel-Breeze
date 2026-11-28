<?php

namespace App\Http\Requests\Api\V1;

use App\Models\Reserva;
use Illuminate\Foundation\Http\FormRequest;

class StoreReservaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Reserva::class);
    }

    public function rules(): array
    {
        return [
            'numero_reserva'         => ['required', 'string', 'max:20', 'unique:Reserva,numero_reserva'],
            'fecha_inicio'           => ['required', 'date'],
            'fecha_fin'              => ['required', 'date', 'after_or_equal:fecha_inicio'],
            'cantidad_adultos'       => ['nullable', 'integer', 'min:1'],
            'cantidad_ninos'         => ['nullable', 'integer', 'min:0'],
            'solicitudes_especiales' => ['nullable', 'string'],
            'precio_total'           => ['required', 'numeric', 'min:0'],
            'abonos_realizados'      => ['required', 'numeric', 'min:0', 'lte:precio_total'],
            'estado'                 => ['nullable', 'string', 'max:50'],
            'id_cliente'             => ['required', 'integer', 'exists:Cliente,id_cliente'],
            'id_paquete'             => ['required', 'integer', 'exists:Paquete_Turistico,id_paquete'],
            'id_metodo_pago'         => ['nullable', 'integer', 'exists:Metodo_Pago,id_metodo_pago'],
            'id_guia'                => ['nullable', 'integer', 'exists:Guia_Turistico,id_guia'],
        ];
    }

    public function messages(): array
    {
        return [
            'abonos_realizados.lte' => 'El abono no puede ser mayor al precio total.',
        ];
    }
}