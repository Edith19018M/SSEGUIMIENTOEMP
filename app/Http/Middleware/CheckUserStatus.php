<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Verifica en cada request que la cuenta del usuario siga activa.
 * Si activo=false o deleted_at != null, cierra la sesión inmediatamente.
 *
 * Debe aplicarse después de web.auth en la cadena de middleware.
 */
class CheckUserStatus
{
    public function handle(Request $request, Closure $next): mixed
    {
        $usuario = auth()->user();

        if ($usuario && !$usuario->estaActivo()) {
            auth()->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect('/login')
                ->withErrors(['cuenta' => 'Tu cuenta ha sido desactivada. Contacta al administrador.']);
        }

        return $next($request);
    }
}
