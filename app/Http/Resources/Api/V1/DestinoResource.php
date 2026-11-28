<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class DestinoResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'                => $this->id_destino,
            'codigo'            => $this->codigo,
            'nombre'            => $this->nombre,
            'latitud'           => $this->latitud !== null ? (float) $this->latitud : null,
            'longitud'          => $this->longitud !== null ? (float) $this->longitud : null,
            'descripcion'       => $this->descripcion,
            'nivel_popularidad' => $this->nivel_popularidad,
            'restricciones'     => $this->restricciones,
            'imagen_url'        => $this->imagen
                ? Storage::disk('s3')->temporaryUrl($this->imagen, now()->addMinutes(30))
                : null,
            'tipo'   => ['id' => $this->id_tipo_destino, 'nombre' => $this->tipo_nombre],
            'pais'   => ['id' => $this->id_pais,         'nombre' => $this->pais_nombre],
            'region' => ['id' => $this->id_region,       'nombre' => $this->region_nombre],
        ];
    }
}