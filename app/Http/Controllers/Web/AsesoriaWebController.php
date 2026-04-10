<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Asesoria;
use App\Models\CompromisoAsesoria;
use App\Models\Emprendedor;
use App\Models\Emprendimiento;
use Illuminate\Http\Request;

class AsesoriaWebController extends Controller
{
    /**
     * Verifica que el Técnico autenticado tenga permiso de gestionar
     * el emprendimiento dado (debe estar en una de sus regiones asignadas).
     * Admin y Coordinador pasan siempre.
     */
    private function verificarAccesoTecnico(int $emprendimientoId): bool
    {
        $usuario = auth()->user();

        if ($usuario->esAdmin() || $usuario->esCoordinador()) {
            return true;
        }

        if ($usuario->esTecnico()) {
            $regionIdsAsignadas = $usuario->regiones()->pluck('regiones.id_region');
            $emp = Emprendimiento::find($emprendimientoId);

            return $emp && $regionIdsAsignadas->contains($emp->region_id);
        }

        return false;
    }

    public function index(Request $request)
    {
        $query = Asesoria::with('emprendimiento', 'compromisos');

        if ($request->filled('emprendimiento_id')) {
            $query->where('id_emprendimiento', $request->emprendimiento_id);
        }

        $asesorias = $query->latest()->paginate(15)->withQueryString();
        return view('asesorias.index', compact('asesorias'));
    }

    public function historialEmprendimientos(Request $request)
    {
        $titulo = 'Historial de Actividades — Emprendimientos';
        $grupos = $this->buildHistorialGrupos($request, false);
        return view('asesorias.historial', compact('grupos', 'titulo'));
    }

    public function historialIncubaciones(Request $request)
    {
        $titulo = 'Historial de Actividades — Incubaciones';
        $grupos = $this->buildHistorialGrupos($request, true);
        return view('asesorias.historial', compact('grupos', 'titulo'));
    }

    /**
     * Construye grupos de compromisos pendientes (no ejecutados) por emprendimiento.
     * Cada grupo: ['emprendimiento', 'emprendedores', 'compromisos']
     */
    private function buildHistorialGrupos(Request $request, bool $esIdea): array
    {
        $usuario = auth()->user();

        $compQuery = CompromisoAsesoria::with(['asesoria.emprendimiento.region.proyecto'])
            ->whereHas('asesoria.emprendimiento', function ($q) use ($esIdea) {
                $q->where('es_idea', $esIdea);
            })
            ->where('estado', '!=', 'ejecutado')
            ->orderBy('fecha');

        if ($usuario->esTecnico()) {
            $regionIds = $usuario->regiones()->pluck('regiones.id_region');
            $compQuery->whereHas('asesoria.emprendimiento', fn($q) =>
                $q->whereIn('region_id', $regionIds)
            );
        }

        if ($request->filled('busqueda')) {
            $compQuery->whereHas('asesoria.emprendimiento', fn($q) =>
                $q->where('nombre', 'like', '%' . $request->busqueda . '%')
            );
        }

        $compromisos = $compQuery->get();

        // Agrupar por emprendimiento
        $porEmprendimiento = $compromisos->groupBy(fn($c) => $c->asesoria?->id_emprendimiento);

        $grupos = [];
        foreach ($porEmprendimiento as $empId => $comps) {
            $emp = $comps->first()->asesoria?->emprendimiento;
            if (!$emp) continue;

            $emprendedores = Emprendedor::where('id_emprendimiento', $empId)
                ->orderBy('nombre')
                ->get(['nombre', 'apellidos']);

            $grupos[] = [
                'emprendimiento' => $emp,
                'emprendedores'  => $emprendedores,
                'compromisos'    => $comps,
            ];
        }

        return $grupos;
    }

    public function create()
    {
        return view('asesorias.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_emprendimiento' => 'required|exists:emprendimientos,id_emprendimiento',
            'fecha'             => 'required|date',
            'hora_inicio'       => 'required',
            'hora_fin'          => 'required',
            'tipo'              => 'required|string|max:100',
            'tematica'          => 'nullable|array',
            'tematica_otro'     => 'nullable|string|max:255',
            'descripcion'       => 'nullable|string',
            'observaciones'     => 'nullable|string',
            'compromisos'       => 'nullable|array',
            'compromisos.*.actividad'   => 'required_with:compromisos|string|max:255',
            'compromisos.*.responsable' => 'required_with:compromisos|string|max:255',
            'compromisos.*.fecha'       => 'required_with:compromisos|date',
            'compromisos_prev'  => 'nullable|array',
        ]);

        if (!$this->verificarAccesoTecnico((int) $request->id_emprendimiento)) {
            return back()->with('error', 'Solo puedes crear asesorías para emprendimientos de tus regiones asignadas.');
        }

