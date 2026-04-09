<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Emprendimiento;
use App\Models\Usuario;
use App\Models\SeguimientoEmprendimiento;
use App\Models\Emprendedor;
use App\Models\Asesoria;
use App\Models\Proyecto;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'emprendimientos'    => Emprendimiento::count(),
            'usuarios'           => Usuario::count(),
            'emprendedores'      => Emprendedor::count(),
            'seguimientos_emp'   => SeguimientoEmprendimiento::count(),
            'asesorias'          => Asesoria::count(),
        ];

        $proyectos = Proyecto::where('activo', true)
            ->get()
            ->map(function ($proyecto) {
                $municipioIds = $proyecto->municipios()->pluck('id_municipio');
                $proyecto->emprendimientos_count = Emprendimiento::whereIn('municipio_id', $municipioIds)->count();
                return $proyecto;
            });

        $emprendimientos = Emprendimiento::with('categoria', 'municipio')
            ->latest()
            ->take(5)
            ->get();

        $usuario = Auth::user();

        return view('dashboard', compact('stats', 'proyectos', 'emprendimientos', 'usuario'));
    }
}
