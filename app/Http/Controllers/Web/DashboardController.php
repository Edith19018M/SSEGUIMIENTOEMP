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
use Illuminate\Support\Facades\DB;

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

        // Una sola query con subconsulta agregada: sin N+1.
        $proyectos = Proyecto::where('activo', true)
            ->withCount(['regionales as emprendimientos_count' => function ($q) {
                $q->join('municipios', 'municipios.id_region', '=', 'regiones.id_region')
                  ->join('emprendimientos', 'emprendimientos.municipio_id', '=', 'municipios.id_municipio')
                  ->select(DB::raw('COUNT(emprendimientos.id_emprendimiento)'));
            }])
            ->get();

        $emprendimientos = Emprendimiento::with('categoria', 'municipio')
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
        $emprendimientos = Emprendimiento::with('categoria', 'municipio')
            ->whereHas('municipio', fn($q) => $q->whereIn('id_region', $regionIds))
            ->latest()
            ->take(5)
            ->get();

        $stats = [
            'emprendimientos'  => Emprendimiento::whereHas('municipio', fn($q) =>
                $q->whereIn('id_region', $regionIds))->count(),
            'seguimientos_emp' => SeguimientoEmprendimiento::whereHas('emprendimiento.municipio', fn($q) =>
                $q->whereIn('id_region', $regionIds))->count(),
            'asesorias'        => Asesoria::whereHas('emprendimiento.municipio', fn($q) =>
                $q->whereIn('id_region', $regionIds))->count(),
        ];

        return view('dashboard', compact('regiones', 'emprendimientos', 'stats', 'usuario'));
    }
}
