<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Validation\Rule;

class UpdateReservaRequest extends StoreReservaRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('reserva'));
    }

    public function rules(): array
    {
        $rules = parent::rules();

        $rules['numero_reserva'] = [
            'required', 'string', 'max:20',
            Rule::unique('Reserva', 'numero_reserva')
                ->ignore($this->route('reserva')->id_reserva, 'id_reserva'),
        ];

        return $rules;
    }
}