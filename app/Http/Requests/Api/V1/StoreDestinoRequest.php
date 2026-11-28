<?php

namespace App\Http\Requests\Api\V1;

use App\Models\Destino;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreDestinoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('create', Destino::class);
    }

    public function rules(): array
    {
        return [
            'codigo'            => ['required', 'string', 'max:20', 'unique:Destino_Turistico,codigo'],
            'nombre'            => ['required', 'string', 'max:150'],
            'latitud'           => ['nullable', 'numeric', 'between:-90,90'],
            'longitud'          => ['nullable', 'numeric', 'between:-180,180'],
            'descripcion'       => ['nullable', 'string'],
            'nivel_popularidad' => ['nullable', 'integer', 'between:1,10'],
            'restricciones'     => ['nullable', 'string'],
            'id_tipo_destino'   => ['required', 'integer', 'exists:Tipo_Destino,id_tipo_destino'],
            'id_pais'           => ['required', 'integer', 'exists:Pais,id_pais'],
            'id_region'         => [
                'required', 'integer',
                Rule::exists('Region', 'id_region')->where('id_pais', $this->input('id_pais')),
            ],
        ];
    }
}