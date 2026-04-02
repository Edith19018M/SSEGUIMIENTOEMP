<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class WebAuthMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!auth()->check()) {
            // Si entramos con session manual 'usuario_id' pero sin auth()->check, limpiamos para evitar loops
            if (session('usuario_id')) {
                session()->flush();
            }
            return redirect('/login')->with('error', 'Debe iniciar sesión para continuar.');
        }

        $usuario = auth()->user();
        $rol = $usuario->rol->nombre_rol ?? 'Sin rol';

        if ($rol === 'Emprendedor') {
            $path = $request->path();
            $permitidas = ['mi-perfil', 'profile', 'cambiar-contrasena', 'logout', 'asesorias/formulario'];
            $permitido = collect($permitidas)->contains(fn($p) => str_starts_with($path, $p));
            if (!$permitido) {
                return redirect('/mi-perfil');
            }
        }

        return $next($request);
    }
}
