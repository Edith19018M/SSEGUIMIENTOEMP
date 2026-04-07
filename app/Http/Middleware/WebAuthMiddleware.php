<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Verifica que el usuario esté autenticado.
 * La restricción por rol es responsabilidad de RoleMiddleware.
 * La verificación de cuenta activa es responsabilidad de CheckUserStatus.
 */
class WebAuthMiddleware
{
    public function handle(Request $request, Closure $next): mixed
    {
        if (!auth()->check()) {
            return redirect('/login')->with('error', 'Debe iniciar sesión para continuar.');
        }

        return $next($request);
    }
}
