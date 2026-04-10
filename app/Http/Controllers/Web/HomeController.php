<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Proyecto;
use App\Models\Emprendimiento;

class HomeController extends Controller
{
    public function index()
    {
        $proyectos = Proyecto::where('activo', true)->get();
        return view('home', compact('proyectos'));
    }

    public function showProyecto($id)
    {
        $proyecto = Proyecto::where('activo', true)->findOrFail($id);
        $emprendimientos = $proyecto->emprendimientos()
            ->where('es_idea', false)
            ->with(['region', 'categoria'])
            ->get();
        return view('proyecto.show', compact('proyecto', 'emprendimientos'));
    }

    public function emprendimientos()
    {
        $emprendimientos = Emprendimiento::where('es_idea', false)
            ->whereHas('region', function ($query) {
                $query->whereHas('proyecto', fn($q) => $q->where('activo', true));
            })->with(['region.proyecto', 'categoria'])->get();
        return view('emprendimientos.public_index', compact('emprendimientos'));
    }
}
