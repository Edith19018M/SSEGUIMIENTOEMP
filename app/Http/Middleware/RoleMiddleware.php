<?php

namespace App\Http\Middleware;

use App\Models\Usuario;
use Closure;
use Illuminate\Http\Request;

/**
 * Verifica que el usuario autenticado tenga uno de los roles permitidos.
 *
 * Uso en rutas:
 *   ->middleware('role:' . Usuario::ROLE_ADMIN)
 *   ->middleware('role:' . Usuario::ROLE_ADMIN . ',' . Usuario::ROLE_COORDINADOR)
 *
 * Los valores comparados son siempre las constantes del modelo Usuario,
 * de modo que un cambio de nombre de rol solo requiere tocar Usuario::ROLE_*.
 */
class RoleMiddleware
{
    /**
     * Roles válidos del sistema, mapeados desde las constantes del modelo.
     * Usados para validar que el parámetro recibido sea un rol conocido.
     */
    private const ROLES_VALIDOS = [
        Usuario::ROLE_ADMIN,
        Usuario::ROLE_COORDINADOR,
        Usuario::ROLE_TECNICO,
        Usuario::ROLE_EMPRENDEDOR,
        Usuario::ROLE_INCUBADO,
    ];

    public function handle(Request $request, Closure $next, string ...$roles): mixed
    {
        $rolUsuario = auth()->user()?->rol?->nombre_rol;

        if (in_array($rolUsuario, $roles, strict: true)) {
            return $next($request);
        }

        // Redirigir al área propia según rol, no siempre a /dashboard
        return match ($rolUsuario) {
            Usuario::ROLE_EMPRENDEDOR => redirect('/mi-perfil')->with('error', 'No tiene permisos para realizar esta acción.'),
            Usuario::ROLE_INCUBADO    => redirect('/mi-incubacion')->with('error', 'No tiene permisos para realizar esta acción.'),
            default                   => redirect('/dashboard')->with('error', 'No tiene permisos para realizar esta acción.'),
        };
    }
}
