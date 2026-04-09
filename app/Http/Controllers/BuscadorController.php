<?php

namespace App\Http\Controllers;

use App\Models\CompromisoAsesoria;
use App\Models\Emprendimiento;
use App\Models\Emprendedor;
use App\Models\Municipio;
use App\Models\SeguimientoEmprendimiento;
use Illuminate\Http\Request;

class BuscadorController extends Controller
{
    private const PER_PAGE = 20;

    /**
     * Busca municipios para Select2 AJAX.
     * GET /buscar/municipios?q=xxx&page=1
     */
    public function municipios(Request $request)
    {
        $q     = trim($request->input('q', ''));
        $page  = max(1, (int) $request->input('page', 1));
        $limit = self::PER_PAGE;
        $offset = ($page - 1) * $limit;

        $query = Municipio::with('region')->select('id_municipio', 'nombre_municipio', 'id_region');

        if ($q !== '') {
            $query->where('nombre_municipio', 'like', "%{$q}%");
        }

        $total   = $query->count();
        $records = $query->orderBy('nombre_municipio')->skip($offset)->take($limit)->get();

        return response()->json([
            'items' => $records->map(fn ($m) => [
                'id'   => $m->id_municipio,
                'text' => $m->nombre_municipio . ($m->region ? ' (' . $m->region->nombre_region . ')' : ''),
            ]),
            'more' => ($offset + $limit) < $total,
        ]);
    }

    /**
     * Busca emprendimientos para Select2 AJAX.
     * GET /buscar/emprendimientos?q=xxx&page=1
     */
    public function emprendimientos(Request $request)
    {
        $q     = trim($request->input('q', ''));
        $page  = max(1, (int) $request->input('page', 1));
        $limit = self::PER_PAGE;
        $offset = ($page - 1) * $limit;

        $query = Emprendimiento::select('id_emprendimiento', 'nombre', 'es_idea');

        if ($q !== '') {
            $query->where('nombre', 'like', "%{$q}%");
        }

        $total   = $query->count();
        $records = $query->orderBy('nombre')->skip($offset)->take($limit)->get();

        return response()->json([
            'items' => $records->map(fn ($e) => [
                'id'   => $e->id_emprendimiento,
                'text' => ($e->es_idea ? '[Incubado] ' : '') . $e->nombre,
            ]),
            'more' => ($offset + $limit) < $total,
        ]);
    }

    /**
     * Devuelve los emprendedores de un emprendimiento específico.
     * GET /buscar/emprendedores-emprendimiento/{emprendimientoId}
     */
    public function emprendedoresPorEmprendimiento($emprendimientoId)
    {
        $emprendedores = Emprendedor::where('id_emprendimiento', $emprendimientoId)
            ->orderBy('nombre')
            ->get(['id_emprendedor', 'nombre', 'apellidos', 'ci']);

        return response()->json([
            'emprendedores' => $emprendedores->map(fn ($e) => [
                'id'     => $e->id_emprendedor,
                'nombre' => trim($e->nombre . ' ' . ($e->apellidos ?? '')),
                'ci'     => $e->ci ?? '',
            ]),
        ]);
    }

    /**
     * Busca emprendedores para Select2 AJAX.
     * GET /buscar/emprendedores?q=xxx&page=1
     */
    public function emprendedores(Request $request)
    {
        $q     = trim($request->input('q', ''));
        $page  = max(1, (int) $request->input('page', 1));
        $limit = self::PER_PAGE;
        $offset = ($page - 1) * $limit;

        $query = Emprendedor::select('id_emprendedor', 'nombre', 'apellidos', 'ci');

        if ($q !== '') {
            $query->where('nombre', 'like', "%{$q}%")
                  ->orWhere('ci', 'like', "%{$q}%");
        }

        $total   = $query->count();
        $records = $query->orderBy('nombre')->skip($offset)->take($limit)->get();

        return response()->json([
            'items' => $records->map(fn ($e) => [
                'id'   => $e->id_emprendedor,
                'text' => trim($e->nombre . ' ' . ($e->apellidos ?? '')) . ($e->ci ? " ({$e->ci})" : ''),
            ]),
            'more' => ($offset + $limit) < $total,
        ]);
    }

    /**
     * Compromisos pendientes (estado != ejecutado) de un emprendimiento.
     * GET /buscar/compromisos-pendientes/{emprendimientoId}
     */
    public function compromisosPendientes($emprendimientoId)
    {
        $compromisos = CompromisoAsesoria::whereHas('asesoria', fn($q) =>
                $q->where('id_emprendimiento', $emprendimientoId)
            )
            ->where('estado', '!=', 'ejecutado')
            ->with('asesoria:id_asesoria,fecha')
            ->orderBy('fecha')
            ->get(['id_compromiso', 'id_asesoria', 'actividad', 'responsable', 'fecha', 'estado']);

        return response()->json([
            'compromisos' => $compromisos->map(fn($c) => [
                'id_compromiso' => $c->id_compromiso,
                'actividad'     => $c->actividad,
                'responsable'   => $c->responsable,
                'fecha'         => $c->fecha?->format('d/m/Y'),
                'estado'        => $c->estado,
                'asesoria_fecha'=> $c->asesoria?->fecha,
            ]),
        ]);
    }

    /**
     * Devuelve el siguiente número de seguimiento para un emprendimiento.
     * GET /buscar/siguiente-seguimiento/{id}
     */
    public function siguienteSeguimiento($id)
    {
        $max = SeguimientoEmprendimiento::where('id_emprendimiento', $id)->max('numero_seguimiento') ?? 0;

        return response()->json(['siguiente' => $max + 1]);
    }
}
