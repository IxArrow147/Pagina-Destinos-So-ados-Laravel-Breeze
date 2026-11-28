<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\StoreDestinoRequest;
use App\Http\Requests\Api\V1\UpdateDestinoRequest;
use App\Http\Resources\Api\V1\DestinoResource;
use App\Models\Destino;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class DestinoController extends Controller
{
    /**
     * Listar destinos (paginado y con filtros)
     *
     * Filtros: q (nombre o código), id_tipo_destino, id_pais, id_region,
     * popularidad_min, per_page (máx. 100).
     */
    public function index(Request $request)
    {
        Gate::authorize('viewAny', Destino::class);

        $perPage = min(max($request->integer('per_page', 15), 1), 100);

        $destinos = DB::table('Destino_Turistico as d')
            ->leftJoin('Tipo_Destino as td', 'd.id_tipo_destino', '=', 'td.id_tipo_destino')
            ->leftJoin('Pais as p', 'd.id_pais', '=', 'p.id_pais')
            ->leftJoin('Region as r', 'd.id_region', '=', 'r.id_region')
            ->select('d.*', 'td.nombre as tipo_nombre', 'p.nombre as pais_nombre', 'r.nombre as region_nombre')
            ->when($request->filled('q'), function ($q) use ($request) {
                $texto = '%'.$request->q.'%';
                $q->where(fn ($w) => $w->where('d.nombre', 'like', $texto)->orWhere('d.codigo', 'like', $texto));
            })
            ->when($request->filled('id_tipo_destino'), fn ($q) => $q->where('d.id_tipo_destino', $request->id_tipo_destino))
            ->when($request->filled('id_pais'), fn ($q) => $q->where('d.id_pais', $request->id_pais))
            ->when($request->filled('id_region'), fn ($q) => $q->where('d.id_region', $request->id_region))
            ->when($request->filled('popularidad_min'), fn ($q) => $q->where('d.nivel_popularidad', '>=', $request->popularidad_min))
            ->orderByDesc('d.id_destino')
            ->paginate($perPage)
            ->withQueryString();

        return DestinoResource::collection($destinos);
    }

    /**
     * Ver un destino
     */
    public function show(Destino $destino)
    {
        Gate::authorize('view', $destino);

        return new DestinoResource($this->buscar($destino->id_destino));
    }

    /**
     * Crear un destino
     */
    public function store(StoreDestinoRequest $request)
    {
        $d = $request->validated();

        $resultado = DB::select('CALL sp_destino_insert(?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
            $d['codigo'],
            $d['nombre'],
            $d['latitud'] ?? null,
            $d['longitud'] ?? null,
            $d['descripcion'] ?? null,
            $d['nivel_popularidad'] ?? null,
            $d['restricciones'] ?? null,
            $d['id_tipo_destino'],
            $d['id_pais'],
            $d['id_region'],
        ]);

        return (new DestinoResource($this->buscar($resultado[0]->id_generado)))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Actualizar un destino (se envían todos los campos)
     */
    public function update(UpdateDestinoRequest $request, Destino $destino)
    {
        $d = $request->validated();

        DB::select('CALL sp_destino_update(?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)', [
            $destino->id_destino,
            $d['codigo'],
            $d['nombre'],
            $d['latitud'] ?? null,
            $d['longitud'] ?? null,
            $d['descripcion'] ?? null,
            $d['nivel_popularidad'] ?? null,
            $d['restricciones'] ?? null,
            $d['id_tipo_destino'],
            $d['id_pais'],
            $d['id_region'],
        ]);

        return new DestinoResource($this->buscar($destino->id_destino));
    }

    /**
     * Eliminar un destino
     */
    public function destroy(Destino $destino)
    {
        Gate::authorize('delete', $destino);

        try {
            DB::select('CALL sp_destino_delete(?)', [$destino->id_destino]);
        } catch (QueryException $e) {
            if ($e->getCode() === '23000') {
                return response()->json([
                    'message' => 'No se puede eliminar: el destino tiene registros asociados.',
                ], 409);
            }
            throw $e;
        }

        if ($destino->imagen) {
            Storage::disk('s3')->delete($destino->imagen);
        }

        return response()->noContent();
    }

    /**
     * Subir o reemplazar la imagen de un destino (multipart/form-data)
     */
    public function imagen(Request $request, Destino $destino)
    {
        Gate::authorize('update', $destino);

        $request->validate([
            'imagen' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $anterior = $destino->imagen;
        $ruta = $request->file('imagen')->store('destinos', 's3');

        DB::select('CALL sp_destino_set_imagen(?, ?)', [$destino->id_destino, $ruta]);

        if ($anterior) {
            Storage::disk('s3')->delete($anterior);
        }

        return new DestinoResource($this->buscar($destino->id_destino));
    }

    private function buscar(int $id): object
    {
        $fila = DB::select('CALL sp_destino_get_by_id(?)', [$id]);
        abort_if(empty($fila), 404, 'Destino no encontrado.');

        return $fila[0];
    }
}