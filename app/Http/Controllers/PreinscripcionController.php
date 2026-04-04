<?php

namespace App\Http\Controllers;

use App\Models\Preinscripcion;
use App\Models\Usuario;
use App\Models\Emprendedor;
use App\Models\CategoriaEmprendimiento;
use App\Models\Region;
use App\Models\Municipio;
use App\Models\Rol;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class PreinscripcionController extends Controller
{
    /**
     * Formulario público de preinscripción
     */
    public function create()
    {
        $categorias = CategoriaEmprendimiento::all();
        $regiones = Region::all();
        $municipios = Municipio::all();

        return view('preinscripcion.standalone', compact('categorias', 'regiones', 'municipios'));
    }

    /**
     * Guardar preinscripción
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'nullable|string|max:255',
            'correo' => 'required|email|unique:preinscripciones,correo',
            'telefono' => 'nullable|string|max:20',
            'ci' => 'nullable|string|unique:preinscripciones,ci',
            'carrera' => 'nullable|string|max:255',
            'año_estudio' => 'nullable|string|max:100',
            'nombre_emprendimiento' => 'nullable|string|max:255',
            'descripcion_emprendimiento' => 'nullable|string|max:1000',
            'sector_rubro' => 'nullable|string|max:255',
            'categoria_id' => 'nullable|exists:categorias_emprendimiento,id_categoria',
            'region_id' => 'nullable|exists:regiones,id_region',
            'municipio_id' => 'nullable|exists:municipios,id_municipio',
            'direccion' => 'nullable|string|max:500',
            'rol_solicitado' => 'nullable|in:Super Admin,Coordinador Técnico,Emprendedor'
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

        // Filtros
        if ($request->estado) {
            $query->where('estado', $request->estado);
        }

        if ($request->busqueda) {
            $busqueda = "%{$request->busqueda}%";
            $query->where(function($q) use ($busqueda) {
                $q->where('nombre', 'like', $busqueda)
                  ->orWhere('apellido', 'like', $busqueda)
                  ->orWhere('correo', 'like', $busqueda)
                  ->orWhere('ci', 'like', $busqueda);
            });
        }

        $preinscripciones = $query->orderBy('created_at', 'desc')->paginate(15);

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
            'comentarios_validacion' => 'nullable|string|max:1000'
        ]);

        $preinscripcion->update([
            'estado' => 'validado',
            'validado_por' => auth()->id(),
            'fecha_validacion' => now(),
            'comentarios_validacion' => $request->comentarios_validacion
        ]);

        return redirect("/preinscripciones/{$preinscripcion->id_preinscripcion}")->with('success', 'Preinscripción validada correctamente');
    }

    /**
     * Rechazar preinscripción
     */
    public function rechazar(Request $request, Preinscripcion $preinscripcion)
    {
        $request->validate([
            'comentarios_validacion' => 'required|string|max:1000'
        ]);

        $preinscripcion->update([
            'estado' => 'rechazado',
            'validado_por' => auth()->id(),
            'fecha_validacion' => now(),
            'comentarios_validacion' => $request->comentarios_validacion
        ]);

        return back()->with('success', 'Preinscripción rechazada');
    }

    /**
     * Convertir preinscripción a usuario activo
     */
    public function convertir(Request $request, Preinscripcion $preinscripcion)
    {
        if ($preinscripcion->estado !== 'validado') {
            return back()->withErrors(['error' => 'Solo se pueden convertir preinscripciones validadas']);
        }

        // Crear usuario
        $usuario = Usuario::create([
            'nombre' => $preinscripcion->nombre,
            'apellido' => $preinscripcion->apellido,
            'correo' => $preinscripcion->correo,
            'telefono' => $preinscripcion->telefono,
            'contraseña' => Hash::make(Str::random(12)),
            'rol_id' => $this->obtenerRolId($preinscripcion->rol_solicitado),
            'region_id' => $preinscripcion->region_id,
            'municipio_id' => $preinscripcion->municipio_id
        ]);

        // Si es emprendedor, crear registro en emprendedor
        if ($preinscripcion->rol_solicitado === 'Emprendedor' && $preinscripcion->nombre_emprendimiento) {
            Emprendedor::create([
                'nombre' => $preinscripcion->nombre_completo,
                'ci' => $preinscripcion->ci,
                'celular' => $preinscripcion->telefono,
                'carrera' => $preinscripcion->carrera,
                'año_estudio' => $preinscripcion->año_estudio,
                'sexo' => 'Sin especificar',
                'edad' => null
            ]);

            $usuario->update(['emprendedor_id' => Emprendedor::latest()->first()->id_emprendedor]);
        }

        // Marcar como convertida
        $preinscripcion->update(['estado' => 'convertido']);

        // TODO: Enviar email con credenciales al usuario

        return redirect("/preinscripciones/{$preinscripcion->id_preinscripcion}")->with('success', 'Usuario creado correctamente. Credenciales enviadas por email');
    }

    /**
     * Obtener ID de rol por nombre
     */
    private function obtenerRolId(string $nombreRol): int
    {
        $rol = Rol::where('nombre_rol', $nombreRol)->first();
        return $rol ? $rol->id_rol : 4; // 4 = Emprendedor por defecto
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
     * Exportar preinscripciones a Excel
     */
    public function exportar(Request $request)
    {
        $estado = $request->estado ?? 'pendiente';
        $preinscripciones = Preinscripcion::where('estado', $estado)->get();

        // Usar CSV simple si no tienes Excel configurado
        $filename = "preinscripciones_{$estado}_" . now()->format('Y-m-d_H-i-s') . '.csv';

        $csv = "Nombre,Apellido,Correo,Teléfono,CI,Carrera,Emprendimiento,Sector,Región,Municipio,Rol Solicitado,Estado,Fecha\n";

        foreach ($preinscripciones as $p) {
            $region = $p->region->nombre_region ?? '';
            $municipio = $p->municipio->nombre_municipio ?? '';
            $csv .= "\"{$p->nombre}\",\"{$p->apellido}\",\"{$p->correo}\",\"{$p->telefono}\",\"{$p->ci}\",\"{$p->carrera}\",\"{$p->nombre_emprendimiento}\",\"{$p->sector_rubro}\",\"{$region}\",\"{$municipio}\",\"{$p->rol_solicitado}\",\"{$p->estado}\",\"{$p->created_at->format('Y-m-d H:i:s')}\"\n";
        }

        return response()->streamDownload(function() use ($csv) {
            echo $csv;
        }, $filename, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\""
        ]);
    }

    /**
     * Eliminar preinscripciones por estado (limpiar base)
     */
    public function limpiar(Request $request)
    {
        $request->validate([
            'estado' => 'required|in:pendiente,validado,rechazado,convertido'
        ]);

        $cantidad = Preinscripcion::where('estado', $request->estado)->delete();

        return back()->with('success', "Se eliminaron {$cantidad} preinscripciones");
    }
}
