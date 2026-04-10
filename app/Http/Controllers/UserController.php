<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use App\Models\Rol;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class UserController extends Controller
{
    /**
     * Lista de usuarios (solo Super Admin y Coordinador Técnico)
     */
    public function index(Request $request)
    {
        $query = Usuario::with('rol', 'region');

        if ($request->filled('busqueda')) {
            $query->where(function ($q) use ($request) {
                $q->where('nombre', 'like', '%' . $request->busqueda . '%')
                  ->orWhere('correo', 'like', '%' . $request->busqueda . '%');
            });
        }

        if ($request->filled('rol_id')) {
            $query->where('rol_id', $request->rol_id);
        }

        $usuarios = $query->latest()->paginate(15)->withQueryString();
        $roles    = Rol::all();
        return view('usuarios.index', compact('usuarios', 'roles'));
    }

    /**
     * Ver perfil del usuario actual
     */
    public function showProfile()
    {
        $usuario = auth()->user();

        if (!$usuario) {
            return redirect('/login')->with('error', 'Debe iniciar sesión para continuar.');
        }

        $usuario->load(['rol', 'region']);

        return view('usuarios.show', compact('usuario'));
    }

    /**
     * Ver perfil de un usuario
     */
    public function show(Usuario $usuario)
    {
        $usuario->load(['rol', 'region']);
        return view('usuarios.show', compact('usuario'));
    }

    /**
     * Editar perfil del usuario actual
     */
    public function editProfile()
    {
        $usuario = auth()->user();
        if (!$usuario) {
            return redirect('/login')->with('error', 'Debe iniciar sesión para continuar.');
        }
        return view('usuarios.edit-profile', compact('usuario'));
    }

    /**
     * Guardar cambios del perfil
     */
    public function updateProfile(Request $request)
    {
        $usuario = auth()->user();

        if (!$usuario) {
            return redirect('/login')->with('error', 'Debe iniciar sesión para continuar.');
        }

        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'nullable|string|max:255',
            'telefono' => 'nullable|string|max:20',
            'biografia' => 'nullable|string|max:500',
            'foto_perfil' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        // Manejar foto de perfil
        if ($request->hasFile('foto_perfil')) {
            // Eliminar foto anterior si existe
            if ($usuario->foto_perfil && Storage::disk('public')->exists($usuario->foto_perfil)) {
                Storage::disk('public')->delete($usuario->foto_perfil);
            }

            $path = $request->file('foto_perfil')->store('perfiles', 'public');
            $validated['foto_perfil'] = $path;
        } elseif ($request->has('eliminar_foto') && $request->eliminar_foto == '1') {
            // Eliminar foto de perfil actual
            if ($usuario->foto_perfil && Storage::disk('public')->exists($usuario->foto_perfil)) {
                Storage::disk('public')->delete($usuario->foto_perfil);
            }
            $validated['foto_perfil'] = null;
        }

        $usuario->update($validated);

        return redirect('/profile')->with('success', 'Perfil actualizado correctamente');
    }

    /**
     * Formulario de cambio de contraseña
     */
    public function showChangePassword()
    {
        $usuario = auth()->user();

        if (!$usuario) {
            return redirect('/login')->with('error', 'Debe iniciar sesión para continuar.');
        }

        return view('usuarios.change-password');
    }

    /**
     * Procesar cambio de contraseña
     */
    public function updatePassword(Request $request)
    {
        $request->validate([
            'contrasena_actual' => 'required',
            'contrasena_nueva' => 'required|string|min:8|confirmed',
        ]);

        $usuario = auth()->user();

        if (!$usuario) {
            return redirect('/login')->with('error', 'Debe iniciar sesión para continuar.');
        }

        if (!Hash::check($request->contrasena_actual, $usuario->contraseña)) {
            return back()->withErrors(['contrasena_actual' => 'La contraseña actual es incorrecta']);
        }

        $usuario->update([
            'contraseña'              => Hash::make($request->contrasena_nueva),
            'debe_cambiar_contrasena' => false,
        ]);

        return redirect('/profile')->with('success', 'Contraseña actualizada correctamente');
    }

    /**
     * Mostrar formulario de recuperación de contraseña
     */
    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    /**
     * Enviar enlace de recuperación
     */
    public function sendResetLink(Request $request)
    {
        $request->validate(['correo' => 'required|email']);

        $usuario = Usuario::where('correo', $request->correo)->first();

        // Respuesta genérica para evitar enumeración de cuentas.
        if (!$usuario) {
            return view('auth.reset-link-sent', ['email' => $request->correo]);
        }

        $token = Str::random(60);
        $usuario->update([
            'token_recuperacion' => Hash::make($token),
            'token_expires_at' => now()->addHours(24)
        ]);

        $link = url("/reset-password/{$token}?correo=" . urlencode($usuario->correo));
        Mail::raw(
            "Hola {$usuario->nombre},\n\n" .
            "Recibimos una solicitud para restablecer tu contraseña.\n\n" .
            "Haz clic en el siguiente enlace (válido por 24 horas):\n{$link}\n\n" .
            "Si no solicitaste este cambio, ignora este mensaje.",
            fn ($m) => $m->to($usuario->correo)->subject('Recuperación de contraseña')
        );

        return view('auth.reset-link-sent', ['email' => $usuario->correo]);
    }

    /**
     * Mostrar formulario de reset de contraseña
     */
    public function showResetPassword($token, \Illuminate\Http\Request $request)
    {
        $correo = $request->query('correo', '');
        return view('auth.reset-password', compact('token', 'correo'));
    }

    /**
     * Procesar reset de contraseña
     */
    public function resetPassword(Request $request)
    {
        $request->validate([
            'correo' => 'required|email',
            'token' => 'required',
            'contrasena' => 'required|string|min:8|confirmed'
        ]);

        $usuario = Usuario::where('correo', $request->correo)->first();

        if (!$usuario || !Hash::check($request->token, $usuario->token_recuperacion)) {
            return back()->withErrors(['token' => 'Token inválido o expirado']);
        }

        if ($usuario->token_expires_at && $usuario->token_expires_at->isPast()) {
            return back()->withErrors(['token' => 'El token ha expirado. Intenta nuevamente']);
        }

        $usuario->update([
            'contraseña' => Hash::make($request->contrasena),
            'token_recuperacion' => null,
            'token_expires_at' => null
        ]);

        return redirect('/login')->with('success', 'Contraseña actualizada. Inicia sesión nuevamente');
    }

    /**
     * Editar usuario (solo admin/coordinador)
     */
    public function edit(Usuario $usuario)
    {
        $usuario->load('region', 'emprendedor');
        $roles    = Rol::all();
        $regiones = \App\Models\Region::orderBy('nombre_region')->get();
        return view('usuarios.edit', compact('usuario', 'roles', 'regiones'));
    }

    /**
     * Actualizar usuario (solo admin/coordinador)
     */
    public function update(Request $request, Usuario $usuario)
    {
        $validated = $request->validate([
            'nombre' => 'required|string|max:255',
            'apellido' => 'nullable|string|max:255',
            'correo' => 'required|email|unique:usuarios,correo,' . $usuario->id_usuario . ',id_usuario',
            'telefono' => 'nullable|string|max:20',
            'rol_id' => 'required|exists:roles,id_rol'
        ]);

        $usuario->update($validated);

        return redirect("/usuarios/{$usuario->id_usuario}")->with('success', 'Usuario actualizado correctamente');
    }

    // ── Gestión de contraseña por Técnico ────────────────────────────────

    /**
     * Verifica que el Técnico autenticado tenga permiso de gestionar
     * las credenciales del usuario objetivo (debe ser Emprendedor o Incubado
     * cuyo emprendimiento esté en una región asignada al técnico).
     * Admin y Coordinador pasan siempre.
     */
    private function tecnicoPuedeGestionarUsuario(Usuario $objetivo): bool
    {
        $actor = auth()->user();

        if ($actor->esAdmin() || $actor->esCoordinador()) {
            return true;
        }

        if (!$actor->esTecnico()) {
            return false;
        }

        // Solo puede gestionar Emprendedores e Incubados
        if (!$objetivo->esEmprendedor() && !$objetivo->esIncubado()) {
            return false;
        }

        $regionIdsAsignadas = $actor->regiones()->pluck('regiones.id_region');

        // Determinar región del usuario objetivo
        if ($objetivo->esEmprendedor()) {
            $regionId = $objetivo->emprendedor?->emprendimiento?->region_id;
        } else {
            $regionId = $objetivo->emprendimientoIncubacion?->region_id;
        }

        return $regionId && $regionIdsAsignadas->contains($regionId);
    }

    public function showResetForTecnico(Usuario $usuario)
    {
        if (!$this->tecnicoPuedeGestionarUsuario($usuario)) {
            return redirect('/usuarios')->with('error', 'No tienes permiso para gestionar este usuario.');
        }

        return view('usuarios.reset-password-tecnico', compact('usuario'));
    }

    public function resetForTecnico(Request $request, Usuario $usuario)
    {
        if (!$this->tecnicoPuedeGestionarUsuario($usuario)) {
            return redirect('/usuarios')->with('error', 'No tienes permiso para gestionar este usuario.');
        }

        $request->validate([
            'contrasena_nueva'              => 'required|string|min:8|confirmed',
            'debe_cambiar_contrasena'       => 'nullable|boolean',
        ]);

        $usuario->update([
            'contraseña'              => \Illuminate\Support\Facades\Hash::make($request->contrasena_nueva),
            'debe_cambiar_contrasena' => $request->boolean('debe_cambiar_contrasena', true),
        ]);

        return redirect("/usuarios/{$usuario->id_usuario}")
            ->with('success', "Contraseña de {$usuario->nombre} actualizada correctamente.");
    }

    /**
     * Lista de coordinadores (solo Admin)
     */
    public function indexCoordinadores(Request $request)
    {
        $query = Usuario::with('rol', 'region')
            ->whereHas('rol', fn($q) => $q->where('nombre_rol', Usuario::ROLE_COORDINADOR));

        if ($request->filled('busqueda')) {
            $query->where(function ($q) use ($request) {
                $q->where('nombre', 'like', '%' . $request->busqueda . '%')
                  ->orWhere('correo', 'like', '%' . $request->busqueda . '%');
            });
        }

        $coordinadores = $query->latest()->paginate(15)->withQueryString();
        return view('coordinadores.index', compact('coordinadores'));
    }

    /**
     * Lista de técnicos (Coordinador+)
     */
    public function indexTecnicos(Request $request)
    {
        $query = Usuario::with('rol', 'region', 'regiones')
            ->whereHas('rol', fn($q) => $q->where('nombre_rol', Usuario::ROLE_TECNICO));

        if ($request->filled('busqueda')) {
            $query->where(function ($q) use ($request) {
                $q->where('nombre', 'like', '%' . $request->busqueda . '%')
                  ->orWhere('correo', 'like', '%' . $request->busqueda . '%');
            });
        }

        $tecnicos = $query->latest()->paginate(15)->withQueryString();
        return view('tecnicos.index', compact('tecnicos'));
    }

    /**
     * Lista de incubados (Coordinador+)
     */
    public function indexIncubados(Request $request)
    {
        $query = Usuario::with('rol', 'region', 'emprendimientoIncubacion.region')
            ->whereHas('rol', fn($q) => $q->where('nombre_rol', Usuario::ROLE_INCUBADO));

        if ($request->filled('busqueda')) {
            $query->where(function ($q) use ($request) {
                $q->where('nombre', 'like', '%' . $request->busqueda . '%')
                  ->orWhere('correo', 'like', '%' . $request->busqueda . '%');
            });
        }

        $incubados = $query->latest()->paginate(15)->withQueryString();
        return view('incubados.index', compact('incubados'));
    }

    /**
     * Eliminar usuario
     */
    public function destroy(Usuario $usuario)
    {
        if ($usuario->foto_perfil && Storage::disk('public')->exists($usuario->foto_perfil)) {
            Storage::disk('public')->delete($usuario->foto_perfil);
        }

        $usuario->delete();

        return redirect('/usuarios')->with('success', 'Usuario eliminado correctamente');
    }
}
