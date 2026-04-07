<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class NoIncubadoMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $rol = auth()->user()?->rol?->nombre_rol;

        if ($rol === 'Incubado') {
            return redirect('/mi-incubacion')
                ->with('error', 'Los usuarios en incubación no tienen acceso a emprendimientos registrados.');
        }

        return $next($request);
    }
}
