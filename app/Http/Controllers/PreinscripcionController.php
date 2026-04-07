<?php

namespace App\Http\Controllers;

use App\Mail\CredencialesUsuario;
use App\Models\CategoriaEmprendimiento;
use App\Models\Emprendedor;
use App\Models\Emprendimiento;
use App\Models\Municipio;
use App\Models\Preinscripcion;
use App\Models\Region;
use App\Models\Rol;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class PreinscripcionController extends Controller
{
    /**
     * Formulario público de preinscripción
     */
    public function create()
    {
        $categorias = CategoriaEmprendimiento::all();
        $regiones   = Region::all();
        $municipios = Municipio::all();

        return view('preinscripcion.standalone', compact('categorias', 'regiones', 'municipios'));
    }

    /**
     * Guardar preinscripción
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre'                    => 'required|string|max:255',
            'apellido'                  => 'nullable|string|max:255',
            'correo'                    => 'required|email|unique:preinscripciones,correo',
            'telefono'                  => 'nullable|string|max:20',
            'ci'                        => 'nullable|string|unique:preinscripciones,ci',
            'carrera'                   => 'nullable|string|max:255',
            'año_estudio'               => 'nullable|string|max:100',
            'nombre_emprendimiento'     => 'nullable|string|max:255',
            'descripcion_emprendimiento'=> 'nullable|string|max:1000',
            'sector_rubro'              => 'nullable|string|max:255',
            'categoria_id'              => 'nullable|exists:categorias_emprendimiento,id_categoria',
            'region_id'                 => 'nullable|exists:regiones,id_region',
            'municipio_id'              => 'nullable|exists:municipios,id_municipio',
            'direccion'                 => 'nullable|string|max:500',
            'rol_solicitado'            => 'nullable|in:Administrador,Coordinador,Técnico,Emprendedor,Incubado',
            'edad'                      => 'nullable|string|max:10',
            'sexo'                      => 'nullable|string|max:10',
            'instituto'                 => 'nullable|string|max:255',
            'participaste_feria'        => 'nullable|boolean',
            'modalidad'                 => 'nullable|in:individual,grupal',
            'integrantes_grupo'         => 'nullable|string|max:1000',
            'motivacion'                => 'nullable|string|max:2000',
        ]);

        $preinscripcion = Preinscripcion::create($validated);

        return view('preinscripcion.confirmacion-standalone', compact('preinscripcion'));
    }

    /**
     * Listar preinscripciones (solo coordinador+)
     */
    public function index(Request $request)
    {
        $query = Preinscripcion::query();

        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        if ($request->filled('busqueda')) {
            $busqueda = '%' . $request->busqueda . '%';
            $query->where(function ($q) use ($busqueda) {
                $q->where('nombre', 'like', $busqueda)
                  ->orWhere('apellido', 'like', $busqueda)
                  ->orWhere('correo', 'like', $busqueda)
                  ->orWhere('ci', 'like', $busqueda);
            });
        }

        $preinscripciones = $query->orderByDesc('created_at')->paginate(15);

        return view('preinscripcion.index', compact('preinscripciones'));
    }

    /**
     * Ver detalle de preinscripción
     */
    public function show(Preinscripcion $preinscripcion)
    {
        return view('preinscripcion.show', compact('preinscripcion'));
    }

    /**
     * Validar preinscripción (cambiar estado a "validado")
     */
    public function validar(Request $request, Preinscripcion $preinscripcion)
    {
        $request->validate([
            'comentarios_validacion' => 'nullable|string|max:1000',
        ]);

        $preinscripcion->update([
            'estado'                 => 'validado',
            'validado_por'           => auth()->id(),
            'fecha_validacion'       => now(),
            'comentarios_validacion' => $request->comentarios_validacion,
        ]);

        return redirect("/preinscripciones/{$preinscripcion->id_preinscripcion}")
            ->with('success', 'Preinscripción validada correctamente');
    }

    /**
     * Rechazar preinscripción
     */
    public function rechazar(Request $request, Preinscripcion $preinscripcion)
    {
        $request->validate([
            'comentarios_validacion' => 'required|string|max:1000',
        ]);

        $preinscripcion->update([
            'estado'                 => 'rechazado',
            'validado_por'           => auth()->id(),
            'fecha_validacion'       => now(),
            'comentarios_validacion' => $request->comentarios_validacion,
        ]);

        return back()->with('success', 'Preinscripción rechazada');
    }

    /**
     * Convertir preinscripción a usuario activo.
     *
     * Correcciones aplicadas:
     * - Valida unique correo contra tabla usuarios antes de crear
     * - Emprendedor: asigna codigo placeholder, separa nombre/apellidos
     * - Incubado: crea emprendimiento ficticio y vincula id
     * - Envía credenciales por email (en cola si QUEUE_CONNECTION != sync)
     */
    public function convertir(Request $request, Preinscripcion $preinscripcion)
    {
        if ($preinscripcion->estado !== 'validado') {
            return back()->withErrors(['error' => 'Solo se pueden convertir preinscripciones validadas']);
        }

        // Verificar que el correo no exista ya en usuarios
        if (Usuario::where('correo', $preinscripcion->correo)->exists()) {
            return back()->withErrors([
                'error' => "El correo {$preinscripcion->correo} ya está registrado en el sistema.",
            ]);
        }

        $contrasenaPlana = Str::random(12);

        DB::transaction(function () use ($preinscripcion, $contrasenaPlana) {
            $usuario = Usuario::create([
                'nombre'      => $preinscripcion->nombre,
                'apellido'    => $preinscripcion->apellido,
                'correo'      => $preinscripcion->correo,
                'telefono'    => $preinscripcion->telefono,
                'contraseña'  => Hash::make($contrasenaPlana),
                'rol_id'      => $this->obtenerRolId($preinscripcion->rol_solicitado),
                'region_id'   => $preinscripcion->region_id,
                'municipio_id'=> $preinscripcion->municipio_id,
            ]);

            // Rol Emprendedor: crear registro en emprendedores
            if ($preinscripcion->rol_solicitado === 'Emprendedor') {
                $emprendedor = Emprendedor::create([
                    'nombre'      => $preinscripcion->nombre,
                    'apellidos'   => $preinscripcion->apellido ?? '',
                    'ci'          => $preinscripcion->ci,
                    'celular'     => $preinscripcion->telefono,
                    'carrera'     => $preinscripcion->carrera,
                    'año_estudio' => $preinscripcion->año_estudio,
                    'sexo'        => 'Sin especificar',
                    'edad'        => null,
                    // Código provisional; admin debe asignar emprendimiento definitivo
                    'codigo'          => 'CONV-' . $preinscripcion->id_preinscripcion,
                    'secuencial_dept' => 0,
                    'estado'          => 'activo',
                    // id_emprendimiento queda null (nullable); admin asignará luego
                ]);

                $usuario->update(['emprendedor_id' => $emprendedor->id_emprendedor]);
            }

            // Rol Incubado: marcar flags y crear emprendimiento ficticio
            if ($preinscripcion->rol_solicitado === 'Incubado') {
                $usuario->update([
                    'idea_negocio'  => trim(($preinscripcion->nombre_emprendimiento ?? '') . "\n\n" . ($preinscripcion->descripcion_emprendimiento ?? '')),
                    'en_incubacion' => true,
                    'instituto'     => $preinscripcion->instituto,
                ]);

                $nombreIdea = $preinscripcion->nombre_emprendimiento
                    ?? 'Idea de ' . $preinscripcion->nombre_completo;

                $empFicticio = Emprendimiento::create([
                    'nombre'         => $nombreIdea,
                    'estado_proceso' => 'en_incubacion',
                    'es_idea'        => true,
                ]);

                $usuario->update(['emprendimiento_id' => $empFicticio->id_emprendimiento]);
            }

            // Marcar preinscripción como convertida
            $preinscripcion->update(['estado' => 'convertido']);
        });

        // Enviar credenciales por email (en cola automáticamente gracias a ShouldQueue)
        try {
            Mail::to($preinscripcion->correo)->send(new CredencialesUsuario(
                nombreCompleto: trim($preinscripcion->nombre . ' ' . $preinscripcion->apellido),
                correo: $preinscripcion->correo,
                contrasenaPlana: $contrasenaPlana,
                rol: $preinscripcion->rol_solicitado ?? 'Emprendedor',
            ));
        } catch (\Exception $e) {
            // No abortar la conversión si el email falla; loguear para revisión
            logger()->error('Error enviando credenciales a ' . $preinscripcion->correo . ': ' . $e->getMessage());
        }

        return redirect("/preinscripciones/{$preinscripcion->id_preinscripcion}")
            ->with('success', 'Usuario creado correctamente. Credenciales enviadas por email.');
    }

    /**
     * Obtener ID de rol por nombre
     */
    private function obtenerRolId(?string $nombreRol): int
    {
        $fallback = Rol::where('nombre_rol', 'Emprendedor')->value('id_rol') ?? 4;

        if (!$nombreRol) {
            return $fallback;
        }

        return Rol::where('nombre_rol', $nombreRol)->value('id_rol') ?? $fallback;
    }

    /**
     * Eliminar preinscripción
     */
    public function destroy(Preinscripcion $preinscripcion)
    {
        $preinscripcion->delete();
        return back()->with('success', 'Preinscripción eliminada correctamente');
    }

    /**
     * Exportar preinscripciones a CSV usando fputcsv() para escape seguro.
     */
    public function exportar(Request $request)
    {
        $estado = $request->estado ?? 'pendiente';
        $preinscripciones = Preinscripcion::with('region', 'municipio')
            ->where('estado', $estado)
            ->get();

        $filename = "preinscripciones_{$estado}_" . now()->format('Y-m-d_H-i-s') . '.csv';

        return response()->streamDownload(function () use ($preinscripciones) {
            $handle = fopen('php://output', 'w');

            // BOM UTF-8 para compatibilidad con Excel
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Nombre', 'Apellido', 'Correo', 'Teléfono', 'CI', 'Carrera',
                'Emprendimiento', 'Sector', 'Región', 'Municipio',
                'Rol Solicitado', 'Estado', 'Fecha',
            ]);

            foreach ($preinscripciones as $p) {
                fputcsv($handle, [
                    $p->nombre,
                    $p->apellido,
                    $p->correo,
                    $p->telefono,
                    $p->ci,
                    $p->carrera,
                    $p->nombre_emprendimiento,
                    $p->sector_rubro,
                    $p->region->nombre_region ?? '',
                    $p->municipio->nombre_municipio ?? '',
                    $p->rol_solicitado,
                    $p->estado,
                    $p->created_at->format('Y-m-d H:i:s'),
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type'        => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
        ]);
    }

    /**
     * Eliminar preinscripciones por estado (limpiar base)
     */
    public function limpiar(Request $request)
    {
        $request->validate([
            'estado' => 'required|in:pendiente,validado,rechazado,convertido',
        ]);

        $cantidad = Preinscripcion::where('estado', $request->estado)->delete();

        return back()->with('success', "Se eliminaron {$cantidad} preinscripciones");
    }
}
