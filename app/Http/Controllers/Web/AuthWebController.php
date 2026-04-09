<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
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
            ->with('rol', 'region', 'municipio')
            ->first();

        if (!$usuario || !Hash::check($request->contraseña, $usuario->contraseña)) {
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
