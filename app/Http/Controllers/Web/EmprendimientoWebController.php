<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Emprendimiento;
use App\Models\CategoriaEmprendimiento;
use App\Models\Municipio;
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
        $query = Emprendimiento::with('categoria', 'municipio', 'emprendedores');

        if ($request->filled('busqueda')) {
            $query->where('nombre', 'like', '%' . $request->busqueda . '%');
        }
        if ($request->filled('estado')) {
            $query->where('estado_proceso', $request->estado);
        }

        $emprendimientos = $query->latest()->paginate(15)->withQueryString();
        return view('emprendimientos.index', compact('emprendimientos'));
    }

    public function create()
    {
        $categorias = CategoriaEmprendimiento::orderBy('nombre_categoria')->get();
        return view('emprendimientos.create', compact('categorias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            // Datos del emprendimiento
            'nombre'             => 'required|string|max:255',
            'categoria_id'       => 'required|exists:categorias_emprendimiento,id_categoria',
            'municipio_id'       => 'required|exists:municipios,id_municipio',
            'estado_proceso'     => 'nullable|string|max:100',
            'direccion'          => 'nullable|string|max:255',
            'sector_rubro'       => 'nullable|string|max:100',
            // Datos del primer emprendedor (obligatorio)
            'emp_es_incubado'    => 'nullable|boolean',
            'emp_nombre'         => 'required|string|max:100',
            'emp_apellidos'      => 'required|string|max:100',
            'emp_ci'             => 'nullable|string|max:50',
            'emp_edad'           => 'nullable|integer|min:1|max:120',
            'emp_sexo'           => 'nullable|in:M,F,Otro',
            'emp_celular'        => 'nullable|string|max:20',
            'emp_correo'         => 'nullable|email|max:100|unique:usuarios,correo',
            'emp_carrera'        => 'nullable|string|max:100',
            'emp_año_estudio'    => 'nullable|string|max:50',
        ]);

        $correoUsuario   = null;
        $contrasenaPlana = null;

        DB::transaction(function () use ($request, &$correoUsuario, &$contrasenaPlana) {
            $emprendimiento = Emprendimiento::create([
                'nombre'         => $request->nombre,
                'categoria_id'   => $request->categoria_id,
                'municipio_id'   => $request->municipio_id,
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
            'categoria', 'municipio', 'productos',
            'emprendedores', 'formularios', 'entrevistas',
            'planesNegocio', 'seguimientos.compromisos', 'asesorias',
            'historial',
        ])->findOrFail($id);

        return view('emprendimientos.show', compact('emprendimiento'));
    }

    public function edit($id)
    {
        $emprendimiento = Emprendimiento::with('municipio.region')->findOrFail($id);
        $categorias = CategoriaEmprendimiento::orderBy('nombre_categoria')->get();
        return view('emprendimientos.edit', compact('emprendimiento', 'categorias'));
    }

    public function update(Request $request, $id)
    {
        $emprendimiento = Emprendimiento::findOrFail($id);

        $request->validate([
            'nombre'         => 'required|string|max:255',
            'categoria_id'   => 'required|exists:categorias_emprendimiento,id_categoria',
            'municipio_id'   => 'required|exists:municipios,id_municipio',
            'estado_proceso' => 'nullable|string|max:100',
            'direccion'      => 'nullable|string|max:255',
            'sector_rubro'   => 'nullable|string|max:100',
        ]);

        $emprendimiento->update($request->only(['nombre', 'categoria_id', 'municipio_id', 'estado_proceso', 'direccion', 'sector_rubro']));
        return redirect('/emprendimientos/' . $id)->with('success', 'Emprendimiento actualizado.');
    }

    public function destroy($id)
    {
        Emprendimiento::findOrFail($id)->delete();
        return redirect('/emprendimientos')->with('success', 'Emprendimiento eliminado.');
    }
}
