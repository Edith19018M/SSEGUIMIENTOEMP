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
        $usuario = auth()->user()->load([
            'emprendimientoIncubacion.region.proyecto',
            'emprendimientoIncubacion.asesorias.compromisos',
        ]);

        // Compañeros del mismo incubamiento
        $companeros = collect();
        if ($usuario->emprendimiento_id) {
            $companeros = Usuario::where('emprendimiento_id', $usuario->emprendimiento_id)
                ->where('id_usuario', '!=', $usuario->id_usuario)
                ->get();
        }

        // Otras incubaciones del mismo proyecto
        $otrasIncubaciones = collect();
        $inc = $usuario->emprendimientoIncubacion;
        if ($inc) {
            $proyectoId = $inc->region?->proyecto?->id_proyecto;
            if ($proyectoId) {
                $otrasIncubaciones = Emprendimiento::with('region')
                    ->where('es_idea', true)
                    ->whereHas('region', fn($q) => $q->where('id_proyecto', $proyectoId))
                    ->where('id_emprendimiento', '!=', $inc->id_emprendimiento)
                    ->orderBy('nombre')
                    ->get();
            }
        }

        return view('incubados.perfil', compact('usuario', 'companeros', 'otrasIncubaciones'));
    }

    // ── Edición de perfil del Incubado ──────────────────────────────────

    public function editarPerfil()
    {
        $usuario = auth()->user();
        return view('incubados.editar-perfil', compact('usuario'));
    }

    public function actualizarPerfil(Request $request)
    {
        $usuario = auth()->user();

        $validated = $request->validate([
            'nombre'       => 'required|string|max:100',
            'apellido'     => 'nullable|string|max:100',
            'telefono'     => 'nullable|string|max:20',
            'instituto'    => 'nullable|string|max:255',
            'idea_negocio' => 'nullable|string|max:2000',
        ]);

        $usuario->update($validated);

        return redirect()->route('incubado.perfil')->with('success', 'Perfil actualizado correctamente.');
    }

    // ── Formulario de confirmación de promoción colectiva ───────────────

    public function showPromoverColectivo(Request $request, $id)
    {
        $usuarioAncla = Usuario::findOrFail($id);

        if (!$usuarioAncla->esIncubado()) {
            return back()->withErrors(['error' => 'El usuario no tiene rol Incubado.']);
        }

        // Todos los incubados del mismo emprendimiento
        $integrantes = Usuario::where('emprendimiento_id', $usuarioAncla->emprendimiento_id)
            ->whereHas('rol', fn($q) => $q->where('nombre_rol', Usuario::ROLE_INCUBADO))
            ->get();

        $emprendimientoIdea = $usuarioAncla->emprendimientoIncubacion;

        // Emprendimientos reales disponibles para asignar como destino
        $emprendimientosDestino = Emprendimiento::scopeReal(Emprendimiento::query())
            ->orderBy('nombre')
            ->get();

        return view('incubados.promover-colectivo', compact(
            'usuarioAncla', 'integrantes', 'emprendimientoIdea', 'emprendimientosDestino'
        ));
    }

    // ── Promover TODOS los incubados del emprendimiento → Emprendedores ──

    public function promoverColectivo(Request $request, $id)
    {
        $request->validate([
            'id_emprendimiento' => 'required|exists:emprendimientos,id_emprendimiento',
        ]);

        $usuarioAncla = Usuario::findOrFail($id);

        if (!$usuarioAncla->esIncubado()) {
            return back()->withErrors(['error' => 'El usuario no tiene rol Incubado.']);
        }

        if (!$usuarioAncla->emprendimiento_id) {
            return back()->withErrors(['error' => 'El usuario no tiene un incubamiento asignado.']);
        }

        $rolEmprendedor = Rol::where('nombre_rol', Usuario::ROLE_EMPRENDEDOR)->firstOrFail();

        // Colectar todos los incubados del mismo grupo ANTES de la transacción
        $integrantes = Usuario::where('emprendimiento_id', $usuarioAncla->emprendimiento_id)
            ->whereHas('rol', fn($q) => $q->where('nombre_rol', Usuario::ROLE_INCUBADO))
            ->get();

        if ($integrantes->isEmpty()) {
            return back()->withErrors(['error' => 'No se encontraron integrantes para promover.']);
        }

        DB::transaction(function () use ($integrantes, $request, $rolEmprendedor) {
            // 1. Convertir el emprendimiento idea → real
            Emprendimiento::where('id_emprendimiento', $request->id_emprendimiento)
                ->update(['es_idea' => false, 'estado_proceso' => 'activo']);

            foreach ($integrantes as $incubado) {
                [$codigo, $secuencial] = $this->codigoService->generarCodigo(
                    (int) $request->id_emprendimiento
                );

                // 2. Crear registro de emprendedor para cada integrante
                $emprendedor = Emprendedor::create([
                    'id_emprendimiento' => $request->id_emprendimiento,
                    'nombre'            => $incubado->nombre,
                    'apellidos'         => $incubado->apellido ?? '',
                    'correo'            => $incubado->correo,
                    'celular'           => $incubado->telefono,
                    'codigo'            => $codigo,
                    'secuencial_dept'   => $secuencial,
                    'estado'            => 'activo',
                ]);

                // 3. Cambiar rol y vínculos del usuario
                $incubado->update([
                    'rol_id'            => $rolEmprendedor->id_rol,
                    'emprendedor_id'    => $emprendedor->id_emprendedor,
                    'en_incubacion'     => false,
                    'emprendimiento_id' => null,
                ]);
            }
        });

        $total = $integrantes->count();
        return redirect('/emprendimientos/' . $request->id_emprendimiento)
            ->with('success', "{$total} integrante(s) promovidos a Emprendedor correctamente.");
    }
}
