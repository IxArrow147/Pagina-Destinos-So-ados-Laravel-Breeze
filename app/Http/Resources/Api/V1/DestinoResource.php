<?php

namespace App\Http\Resources\Api\V1;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

/**
 * @property int $id_destino
 * @property string $codigo
 * @property string $nombre
 * @property string|null $latitud
 * @property string|null $longitud
 * @property string|null $descripcion
 * @property int|null $nivel_popularidad
 * @property string|null $restricciones
 * @property string|null $imagen
 * @property int $id_tipo_destino
 * @property int $id_pais
 * @property int $id_region
 * @property string|null $tipo_nombre
 * @property string|null $pais_nombre
 * @property string|null $region_nombre
 */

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