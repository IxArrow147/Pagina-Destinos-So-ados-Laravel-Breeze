<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Reserva;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class CatalogoController extends Controller
{
    public function __invoke(): JsonResponse
    {
        Gate::authorize('viewAny', Reserva::class);

        return response()->json(['data' => [
            'tipos_destino' => DB::table('Tipo_Destino')
                ->select('id_tipo_destino as id', 'nombre')->orderBy('nombre')->get(),
            'paises' => DB::table('Pais')
                ->select('id_pais as id', 'nombre')->orderBy('nombre')->get(),
            'regiones' => DB::table('Region')
                ->select('id_region as id', 'nombre', 'id_pais')->orderBy('nombre')->get(),
            'clientes' => DB::table('Cliente')
                ->select('id_cliente as id', 'nombres_razon_social as nombre')->orderBy('nombres_razon_social')->get(),
            'paquetes' => DB::table('Paquete_Turistico')
                ->select('id_paquete as id', 'nombre_comercial as nombre')->orderBy('nombre_comercial')->get(),
            'metodos_pago' => DB::table('Metodo_Pago')
                ->select('id_metodo_pago as id', 'nombre')->get(),
            'guias' => DB::table('Guia_Turistico')
                ->selectRaw("id_guia as id, CONCAT(nombres, ' ', apellidos) as nombre")->get(),
        ]]);
    }
}