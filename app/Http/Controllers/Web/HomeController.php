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
            ->with(['municipio.region', 'productos'])
            ->get();
        return view('proyecto.show', compact('proyecto', 'emprendimientos'));
    }

    public function emprendimientos()
    {
        $emprendimientos = Emprendimiento::whereHas('proyecto', function($query) {
            $query->where('activo', true);
        })->with(['proyecto', 'municipio.region', 'productos'])->get();
        return view('emprendimientos.public_index', compact('emprendimientos'));
    }
}