        // Construir string de temáticas
        $tematicas = $request->input('tematica', []);
        if (in_array('otro', $tematicas) && $request->filled('tematica_otro')) {
            $tematicas = array_filter($tematicas, fn($t) => $t !== 'otro');
            $tematicas[] = 'otro: ' . $request->tematica_otro;
        }
        $tematicaStr = implode(' | ', array_filter($tematicas));

        $asesoria = Asesoria::create([
            'id_emprendimiento' => $request->id_emprendimiento,
            'fecha'             => $request->fecha,
            'hora_inicio'       => $request->hora_inicio,
            'hora_fin'          => $request->hora_fin,
            'tipo'              => $request->tipo,
            'tematica'          => $tematicaStr,
            'descripcion'       => $request->descripcion,
            'observaciones'     => $request->observaciones,
        ]);

        // Actualizar estados de compromisos anteriores
        if ($request->filled('compromisos_prev')) {
            foreach ($request->compromisos_prev as $idComp => $datos) {
                $comp = CompromisoAsesoria::find($idComp);
                if ($comp && isset($datos['estado'])) {
                    $comp->update(['estado' => $datos['estado']]);
                }
            }
        }

        // Crear nuevos compromisos
        if ($request->filled('compromisos')) {
            foreach ($request->compromisos as $c) {
                if (!empty($c['actividad'])) {
                    CompromisoAsesoria::create([
                        'id_asesoria' => $asesoria->id_asesoria,
                        'actividad'   => $c['actividad'],
                        'responsable' => $c['responsable'],
                        'fecha'       => $c['fecha'],
                        'estado'      => 'en_proceso',
                    ]);
                }
            }
        }

        return redirect('/asesorias/' . $asesoria->id_asesoria)
            ->with('success', 'Asesoría creada exitosamente.');
    }

    public function show($id)
    {
        $asesoria = Asesoria::with('emprendimiento', 'compromisos')->findOrFail($id);
        return view('asesorias.show', compact('asesoria'));
    }

    public function edit($id)
    {
        $asesoria = Asesoria::with('emprendimiento')->findOrFail($id);

        if (!$this->verificarAccesoTecnico((int) $asesoria->id_emprendimiento)) {
            return redirect('/asesorias')->with('error', 'No tienes permiso para editar esta asesoría.');
        }

        return view('asesorias.edit', compact('asesoria'));
    }

    public function update(Request $request, $id)
    {
        $asesoria = Asesoria::findOrFail($id);

        $request->validate([
            'id_emprendimiento' => 'required|exists:emprendimientos,id_emprendimiento',
            'fecha'             => 'required|date',
            'hora_inicio'       => 'required',
            'hora_fin'          => 'required',
            'tipo'              => 'required|string|max:100',
            'tematica'          => 'required|string|max:255',
            'descripcion'       => 'nullable|string',
            'observaciones'     => 'nullable|string',
        ]);

        if (!$this->verificarAccesoTecnico((int) $request->id_emprendimiento)) {
            return back()->with('error', 'Solo puedes gestionar asesorías de emprendimientos en tus regiones asignadas.');
        }

        $asesoria->update($request->only([
            'id_emprendimiento', 'fecha', 'hora_inicio', 'hora_fin',
            'tipo', 'tematica', 'descripcion', 'observaciones',
        ]));

        return redirect('/asesorias/' . $id)->with('success', 'Asesoría actualizada.');
    }

    public function destroy($id)
    {
        $asesoria = Asesoria::findOrFail($id);

        if (!$this->verificarAccesoTecnico((int) $asesoria->id_emprendimiento)) {
            return redirect('/asesorias')->with('error', 'No tienes permiso para eliminar esta asesoría.');
        }

        $asesoria->delete();
        return redirect('/asesorias')->with('success', 'Asesoría eliminada.');
    }

    public function storeCompromiso(Request $request, $id)
    {
        $asesoria = Asesoria::findOrFail($id);

        if (!$this->verificarAccesoTecnico((int) $asesoria->id_emprendimiento)) {
            return back()->with('error', 'No tienes permiso para agregar compromisos a esta asesoría.');
        }

        $request->validate([
            'actividad'   => 'required|string|max:255',
            'responsable' => 'required|string|max:255',
            'fecha'       => 'required|date',
            'estado'      => 'required|string|max:100',
        ]);

        CompromisoAsesoria::create([
            'id_asesoria' => $id,
            'actividad'   => $request->actividad,
            'responsable' => $request->responsable,
            'fecha'       => $request->fecha,
            'estado'      => $request->estado,
        ]);

        return back()->with('success', 'Compromiso agregado.');
    }

    public function destroyCompromiso($id)
    {
        $compromiso = CompromisoAsesoria::findOrFail($id);
        $asesoria   = Asesoria::find($compromiso->id_asesoria);

        if ($asesoria && !$this->verificarAccesoTecnico((int) $asesoria->id_emprendimiento)) {
            return back()->with('error', 'No tienes permiso para eliminar este compromiso.');
        }

        $compromiso->delete();
        return back()->with('success', 'Compromiso eliminado.');
    }
}
