<?php

namespace App\Http\Resources\Api\V2;

use Illuminate\Http\Resources\Json\ResourceCollection;

class ReservaCollection extends ResourceCollection
{
    public $collects = ReservaResource::class;

    public function paginationInformation($request, $paginated, $default): array
    {
        return ['paginacion' => [
            'pagina'        => $paginated['current_page'],
            'por_pagina'    => $paginated['per_page'],
            'total'         => $paginated['total'],
            'ultima_pagina' => $paginated['last_page'],
            'hay_mas'       => $paginated['current_page'] < $paginated['last_page'],
        ]];
    }
}