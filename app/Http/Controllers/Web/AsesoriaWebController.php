<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Asesoria;
use App\Models\CompromisoAsesoria;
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
            'tematica'          => 'required|string|max:255',
            'descripcion'       => 'nullable|string',
            'observaciones'     => 'nullable|string',
        ]);

        if (!$this->verificarAccesoTecnico((int) $request->id_emprendimiento)) {
            return back()->with('error', 'Solo puedes crear asesorías para emprendimientos de tus regiones asignadas.');
        }

        $asesoria = Asesoria::create($request->only([
            'id_emprendimiento', 'fecha', 'hora_inicio', 'hora_fin',
            'tipo', 'tematica', 'descripcion', 'observaciones',
        ]));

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
