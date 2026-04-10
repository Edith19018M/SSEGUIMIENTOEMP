<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\CategoriaEmprendimiento;
use App\Models\Emprendimiento;
use App\Models\Region;
use App\Models\Rol;
use App\Models\Usuario;
use App\Services\CodigoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class EmprendimientoWebController extends Controller
{
    public function __construct(private readonly CodigoService $codigoService) {}

    public function index(Request $request)
    {
        $usuario = auth()->user();
        $query   = Emprendimiento::with(['categoria', 'region.proyecto', 'emprendedores'])->real();

        // ── Filtro por proyecto madre según rol ──────────────────────────
        $proyectoId = $usuario->proyectoMadreId();

        if ($usuario->esAdmin() || $usuario->esCoordinador()) {
            // Sin restricción de proyecto
        } elseif ($proyectoId) {
            $query->delProyecto($proyectoId);
        } else {
            $query->whereRaw('0 = 1');
        }

        if ($request->filled('busqueda')) {
            $query->where('nombre', 'like', '%' . $request->busqueda . '%');
        }
        if ($request->filled('estado')) {
            $query->where('estado_proceso', $request->estado);
        }

        // Agrupar por proyecto → región
        $todos       = $query->orderBy('nombre')->get();
        $agrupados   = $todos->groupBy(fn($e) => $e->region->proyecto->nombre_proyecto ?? 'Sin proyecto')
                             ->map(fn($g) => $g->groupBy(fn($e) => $e->region->nombre_region ?? 'Sin región'));

        return view('emprendimientos.index', compact('agrupados'));
    }

    public function create()
    {
        $usuario    = auth()->user();
        $categorias = CategoriaEmprendimiento::orderBy('nombre_categoria')->get();

        // Técnico: solo sus regiones asignadas; Admin/Coord: todas las regiones activas
        if ($usuario->esTecnico()) {
            $regiones = $usuario->regiones()->with('proyecto')->get();
        } else {
            $regiones = Region::with('proyecto')->orderBy('nombre_region')->get();
        }

        return view('emprendimientos.create', compact('categorias', 'regiones'));
    }

    public function store(Request $request)
    {
        $usuario = auth()->user();

        $request->validate([
            'nombre'          => 'required|string|max:255',
            'categoria_id'    => 'required|exists:categorias_emprendimiento,id_categoria',
            'region_id'       => 'required|exists:regiones,id_region',
            'estado_proceso'  => 'nullable|string|max:100',
            'direccion'       => 'nullable|string|max:255',
            'sector_rubro'    => 'nullable|string|max:100',
            'emp_es_incubado' => 'nullable|boolean',
            'emp_nombre'      => 'required|string|max:100',
            'emp_apellidos'   => 'required|string|max:100',
            'emp_ci'          => 'nullable|string|max:50',
            'emp_edad'        => 'nullable|integer|min:1|max:120',
            'emp_sexo'        => 'nullable|in:M,F,Otro',
            'emp_celular'     => 'nullable|string|max:20',
            'emp_correo'      => 'nullable|email|max:100|unique:usuarios,correo',
            'emp_carrera'     => 'nullable|string|max:100',
            'emp_año_estudio' => 'nullable|string|max:50',
        ]);

        // Técnico solo puede crear en sus regiones asignadas
        if ($usuario->esTecnico()) {
            $regionIdsAsignadas = $usuario->regiones()->pluck('regiones.id_region');
            if (!$regionIdsAsignadas->contains($request->region_id)) {
                return back()->withErrors(['region_id' => 'Solo puedes crear emprendimientos en tus regiones asignadas.']);
            }
        }

        $correoUsuario   = null;
        $contrasenaPlana = null;

        DB::transaction(function () use ($request, &$correoUsuario, &$contrasenaPlana) {
            $emprendimiento = Emprendimiento::create([
                'nombre'         => $request->nombre,
                'categoria_id'   => $request->categoria_id,
                'region_id'      => $request->region_id,
                'estado_proceso' => $request->estado_proceso ?? 'pendiente',
                'direccion'      => $request->direccion,
                'sector_rubro'   => $request->sector_rubro,
            ]);

            $esIncubado = $request->boolean('emp_es_incubado');
            $prefijo    = $esIncubado ? 'I' : 'E';
            [$codigo, $secuencial] = $this->codigoService->generarCodigo($emprendimiento->id_emprendimiento, $prefijo);

            $emprendedor = $emprendimiento->emprendedores()->create([
                'codigo'          => $codigo,
                'secuencial_dept' => $secuencial,
                'nombre'          => $request->emp_nombre,
                'apellidos'       => $request->emp_apellidos,
                'ci'              => $request->emp_ci,
                'edad'            => $request->emp_edad,
                'sexo'            => $request->emp_sexo,
                'celular'         => $request->emp_celular,
                'correo'          => $request->emp_correo,
                'carrera'         => $request->emp_carrera,
                'año_estudio'     => $request->emp_año_estudio,
                'estado'          => 'activo',
            ]);

            $nombreRol       = $esIncubado ? Usuario::ROLE_INCUBADO : Usuario::ROLE_EMPRENDEDOR;
            $rolObj          = Rol::where('nombre_rol', $nombreRol)->firstOrFail();
            $correoUsuario   = $request->filled('emp_correo')
                                 ? $request->emp_correo
                                 : ($request->emp_ci . '@emp.local');
            $contrasenaPlana = $request->emp_ci ?? Str::random(10);

            Usuario::create([
                'nombre'                  => $emprendedor->nombre,
                'apellido'                => $emprendedor->apellidos,
                'correo'                  => $correoUsuario,
                'contraseña'              => Hash::make($contrasenaPlana),
                'rol_id'                  => $rolObj->id_rol,
                'emprendedor_id'          => $emprendedor->id_emprendedor,
                'debe_cambiar_contrasena' => true,
            ]);
        });

        return redirect('/emprendimientos')
            ->with('success', 'Emprendimiento y usuario creados correctamente.')
            ->with('credenciales', [
                'correo'     => $correoUsuario,
                'contrasena' => $contrasenaPlana,
            ]);
    }

    public function show($id)
    {
        $emprendimiento = Emprendimiento::with([
            'categoria', 'region', 'productos',
            'emprendedores', 'formularios', 'entrevistas',
            'planesNegocio', 'seguimientos.compromisos', 'asesorias',
            'historial',
        ])->findOrFail($id);

        return view('emprendimientos.show', compact('emprendimiento'));
    }

    public function edit($id)
    {
        $emprendimiento = Emprendimiento::with('region')->findOrFail($id);
        $categorias     = CategoriaEmprendimiento::orderBy('nombre_categoria')->get();
        $regiones       = Region::with('proyecto')->orderBy('nombre_region')->get();
        return view('emprendimientos.edit', compact('emprendimiento', 'categorias', 'regiones'));
    }

    public function update(Request $request, $id)
    {
        $emprendimiento = Emprendimiento::findOrFail($id);

        $request->validate([
            'nombre'         => 'required|string|max:255',
            'categoria_id'   => 'required|exists:categorias_emprendimiento,id_categoria',
            'region_id'      => 'required|exists:regiones,id_region',
            'estado_proceso' => 'nullable|string|max:100',
            'direccion'      => 'nullable|string|max:255',
            'sector_rubro'   => 'nullable|string|max:100',
        ]);

        $emprendimiento->update($request->only([
            'nombre', 'categoria_id', 'region_id',
            'estado_proceso', 'direccion', 'sector_rubro',
        ]));

        return redirect('/emprendimientos/' . $id)->with('success', 'Emprendimiento actualizado.');
    }

    public function destroy($id)
    {
        Emprendimiento::findOrFail($id)->delete();
        return redirect('/emprendimientos')->with('success', 'Emprendimiento eliminado.');
    }

    public function indexIncubaciones(Request $request)
    {
        $usuario = auth()->user();
        $query   = Emprendimiento::with(['categoria', 'region.proyecto', 'emprendedores'])->idea();

        $proyectoId = $usuario->proyectoMadreId();
        if ($usuario->esAdmin() || $usuario->esCoordinador()) {
            // sin restricción
        } elseif ($proyectoId) {
            $query->delProyecto($proyectoId);
        } else {
            $query->whereRaw('0 = 1');
        }

        if ($request->filled('busqueda')) {
            $query->where('nombre', 'like', '%' . $request->busqueda . '%');
        }

        $todos      = $query->orderBy('nombre')->get();
        $agrupadas  = $todos->groupBy(fn($i) => $i->region->proyecto->nombre_proyecto ?? 'Sin proyecto')
                            ->map(fn($g) => $g->groupBy(fn($i) => $i->region->nombre_region ?? 'Sin región'));

        return view('incubaciones.index', compact('agrupadas'));
    }

    public function createIncubacion()
    {
        $usuario    = auth()->user();
        $categorias = CategoriaEmprendimiento::orderBy('nombre_categoria')->get();

        if ($usuario->esTecnico()) {
            $regiones = $usuario->regiones()->with('proyecto')->get();
            $incubacionesExistentes = Emprendimiento::idea()
                ->whereIn('region_id', $usuario->regiones()->pluck('regiones.id_region'))
                ->orderBy('nombre')->get(['id_emprendimiento', 'nombre']);
        } else {
            $regiones = Region::with('proyecto')->orderBy('nombre_region')->get();
            $incubacionesExistentes = Emprendimiento::idea()->orderBy('nombre')->get(['id_emprendimiento', 'nombre']);
        }

        return view('incubaciones.create', compact('categorias', 'regiones', 'incubacionesExistentes'));
    }

    public function storeIncubacion(Request $request)
    {
        $usuario  = auth()->user();
        $unirse   = $request->tipo_registro === 'unirse';

        // ── Validación común del incubado ───────────────────────────────
        $request->validate([
            'tipo_registro'   => 'required|in:nueva,unirse',
            'emp_nombre'      => 'required|string|max:100',
            'emp_apellidos'   => 'required|string|max:100',
            'emp_ci'          => 'nullable|string|max:50',
            'emp_edad'        => 'nullable|integer|min:1|max:120',
            'emp_sexo'        => 'nullable|in:M,F,Otro',
            'emp_celular'     => 'nullable|string|max:20',
            'emp_correo'      => 'nullable|email|max:100|unique:usuarios,correo',
            'emp_carrera'     => 'nullable|string|max:100',
            'emp_año_estudio' => 'nullable|string|max:50',
        ]);

        if ($unirse) {
            $request->validate([
                'id_incubacion' => 'required|exists:emprendimientos,id_emprendimiento',
            ]);
        } else {
            $request->validate([
                'nombre'         => 'required|string|max:255',
                'categoria_id'   => 'required|exists:categorias_emprendimiento,id_categoria',
                'region_id'      => 'required|exists:regiones,id_region',
                'estado_proceso' => 'nullable|string|max:100',
                'direccion'      => 'nullable|string|max:255',
                'sector_rubro'   => 'nullable|string|max:100',
            ]);

            if ($usuario->esTecnico()) {
                $regionIdsAsignadas = $usuario->regiones()->pluck('regiones.id_region');
                if (!$regionIdsAsignadas->contains($request->region_id)) {
                    return back()->withErrors(['region_id' => 'Solo puedes crear incubaciones en tus regiones asignadas.']);
                }
            }
        }

        $correoUsuario   = null;
        $contrasenaPlana = null;

        DB::transaction(function () use ($request, $unirse, &$correoUsuario, &$contrasenaPlana) {
            if ($unirse) {
                $emprendimiento = Emprendimiento::where('es_idea', true)->findOrFail($request->id_incubacion);
            } else {
                $emprendimiento = Emprendimiento::create([
                    'nombre'         => $request->nombre,
                    'categoria_id'   => $request->categoria_id,
                    'region_id'      => $request->region_id,
                    'estado_proceso' => $request->estado_proceso ?? 'pendiente',
                    'direccion'      => $request->direccion,
                    'sector_rubro'   => $request->sector_rubro,
                    'es_idea'        => true,
                ]);
            }

            [$codigo, $secuencial] = $this->codigoService->generarCodigo($emprendimiento->id_emprendimiento, 'I');

            $emprendedor = $emprendimiento->emprendedores()->create([
                'codigo'          => $codigo,
                'secuencial_dept' => $secuencial,
                'nombre'          => $request->emp_nombre,
                'apellidos'       => $request->emp_apellidos,
                'ci'              => $request->emp_ci,
                'edad'            => $request->emp_edad,
                'sexo'            => $request->emp_sexo,
                'celular'         => $request->emp_celular,
                'correo'          => $request->emp_correo,
                'carrera'         => $request->emp_carrera,
                'año_estudio'     => $request->emp_año_estudio,
                'estado'          => 'activo',
            ]);

            $rolObj          = Rol::where('nombre_rol', Usuario::ROLE_INCUBADO)->firstOrFail();
            $correoUsuario   = $request->filled('emp_correo') ? $request->emp_correo : ($request->emp_ci . '@emp.local');
            $contrasenaPlana = $request->emp_ci ?? Str::random(10);

            Usuario::create([
                'nombre'                  => $emprendedor->nombre,
                'apellido'                => $emprendedor->apellidos,
                'correo'                  => $correoUsuario,
                'contraseña'              => Hash::make($contrasenaPlana),
                'rol_id'                  => $rolObj->id_rol,
                'emprendedor_id'          => $emprendedor->id_emprendedor,
                'emprendimiento_id'       => $emprendimiento->id_emprendimiento,
                'en_incubacion'           => true,
                'debe_cambiar_contrasena' => true,
            ]);
        });

        return redirect('/incubaciones')
            ->with('success', $unirse ? 'Incubado añadido al grupo correctamente.' : 'Incubación y usuario creados correctamente.')
            ->with('credenciales', ['correo' => $correoUsuario, 'contrasena' => $contrasenaPlana]);
    }
}
