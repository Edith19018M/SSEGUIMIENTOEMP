<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Region;
use App\Models\Rol;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UsuarioWebController extends Controller
{
    // index() eliminado — consolidado en UserController@index (ruta: GET /usuarios)

    public function create()
    {
        $rolesExcluidos = [Usuario::ROLE_EMPRENDEDOR, Usuario::ROLE_INCUBADO];
        $roles    = Rol::whereNotIn('nombre_rol', $rolesExcluidos)->get();
        $regiones = Region::orderBy('nombre_region')->get();
        return view('usuarios.create', compact('roles', 'regiones'));
    }

    public function store(Request $request)
    {
        $rolesExcluidos = [Usuario::ROLE_EMPRENDEDOR, Usuario::ROLE_INCUBADO];
        $request->validate([
            'nombre'         => 'required|string|max:100',
            'correo'         => 'required|email|unique:usuarios,correo',
            'contraseña'     => 'required|string|min:6|confirmed',
            'rol_id'         => [
                'required',
                'exists:roles,id_rol',
                function ($attr, $value, $fail) use ($rolesExcluidos) {
                    $rol = Rol::find($value);
                    if ($rol && in_array($rol->nombre_rol, $rolesExcluidos, true)) {
                        $fail('No se puede crear un usuario con rol Emprendedor o Incubado desde aquí.');
                    }
                },
            ],
            'region_id'      => 'nullable|exists:regiones,id_region',
            'region_ids'     => 'nullable|array',
            'region_ids.*'   => 'exists:regiones,id_region',
            'emprendedor_id' => 'nullable|exists:emprendedores,id_emprendedor',
        ]);

        $rol       = Rol::find($request->rol_id);
        $esTecnico = $rol && $rol->nombre_rol === Usuario::ROLE_TECNICO;

        // Para técnicos, tomar la primera región seleccionada como region_id principal
        $regionId = $request->region_id;
        if ($esTecnico && !empty($request->region_ids)) {
            $regionId = $request->region_ids[0];
        }

        $usuario = Usuario::create([
            'nombre'         => $request->nombre,
            'correo'         => $request->correo,
            'contraseña'     => Hash::make($request->contraseña),
            'rol_id'         => $request->rol_id,
            'region_id'      => $regionId,
            'emprendedor_id' => $request->emprendedor_id,
        ]);

        if ($esTecnico && !empty($request->region_ids)) {
            $usuario->regiones()->sync($request->region_ids);
        }

        return redirect('/usuarios')->with('success', 'Usuario creado exitosamente.');
    }

    public function edit($id)
    {
        $usuario  = Usuario::with(['region', 'emprendedor', 'regiones'])->findOrFail($id);
        $roles    = Rol::all();
        $regiones = Region::orderBy('nombre_region')->get();
        return view('usuarios.edit', compact('usuario', 'roles', 'regiones'));
    }

    public function update(Request $request, $id)
    {
        $usuario = Usuario::findOrFail($id);

        $request->validate([
            'nombre'         => 'required|string|max:100',
            'correo'         => 'required|email|unique:usuarios,correo,' . $id . ',id_usuario',
            'rol_id'         => 'required|exists:roles,id_rol',
            'region_id'      => 'nullable|exists:regiones,id_region',
            'region_ids'     => 'nullable|array',
            'region_ids.*'   => 'exists:regiones,id_region',
            'emprendedor_id' => 'nullable|exists:emprendedores,id_emprendedor',
        ]);

        $rol       = Rol::find($request->rol_id);
        $esTecnico = $rol && $rol->nombre_rol === Usuario::ROLE_TECNICO;

        $regionId = $request->region_id;
        if ($esTecnico && !empty($request->region_ids)) {
            $regionId = $request->region_ids[0];
        }

        $data = array_merge(
            $request->only(['nombre', 'correo', 'rol_id', 'emprendedor_id']),
            ['region_id' => $regionId]
        );

        if ($request->filled('contraseña')) {
            $request->validate(['contraseña' => 'min:6|confirmed']);
            $data['contraseña'] = Hash::make($request->contraseña);
        }

        $usuario->update($data);

        if ($esTecnico) {
            $usuario->regiones()->sync($request->region_ids ?? []);
        }

        return redirect('/usuarios')->with('success', 'Usuario actualizado.');
    }

    public function destroy($id)
    {
        if ($id == auth()->id()) {
            return back()->with('error', 'No puede eliminar su propio usuario.');
        }
        Usuario::findOrFail($id)->delete();
        return redirect('/usuarios')->with('success', 'Usuario eliminado.');
    }

    /**
     * Activar / desactivar cuenta de usuario.
     *
     * Restricciones:
     *   - Coordinador solo puede gestionar Técnico, Emprendedor e Incubado.
     *   - Solo Admin puede activar/desactivar a otro Admin o Coordinador.
     *   - Nadie puede desactivarse a sí mismo.
     */
    public function toggleStatus($id)
    {
        $actor   = auth()->user();
        $objetivo = Usuario::with('rol')->findOrFail($id);

        if ($actor->id_usuario === $objetivo->id_usuario) {
            return back()->with('error', 'No puede desactivar su propia cuenta.');
        }

        // Roles que solo el Admin puede gestionar
        $soloAdmin = [Usuario::ROLE_ADMIN, Usuario::ROLE_COORDINADOR];

        if ($actor->esCoordinador() && in_array($objetivo->rol?->nombre_rol, $soloAdmin, true)) {
            return back()->with('error', 'No tiene permisos para gestionar cuentas de Administrador o Coordinador.');
        }

        $objetivo->update(['activo' => !$objetivo->activo]);

        $estado = $objetivo->activo ? 'activada' : 'desactivada';
        return back()->with('success', "Cuenta {$estado} correctamente.");
    }
}
