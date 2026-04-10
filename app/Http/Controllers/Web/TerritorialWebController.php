<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Rol;
use Illuminate\Http\Request;

class TerritorialWebController extends Controller
{
    // ======= ROLES =======

    public function indexRoles()
    {
        $roles = Rol::withCount('usuarios')->get();
        return view('territoriales.roles', compact('roles'));
    }

    public function storeRol(Request $request)
    {
        $request->validate(['nombre_rol' => 'required|string|max:100|unique:roles,nombre_rol']);
        Rol::create(['nombre_rol' => $request->nombre_rol]);
        return back()->with('success', 'Rol creado.');
    }

    public function destroyRol($id)
    {
        $rol = Rol::withCount('usuarios')->findOrFail($id);
        if ($rol->usuarios_count > 0) {
            return back()->with('error', 'No se puede eliminar el rol porque tiene usuarios asignados.');
        }
        $rol->delete();
        return back()->with('success', 'Rol eliminado.');
    }

}
