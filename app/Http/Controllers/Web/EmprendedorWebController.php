<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Emprendedor;
use App\Models\Emprendimiento;
use App\Models\Rol;
use App\Models\Usuario;
use App\Services\CodigoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class EmprendedorWebController extends Controller
{
    public function __construct(private readonly CodigoService $codigoService) {}

    public function index(Request $request)
    {
        $usuario = auth()->user();
        $esAdmin = $usuario->esAdmin() || $usuario->esCoordinador();

        $query = $esAdmin
            ? Emprendedor::withTrashed()->with('emprendimiento')
            : Emprendedor::with('emprendimiento');

        if ($request->filled('busqueda')) {
            $query->where(function ($q) use ($request) {
                $q->where('nombre', 'like', '%' . $request->busqueda . '%')
                  ->orWhere('apellidos', 'like', '%' . $request->busqueda . '%')
                  ->orWhere('ci', 'like', '%' . $request->busqueda . '%')
                  ->orWhere('codigo', 'like', '%' . $request->busqueda . '%');
            });
        }

        if ($request->filled('estado')) {
            if ($request->estado === 'eliminado') {
                $query->onlyTrashed();
            } else {
                $query->where('estado', $request->estado)->whereNull('deleted_at');
            }
        }

        $emprendedores = $query->latest()->paginate(15)->withQueryString();
        return view('emprendedores.index', compact('emprendedores', 'esAdmin'));
    }

    public function create()
    {
        $emprendimiento_id = request('emprendimiento_id');
        $categorias        = \App\Models\CategoriaEmprendimiento::orderBy('nombre_categoria')->get();
        $regiones          = \App\Models\Region::with('proyecto')->orderBy('nombre_region')->get();
        return view('emprendedores.create', compact('emprendimiento_id', 'categorias', 'regiones'));
    }

    public function store(Request $request)
    {
        $crearNuevo = $request->tipo_registro === 'nuevo';

        $request->validate([
            'tipo_registro' => 'required|in:existente,nuevo',
            'nombre'        => 'required|string|max:100',
            'apellidos'     => 'required|string|max:100',
            'edad'          => 'nullable|integer|min:1|max:120',
            'sexo'          => 'nullable|in:M,F,Otro',
            'ci'            => 'required|string|max:50|unique:emprendedores,ci',
            'celular'       => 'nullable|string|max:20',
            'correo'        => 'nullable|email|max:100',
            'direccion'     => 'nullable|string|max:255',
            'carrera'       => 'nullable|string|max:100',
            'año_estudio'   => 'nullable|string|max:50',
        ]);

        if ($crearNuevo) {
            $request->validate([
                'emp_nombre'    => 'required|string|max:255',
                'emp_categoria' => 'required|exists:categorias_emprendimiento,id_categoria',
                'emp_region'    => 'required|exists:regiones,id_region',
            ]);
        } else {
            $request->validate([
                'id_emprendimiento' => 'required|exists:emprendimientos,id_emprendimiento',
            ]);
        }

        $correoUsuario   = $request->ci . '@emp.local';
        $contrasenaPlana = Str::random(12);

        DB::transaction(function () use ($request, $crearNuevo, $correoUsuario, $contrasenaPlana) {
            if ($crearNuevo) {
                $emprendimiento = \App\Models\Emprendimiento::create([
                    'nombre'         => $request->emp_nombre,
                    'categoria_id'   => $request->emp_categoria,
                    'region_id'      => $request->emp_region,
                    'es_idea'        => false,
                    'estado_proceso' => 'activo',
                ]);
                $idEmprendimiento = $emprendimiento->id_emprendimiento;
            } else {
                $idEmprendimiento = $request->id_emprendimiento;
            }

            [$codigo, $secuencial] = $this->codigoService->generarCodigo($idEmprendimiento);

            $emprendedor = Emprendedor::create(array_merge(
                $request->only(['nombre', 'apellidos', 'edad', 'sexo', 'ci', 'celular', 'correo', 'direccion', 'carrera', 'año_estudio']),
                ['id_emprendimiento' => $idEmprendimiento, 'codigo' => $codigo, 'secuencial_dept' => $secuencial, 'estado' => 'activo']
            ));

            $rolEmprendedor = Rol::where('nombre_rol', Usuario::ROLE_EMPRENDEDOR)->firstOrFail();
            Usuario::create([
                'nombre'                  => $emprendedor->nombre,
                'apellido'                => $emprendedor->apellidos,
                'correo'                  => $correoUsuario,
                'contraseña'              => Hash::make($contrasenaPlana),
                'rol_id'                  => $rolEmprendedor->id_rol,
                'emprendedor_id'          => $emprendedor->id_emprendedor,
                'debe_cambiar_contrasena' => true,
            ]);
        });

        $destino = $request->filled('redirect_to') ? $request->redirect_to : '/emprendedores';
        return redirect($destino)
            ->with('success', 'Emprendedor registrado correctamente.')
            ->with('credenciales', ['correo' => $correoUsuario, 'contrasena' => $contrasenaPlana]);
    }

    public function show($id)
    {
        $emprendedor = Emprendedor::with('emprendimiento.categoria')->findOrFail($id);
        return view('emprendedores.show', compact('emprendedor'));
    }

    public function edit($id)
    {
        $emprendedor = Emprendedor::with('emprendimiento')->findOrFail($id);
        return view('emprendedores.edit', compact('emprendedor'));
    }

    public function update(Request $request, $id)
    {
        $emprendedor = Emprendedor::findOrFail($id);

        $request->validate([
            'edad'      => 'nullable|integer|min:1|max:120',
            'celular'   => 'nullable|string|max:20',
            'correo'    => 'nullable|email|max:100',
            'direccion' => 'nullable|string|max:255',
        ]);

        $emprendedor->update($request->only(['edad', 'celular', 'correo', 'direccion']));

        return redirect('/emprendedores/' . $id)->with('success', 'Datos de contacto actualizados.');
    }

    public function destroy($id)
    {
        Emprendedor::findOrFail($id)->delete();
        return back()->with('success', 'Emprendedor dado de baja del sistema.');
    }

    public function restore($id)
    {
        Emprendedor::withTrashed()->findOrFail($id)->restore();
        return back()->with('success', 'Emprendedor restaurado.');
    }

    public function cambiarEstado(Request $request, $id)
    {
        $request->validate([
            'estado' => 'required|in:activo,inactivo,abandono,egresado',
        ]);

        Emprendedor::withTrashed()->findOrFail($id)->update(['estado' => $request->estado]);
        return back()->with('success', 'Estado actualizado a "' . $request->estado . '".');
    }

    public function registroPublico()
    {
        $emprendimientos = Emprendimiento::real()->orderBy('nombre')->get(['id_emprendimiento', 'nombre']);
        return view('emprendedores.registro-publico', compact('emprendimientos'));
    }

    public function registroPublicoStore(Request $request)
    {
        $request->validate([
            'id_emprendimiento' => 'required|exists:emprendimientos,id_emprendimiento',
            'nombre'            => 'required|string|max:100',
            'apellidos'         => 'required|string|max:100',
            'edad'              => 'nullable|integer|min:1|max:120',
            'sexo'              => 'nullable|in:M,F,Otro',
            'ci'                => 'required|string|max:50|unique:emprendedores,ci',
            'celular'           => 'nullable|string|max:20',
            'correo'            => 'nullable|email|max:100|unique:usuarios,correo',
            'direccion'         => 'nullable|string|max:255',
            'carrera'           => 'nullable|string|max:100',
            'año_estudio'       => 'nullable|string|max:50',
            'contrasena'        => 'required|string|min:6|confirmed',
        ]);

        $correoUsuario = $request->filled('correo')
            ? $request->correo
            : $request->ci . '@emp.local';

        DB::transaction(function () use ($request, $correoUsuario) {
            [$codigo, $secuencial] = $this->codigoService->generarCodigo($request->id_emprendimiento);

            $emprendedor = Emprendedor::create(array_merge(
                $request->only([
                    'id_emprendimiento', 'nombre', 'apellidos',
                    'edad', 'sexo', 'ci', 'celular', 'correo',
                    'direccion', 'carrera', 'año_estudio',
                ]),
                ['codigo' => $codigo, 'secuencial_dept' => $secuencial, 'estado' => 'activo']
            ));

            $rolEmprendedor = Rol::where('nombre_rol', Usuario::ROLE_EMPRENDEDOR)->first();
            if ($rolEmprendedor) {
                Usuario::create([
                    'nombre'         => $emprendedor->nombre,
                    'apellido'       => $emprendedor->apellidos,
                    'correo'         => $correoUsuario,
                    'contraseña'     => Hash::make($request->contrasena),
                    'rol_id'         => $rolEmprendedor->id_rol,
                    'emprendedor_id' => $emprendedor->id_emprendedor,
                ]);
            }
        });

        return redirect('/login')->with('success',
            'Registro exitoso. Tu usuario de acceso es: ' . $correoUsuario
        );
    }
}
