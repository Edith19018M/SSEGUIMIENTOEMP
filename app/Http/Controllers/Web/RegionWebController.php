<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Proyecto;
use App\Models\Region;
use App\Models\Usuario;
use Illuminate\Http\Request;

class RegionWebController extends Controller
{
    public function index()
    {
        $regiones = Region::with('proyecto')
            ->withCount('municipios')
            ->orderBy('nombre_region')
            ->get();

        $proyectos = Proyecto::where('activo', true)->orderBy('nombre_proyecto')->get();

        return view('regiones.index', compact('regiones', 'proyectos'));
    }

    public function create()
    {
        $proyectos = Proyecto::where('activo', true)->orderBy('nombre_proyecto')->get();
        return view('regiones.create', compact('proyectos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_region' => [
                'required', 'string', 'max:100',
                \Illuminate\Validation\Rule::unique('regiones')
                    ->where('id_proyecto', $request->id_proyecto),
            ],
            'id_proyecto' => 'required|exists:proyectos,id_proyecto',
        ]);

        Region::create([
            'nombre_region' => $request->nombre_region,
            'id_proyecto'   => $request->id_proyecto,
        ]);

        return redirect()->route('regiones.index')
            ->with('success', 'Región creada correctamente.');
    }

    public function show($id)
    {
        $region = Region::with(['proyecto', 'municipios', 'tecnicos'])
            ->withCount('emprendimientos')
            ->findOrFail($id);

        $tecnicosDisponibles = Usuario::whereHas('rol', fn($q) =>
            $q->where('nombre_rol', Usuario::ROLE_TECNICO)
        )->get();

        return view('regiones.show', compact('region', 'tecnicosDisponibles'));
    }

    public function edit($id)
    {
        $region    = Region::findOrFail($id);
        $proyectos = Proyecto::where('activo', true)->orderBy('nombre_proyecto')->get();
        return view('regiones.edit', compact('region', 'proyectos'));
    }

    public function update(Request $request, $id)
    {
        $region = Region::findOrFail($id);

        $request->validate([
            'nombre_region' => [
                'required', 'string', 'max:100',
                \Illuminate\Validation\Rule::unique('regiones')
                    ->where('id_proyecto', $request->id_proyecto)
                    ->ignore($id, 'id_region'),
            ],
            'id_proyecto' => 'required|exists:proyectos,id_proyecto',
        ]);

        $region->update([
            'nombre_region' => $request->nombre_region,
            'id_proyecto'   => $request->id_proyecto,
        ]);

        return redirect()->route('regiones.index')
            ->with('success', 'Región actualizada correctamente.');
    }

    public function destroy($id)
    {
        $region = Region::withCount('municipios')->findOrFail($id);

        if ($region->municipios_count > 0) {
            return back()->with('error', 'No se puede eliminar la región porque tiene municipios asignados.');
        }

        $region->delete();

        return redirect()->route('regiones.index')
            ->with('success', 'Región eliminada correctamente.');
    }

    // ── Gestión de técnicos asignados ──────────────────────────────────────

    public function asignarTecnico(Request $request, $id)
    {
        $region = Region::findOrFail($id);

        $request->validate([
            'usuario_id' => 'required|exists:usuarios,id_usuario',
        ]);

        $usuario = Usuario::findOrFail($request->usuario_id);

        if (!$usuario->esTecnico()) {
            return back()->with('error', 'Solo se pueden asignar usuarios con rol Técnico.');
        }

        // attach ignora duplicados gracias al unique en la migración
        $region->usuariosAsignados()->syncWithoutDetaching([$usuario->id_usuario]);

        return back()->with('success', "Técnico {$usuario->nombre} asignado a la región.");
    }

    public function quitarTecnico($id, $uid)
    {
        $region = Region::findOrFail($id);
        $region->usuariosAsignados()->detach($uid);

        return back()->with('success', 'Técnico desvinculado de la región.');
    }
}
