<?php

namespace App\Http\Requests\Api\V1;

use Illuminate\Validation\Rule;

class UpdateDestinoRequest extends StoreDestinoRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('update', $this->route('destino'));
    }

    public function rules(): array
    {
        $rules = parent::rules();

        $rules['codigo'] = [
            'required', 'string', 'max:20',
            Rule::unique('Destino_Turistico', 'codigo')
                ->ignore($this->route('destino')->id_destino, 'id_destino'),
        ];

        return $rules;
    }
}