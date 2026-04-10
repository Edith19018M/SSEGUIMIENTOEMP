<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\CategoriaEmprendimiento;
use App\Models\Emprendedor;
use App\Models\Emprendimiento;
use App\Models\Postulante;
use App\Models\Rechazado;
use App\Models\Region;
use App\Models\Rol;
use App\Models\Usuario;
use App\Services\CodigoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PostulanteController extends Controller
{
    public function __construct(private readonly CodigoService $codigoService) {}

    // ── Registro público: Emprendedor ─────────────────────────────────────

    public function formEmprendedor()
    {
        $emprendimientos = Emprendimiento::real()->with('region')->orderBy('nombre')->get();
        $categorias      = CategoriaEmprendimiento::orderBy('nombre_categoria')->get();
        $regiones        = Region::with('proyecto')->orderBy('nombre_region')->get();
        return view('postulantes.registro-emprendedor', compact('emprendimientos', 'categorias', 'regiones'));
    }

    public function storeEmprendedor(Request $request)
    {
        $base = [
            'nombre'    => 'required|string|max:100',
            'apellidos' => 'required|string|max:100',
            'ci'        => 'required|string|max:50|unique:emprendedores,ci|unique:postulantes,ci',
            'edad'      => 'nullable|integer|min:1|max:120',
            'sexo'      => 'nullable|in:M,F,Otro',
            'celular'   => 'nullable|string|max:20',
            'correo'    => 'nullable|email|max:100|unique:usuarios,correo|unique:postulantes,correo',
            'carrera'   => 'nullable|string|max:100',
            'año_estudio' => 'nullable|string|max:50',
            'contrasena'  => 'required|string|min:6|confirmed',
            'tipo_registro' => 'required|in:existente,nuevo',
        ];

        if ($request->tipo_registro === 'existente') {
            $request->validate(array_merge($base, [
                'emprendimiento_id' => 'required|exists:emprendimientos,id_emprendimiento',
            ]));
        } else {
            $request->validate(array_merge($base, [
                'emp_nombre'      => 'required|string|max:255',
                'emp_categoria_id'=> 'required|exists:categorias_emprendimiento,id_categoria',
                'emp_region_id'   => 'required|exists:regiones,id_region',
                'emp_sector_rubro'=> 'nullable|string|max:100',
                'emp_direccion'   => 'nullable|string|max:255',
            ]));
        }

        $correoAcceso = $request->filled('correo') ? $request->correo : ($request->ci . '@emp.local');

        // Verificar correo_acceso no exista ya en postulantes ni usuarios
        if (Postulante::where('correo_acceso', $correoAcceso)->exists() ||
            Usuario::where('correo', $correoAcceso)->exists()) {
            return back()->withErrors(['correo' => 'Ya existe una solicitud o cuenta con este correo.'])->withInput();
        }

        Postulante::create([
            'tipo'            => 'emprendedor',
            'tipo_registro'   => $request->tipo_registro,
            'nombre'          => $request->nombre,
            'apellidos'       => $request->apellidos,
            'edad'            => $request->edad,
            'sexo'            => $request->sexo,
            'ci'              => $request->ci,
            'celular'         => $request->celular,
            'correo'          => $request->correo,
            'correo_acceso'   => $correoAcceso,
            'contrasena'      => Hash::make($request->contrasena),
            'carrera'         => $request->carrera,
            'año_estudio'     => $request->año_estudio,
            'emprendimiento_id' => $request->tipo_registro === 'existente' ? $request->emprendimiento_id : null,
            'emp_nombre'      => $request->emp_nombre,
            'emp_categoria_id'=> $request->emp_categoria_id,
            'emp_region_id'   => $request->emp_region_id,
            'emp_sector_rubro'=> $request->emp_sector_rubro,
            'emp_direccion'   => $request->emp_direccion,
        ]);

        return redirect('/login')->with('success',
            'Solicitud enviada. Tu acceso es: ' . $correoAcceso . '. Espera la aprobación del técnico asignado.'
        );
    }

    // ── Registro público: Incubado ────────────────────────────────────────

    public function formIncubado()
    {
        $incubaciones = Emprendimiento::idea()->with('region')->orderBy('nombre')->get();
        $categorias   = CategoriaEmprendimiento::orderBy('nombre_categoria')->get();
        $regiones     = Region::with('proyecto')->orderBy('nombre_region')->get();
        return view('postulantes.registro-incubado', compact('incubaciones', 'categorias', 'regiones'));
    }

    public function storeIncubado(Request $request)
    {
        $base = [
            'nombre'       => 'required|string|max:100',
            'apellidos'    => 'nullable|string|max:100',
            'celular'      => 'required|string|max:20',
            'correo'       => 'required|email|max:100|unique:usuarios,correo|unique:postulantes,correo',
            'instituto'    => 'required|string|max:255',
            'idea_negocio' => 'required|string|max:2000',
            'contrasena'   => 'required|string|min:6|confirmed',
            'tipo_registro'=> 'required|in:existente,nuevo',
        ];

        if ($request->tipo_registro === 'existente') {
            $request->validate(array_merge($base, [
                'emprendimiento_id' => 'required|exists:emprendimientos,id_emprendimiento',
            ]));
        } else {
            $request->validate(array_merge($base, [
                'emp_nombre'       => 'required|string|max:255',
                'emp_categoria_id' => 'required|exists:categorias_emprendimiento,id_categoria',
                'emp_region_id'    => 'required|exists:regiones,id_region',
                'emp_sector_rubro' => 'nullable|string|max:100',
                'emp_direccion'    => 'nullable|string|max:255',
            ]));
        }

        if (Postulante::where('correo_acceso', $request->correo)->exists() ||
            Usuario::where('correo', $request->correo)->exists()) {
            return back()->withErrors(['correo' => 'Ya existe una solicitud o cuenta con este correo.'])->withInput();
        }

        Postulante::create([
            'tipo'            => 'incubado',
            'tipo_registro'   => $request->tipo_registro,
            'nombre'          => $request->nombre,
            'apellidos'       => $request->apellidos,
            'celular'         => $request->celular,
            'correo'          => $request->correo,
            'correo_acceso'   => $request->correo,
            'contrasena'      => Hash::make($request->contrasena),
            'instituto'       => $request->instituto,
            'idea_negocio'    => $request->idea_negocio,
            'emprendimiento_id' => $request->tipo_registro === 'existente' ? $request->emprendimiento_id : null,
            'emp_nombre'      => $request->emp_nombre,
            'emp_categoria_id'=> $request->emp_categoria_id,
            'emp_region_id'   => $request->emp_region_id,
            'emp_sector_rubro'=> $request->emp_sector_rubro,
            'emp_direccion'   => $request->emp_direccion,
        ]);

        return redirect('/login')->with('success',
            'Solicitud enviada correctamente. Espera la aprobación del técnico asignado.'
        );
    }

    // ── Lista de postulaciones (Técnico+) ─────────────────────────────────

    public function index(Request $request)
    {
        $usuario = auth()->user();
        $query   = Postulante::with(['emprendimientoExistente.region', 'region', 'categoria'])
            ->orderBy('created_at', 'desc');

        if ($usuario->esTecnico()) {
            $regionIds = $usuario->regiones()->pluck('regiones.id_region')->toArray();
            // Incluir postulantes cuya región efectiva sea de este técnico
            $empIds = Emprendimiento::whereIn('region_id', $regionIds)->pluck('id_emprendimiento');
            $query->where(function ($q) use ($regionIds, $empIds) {
                $q->whereIn('emp_region_id', $regionIds)
                  ->orWhereIn('emprendimiento_id', $empIds);
            });
        }

        if ($request->filled('busqueda')) {
            $query->where(function ($q) use ($request) {
                $q->where('nombre', 'like', '%' . $request->busqueda . '%')
                  ->orWhere('correo_acceso', 'like', '%' . $request->busqueda . '%');
            });
        }

        $postulantes = $query->paginate(20)->withQueryString();
        return view('postulantes.index', compact('postulantes'));
    }

    // ── Aprobar postulación ───────────────────────────────────────────────

    public function show($id)
    {
        $postulante = Postulante::with([
            'emprendimientoExistente.region.proyecto',
            'region.proyecto',
            'categoria',
        ])->findOrFail($id);

        $estados = ['pendiente', 'activo', 'finalizado'];
        return view('postulantes.show', compact('postulante', 'estados'));
    }

    public function aprobar(Request $request, $id)
    {
        $postulante = Postulante::findOrFail($id);

        $request->validate([
            'estado_proceso' => 'required|in:pendiente,activo,finalizado',
        ]);

        DB::transaction(function () use ($postulante, $request) {
            if ($postulante->tipo === 'emprendedor') {
                $this->aprobarEmprendedor($postulante, $request->estado_proceso);
            } else {
                $this->aprobarIncubado($postulante, $request->estado_proceso);
            }
            $postulante->delete();
        });

        return redirect('/postulaciones')->with('success',
            'Postulación de ' . $postulante->nombre . ' aprobada exitosamente.'
        );
    }

    private function aprobarEmprendedor(Postulante $p, string $estado): void
    {
        if ($p->tipo_registro === 'nuevo') {
            $emprendimiento = Emprendimiento::create([
                'nombre'          => $p->emp_nombre,
                'categoria_id'    => $p->emp_categoria_id,
                'region_id'       => $p->emp_region_id,
                'sector_rubro'    => $p->emp_sector_rubro,
                'direccion'       => $p->emp_direccion,
                'estado_proceso'  => $estado,
                'es_idea'         => false,
            ]);
            $emprendimientoId = $emprendimiento->id_emprendimiento;
        } else {
            $emprendimientoId = $p->emprendimiento_id;
        }

        [$codigo, $secuencial] = $this->codigoService->generarCodigo($emprendimientoId);

        $emprendedor = Emprendedor::create([
            'id_emprendimiento' => $emprendimientoId,
            'nombre'            => $p->nombre,
            'apellidos'         => $p->apellidos,
            'edad'              => $p->edad,
            'sexo'              => $p->sexo,
            'ci'                => $p->ci,
            'celular'           => $p->celular,
            'correo'            => $p->correo,
            'direccion'         => $p->direccion,
            'carrera'           => $p->carrera,
            'año_estudio'       => $p->año_estudio,
            'codigo'            => $codigo,
            'secuencial_dept'   => $secuencial,
            'estado'            => 'activo',
        ]);

        $rol = Rol::where('nombre_rol', Usuario::ROLE_EMPRENDEDOR)->firstOrFail();
        Usuario::create([
            'nombre'         => $emprendedor->nombre,
            'correo'         => $p->correo_acceso,
            'contraseña'     => $p->contrasena,
            'rol_id'         => $rol->id_rol,
            'emprendedor_id' => $emprendedor->id_emprendedor,
        ]);
    }

    private function aprobarIncubado(Postulante $p, string $estado): void
    {
        if ($p->tipo_registro === 'nuevo') {
            $emprendimiento = Emprendimiento::create([
                'nombre'         => $p->emp_nombre,
                'categoria_id'   => $p->emp_categoria_id,
                'region_id'      => $p->emp_region_id,
                'sector_rubro'   => $p->emp_sector_rubro,
                'direccion'      => $p->emp_direccion,
                'estado_proceso' => $estado,
                'es_idea'        => true,
            ]);
            $emprendimientoId = $emprendimiento->id_emprendimiento;
        } else {
            $emprendimientoId = $p->emprendimiento_id;
        }

        $rol = Rol::where('nombre_rol', Usuario::ROLE_INCUBADO)->firstOrFail();
        Usuario::create([
            'nombre'           => trim($p->nombre . ' ' . ($p->apellidos ?? '')),
            'correo'           => $p->correo_acceso,
            'contraseña'       => $p->contrasena,
            'rol_id'           => $rol->id_rol,
            'emprendimiento_id'=> $emprendimientoId,
            'instituto'        => $p->instituto,
            'idea_negocio'     => $p->idea_negocio,
        ]);
    }

    // ── Rechazar postulación ──────────────────────────────────────────────

    public function rechazar($id)
    {
        $postulante = Postulante::findOrFail($id);

        $regionId = null;
        if ($postulante->tipo_registro === 'nuevo') {
            $regionId = $postulante->emp_region_id;
        } elseif ($postulante->emprendimientoExistente) {
            $regionId = $postulante->emprendimientoExistente->region_id;
        }

        Rechazado::create([
            'correo_acceso'    => $postulante->correo_acceso,
            'nombre'           => $postulante->nombre,
            'tipo'             => $postulante->tipo,
            'region_id'        => $regionId,
            'rechazado_por_id' => auth()->id(),
        ]);

        $postulante->delete();

        return redirect('/postulaciones')->with('success',
            'Postulación de ' . $postulante->nombre . ' rechazada.'
        );
    }

    // ── Admin: ver rechazados ─────────────────────────────────────────────

    public function indexRechazados()
    {
        $rechazados = Rechazado::with(['region', 'rechazadoPor'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        return view('postulantes.rechazados', compact('rechazados'));
    }

    // ── Admin: eliminar ───────────────────────────────────────────────────

    public function destroy($id)
    {
        Postulante::findOrFail($id)->delete();
        return back()->with('success', 'Postulante eliminado.');
    }

    public function destroyRechazado($id)
    {
        Rechazado::findOrFail($id)->delete();
        return back()->with('success', 'Registro eliminado.');
    }
}
