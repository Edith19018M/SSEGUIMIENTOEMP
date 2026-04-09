<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Proyecto;
use App\Models\Region;

class ProyectoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $proyectos = Proyecto::paginate(10);
        return view('proyectos.index', compact('proyectos'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('proyectos.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nombre_proyecto' => 'required|string|max:255|unique:proyectos',
            'descripcion' => 'nullable|string',
            'activo' => 'boolean'
        ]);

        Proyecto::create([
            'nombre_proyecto' => $request->nombre_proyecto,
            'descripcion' => $request->descripcion,
            'activo' => $request->has('activo')
        ]);

        return redirect()->route('proyectos.index')->with('success', 'Proyecto creado exitosamente.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $proyecto = Proyecto::findOrFail($id);

        $regiones = Region::where('id_proyecto', $proyecto->id_proyecto)
            ->withCount([
                'municipios',
                'tecnicos',
                'emprendimientos as emprendimientos_reales' => fn($q) => $q->where('es_idea', false),
                'emprendimientos as incubamientos'          => fn($q) => $q->where('es_idea', true),
            ])
            ->orderBy('nombre_region')
            ->get();

        $emprendimientos = $proyecto->getEmprendimientos()
            ->with(['municipio.region', 'emprendedores'])
            ->get();

        return view('proyectos.show', compact('proyecto', 'regiones', 'emprendimientos'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $proyecto = Proyecto::findOrFail($id);
        return view('proyectos.edit', compact('proyecto'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $proyecto = Proyecto::findOrFail($id);

        $request->validate([
            'nombre_proyecto' => 'required|string|max:255|unique:proyectos,nombre_proyecto,' . $id . ',id_proyecto',
            'descripcion' => 'nullable|string',
            'activo' => 'boolean'
        ]);

        $proyecto->update([
            'nombre_proyecto' => $request->nombre_proyecto,
            'descripcion' => $request->descripcion,
            'activo' => $request->has('activo')
        ]);

        return redirect()->route('proyectos.index')->with('success', 'Proyecto actualizado exitosamente.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $proyecto = Proyecto::findOrFail($id);
        $proyecto->delete();

        return redirect()->route('proyectos.index')->with('success', 'Proyecto eliminado exitosamente.');
    }
}
