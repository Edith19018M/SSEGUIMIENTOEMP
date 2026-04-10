<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Emprendimiento;
use App\Models\Usuario;
use App\Models\SeguimientoEmprendimiento;
use App\Models\Emprendedor;
use App\Models\Asesoria;
use App\Models\Proyecto;
use App\Models\Region;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $usuario = Auth::user();

        if ($usuario->esTecnico()) {
            return $this->dashboardTecnico($usuario);
        }

        $stats = [
            'emprendimientos'    => Emprendimiento::count(),
            'usuarios'           => Usuario::count(),
            'emprendedores'      => Emprendedor::count(),
            'seguimientos_emp'   => SeguimientoEmprendimiento::count(),
            'asesorias'          => Asesoria::count(),
        ];

        $proyectos = Proyecto::where('activo', true)
            ->withCount(['emprendimientos as emprendimientos_count'])
            ->get();

        $emprendimientos = Emprendimiento::with('categoria', 'region')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact('stats', 'proyectos', 'emprendimientos', 'usuario'));
    }

    private function dashboardTecnico(Usuario $usuario)
    {
        // Regiones asignadas al técnico con conteo de emprendimientos
        $regionIds = $usuario->regiones()->pluck('regiones.id_region');

        $regiones = Region::whereIn('id_region', $regionIds)
            ->with('proyecto')
            ->withCount([
                'emprendimientos as emprendimientos_reales' => fn($q) => $q->where('es_idea', false),
                'emprendimientos as incubamientos'          => fn($q) => $q->where('es_idea', true),
            ])
            ->get();

        // Últimos 5 emprendimientos de sus regiones
        $emprendimientos = Emprendimiento::with('categoria', 'region')
            ->whereIn('region_id', $regionIds)
            ->latest()
            ->take(5)
            ->get();

        $stats = [
            'emprendimientos'  => Emprendimiento::whereIn('region_id', $regionIds)->count(),
            'seguimientos_emp' => SeguimientoEmprendimiento::whereHas('emprendimiento',
                fn($q) => $q->whereIn('region_id', $regionIds))->count(),
            'asesorias'        => Asesoria::whereHas('emprendimiento',
                fn($q) => $q->whereIn('region_id', $regionIds))->count(),
        ];

        return view('dashboard', compact('regiones', 'emprendimientos', 'stats', 'usuario'));
    }
}
