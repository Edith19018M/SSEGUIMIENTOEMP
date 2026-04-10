<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Postulante;
use App\Models\Rechazado;
use App\Models\Usuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthWebController extends Controller
{
    public function showLogin()
    {
        if (auth()->check()) {
            return $this->redirectByRole(auth()->user());
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'correo'     => 'required|email',
            'contraseña' => 'required|string',
        ]);

        // withTrashed para detectar cuentas eliminadas y dar mensaje específico
        $usuario = Usuario::withTrashed()
            ->where('correo', $request->correo)
            ->with('rol', 'region')
            ->first();

        if (!$usuario) {
            // Verificar si es un postulante en espera
            $postulante = Postulante::where('correo_acceso', $request->correo)->first();
            if ($postulante && Hash::check($request->contraseña, $postulante->contrasena)) {
                return back()
                    ->withErrors(['cuenta' => 'Tu postulación está en espera de aprobación. Serás notificado cuando sea procesada.'])
                    ->withInput(['correo' => $request->correo]);
            }

            // Verificar si fue rechazado
            $rechazado = Rechazado::with(['region', 'rechazadoPor'])->where('correo_acceso', $request->correo)->first();
            if ($rechazado) {
                $tecnico = $rechazado->region
                    ? Usuario::whereHas('rol', fn($q) => $q->where('nombre_rol', Usuario::ROLE_TECNICO))
                        ->where(function ($q) use ($rechazado) {
                            $q->where('region_id', $rechazado->region_id)
                              ->orWhereHas('regiones', fn($r) => $r->where('regiones.id_region', $rechazado->region_id));
                        })->first()
                    : null;
                $contacto = $tecnico ? ' Contacte a su técnico: ' . $tecnico->nombre . ' (' . $tecnico->correo . ').' : '';
                return back()
                    ->withErrors(['cuenta' => 'Su postulación fue rechazada.' . $contacto])
                    ->withInput(['correo' => $request->correo]);
            }

            return back()
                ->withErrors(['correo' => 'Credenciales inválidas.'])
                ->withInput(['correo' => $request->correo]);
        }

        if (!Hash::check($request->contraseña, $usuario->contraseña)) {
            return back()
                ->withErrors(['correo' => 'Credenciales inválidas.'])
                ->withInput(['correo' => $request->correo]);
        }

        // Cuenta desactivada (activo=false) o eliminada (deleted_at != null)
        if (!$usuario->estaActivo()) {
            return back()
                ->withErrors(['cuenta' => 'Tu cuenta ha sido desactivada. Contacta al administrador.'])
                ->withInput(['correo' => $request->correo]);
        }

        auth()->login($usuario, $request->boolean('remember'));
        $usuario->update(['ultimo_login' => now()]);

        if ($usuario->debe_cambiar_contrasena) {
            return redirect('/cambiar-contrasena')
                ->with('warning', 'Por seguridad, debes cambiar tu contraseña antes de continuar.');
        }

        return $this->redirectByRole($usuario)
            ->with('success', '¡Bienvenido, ' . $usuario->nombre . '!');
    }

    public function logout(Request $request)
    {
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login')->with('success', 'Sesión cerrada correctamente.');
    }

    public function showChangePassword()
    {
        return view('usuarios.change-password');
    }

    public function changePassword(Request $request)
    {
        $request->validate([
            'contrasena_actual' => 'required|string',
            'contrasena_nueva'  => 'required|string|min:8|confirmed',
        ]);

        $usuario = auth()->user();

        if (!Hash::check($request->contrasena_actual, $usuario->contraseña)) {
            return back()->withErrors(['contrasena_actual' => 'La contraseña actual es incorrecta.']);
        }

        $usuario->update([
            'contraseña'              => Hash::make($request->contrasena_nueva),
            'debe_cambiar_contrasena' => false,
        ]);

        return $this->redirectByRole($usuario)
            ->with('success', 'Contraseña actualizada. ¡Bienvenido, ' . $usuario->nombre . '!');
    }

    // ── Helpers ──────────────────────────────────────────────────────────

    private function redirectByRole(Usuario $usuario): \Illuminate\Http\RedirectResponse
    {
        if ($usuario->esEmprendedor()) {
            return redirect()->intended('/mi-perfil');
        }

        if ($usuario->esIncubado()) {
            return redirect()->intended('/mi-incubacion');
        }

        return redirect()->intended('/dashboard');
    }
}
