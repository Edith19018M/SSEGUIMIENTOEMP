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

class IncubadoWebController extends Controller
{
    public function __construct(private readonly CodigoService $codigoService) {}

    private function crearEmprendimientoIdea(Usuario $usuario, string $nombreIdea): Emprendimiento
    {
        $emp = Emprendimiento::create([
            'nombre'         => $nombreIdea,
            'estado_proceso' => 'en_incubacion',
            'es_idea'        => true,
        ]);
        $usuario->update(['emprendimiento_id' => $emp->id_emprendimiento]);
        return $emp;
    }

    // ── Registro público ────────────────────────────────────────────────

    public function registroPublico()
    {
        return view('incubados.registro-publico');
    }

    public function registroPublicoStore(Request $request)
    {
        $request->validate([
            'nombre'             => 'required|string|max:100',
            'apellidos'          => 'required|string|max:100',
            'edad'               => 'required|integer|min:1|max:120',
            'sexo'               => 'required|in:Mujer,Varón,Otro',
            'celular'            => 'required|string|max:20',
            'instituto'          => 'required|string|max:255',
            'carrera'            => 'required|string|max:100',
            'participaste_feria' => 'nullable|boolean',
            'nombre_idea'        => 'required|string|max:255',
            'modalidad'          => 'required|in:individual,grupal',
            'integrantes_grupo'  => 'nullable|string|max:1000',
            'descripcion_idea'   => 'required|string|max:2000',
            'motivacion'         => 'required|string|max:2000',
            'correo'             => 'required|email|max:100|unique:usuarios,correo',
            'contrasena'         => 'required|string|min:6|confirmed',
        ]);

        $rolIncubado = Rol::where('nombre_rol', Usuario::ROLE_INCUBADO)->firstOrFail();

        DB::transaction(function () use ($request, $rolIncubado) {
            $usuario = Usuario::create([
                'nombre'        => $request->nombre,
                'apellido'      => $request->apellidos,
                'correo'        => $request->correo,
                'contraseña'    => Hash::make($request->contrasena),
                'rol_id'        => $rolIncubado->id_rol,
                'instituto'     => $request->instituto,
                'idea_negocio'  => $request->nombre_idea . "\n\n" . $request->descripcion_idea,
                'en_incubacion' => true,
            ]);

            $this->crearEmprendimientoIdea($usuario, $request->nombre_idea);
        });

        return redirect('/login')->with('success',
            'Registro exitoso. Ya puedes ingresar con tu correo: ' . $request->correo
        );
    }

    // ── Perfil del Incubado (vista propia) ──────────────────────────────

    public function perfil()
    {
        $usuario = auth()->user()->load(['emprendimientoIncubacion.asesorias.compromisos']);
        return view('incubados.perfil', compact('usuario'));
    }

    // ── Promover Incubado → Emprendedor (Coordinador / SuperAdmin) ──────

    public function promoverAEmprendedor(Request $request, $id)
    {
        $request->validate([
            'id_emprendimiento' => 'required|exists:emprendimientos,id_emprendimiento',
        ]);

        $usuario = Usuario::findOrFail($id);

        if (!$usuario->esIncubado()) {
            return back()->withErrors(['error' => 'El usuario no tiene rol Incubado.']);
        }

        $rolEmprendedor = Rol::where('nombre_rol', Usuario::ROLE_EMPRENDEDOR)->firstOrFail();

        DB::transaction(function () use ($usuario, $request, $rolEmprendedor) {
            [$codigo, $secuencial] = $this->codigoService->generarCodigo((int) $request->id_emprendimiento);

            $emprendedor = Emprendedor::create([
                'id_emprendimiento' => $request->id_emprendimiento,
                'nombre'            => $usuario->nombre,
                'apellidos'         => $usuario->apellido ?? '',
                'correo'            => $usuario->correo,
                'celular'           => $usuario->telefono,
                'codigo'            => $codigo,
                'secuencial_dept'   => $secuencial,
                'estado'            => 'activo',
            ]);

            // Convertir el emprendimiento idea → real al promover
            Emprendimiento::where('id_emprendimiento', $request->id_emprendimiento)
                ->update(['es_idea' => false, 'estado_proceso' => 'activo']);

            $usuario->update([
                'rol_id'            => $rolEmprendedor->id_rol,
                'emprendedor_id'    => $emprendedor->id_emprendedor,
                'en_incubacion'     => false,
                'emprendimiento_id' => null,
            ]);
        });

        return redirect('/usuarios/' . $id)
            ->with('success', 'Usuario promovido a Emprendedor correctamente.');
    }
}
