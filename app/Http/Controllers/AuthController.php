<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('app.index');
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $email = mb_strtolower(trim($validated['email']));
        $user = User::where('email', $email)->first();

        if (!$user) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'Correo o contraseña incorrectos.']);
        }

        // Regla estricta: si la cuenta está bloqueada, impedir el acceso incluso con la contraseña correcta
        if ($user->cuenta_bloqueada) {
            return back()
                ->withInput($request->only('email'))
                ->with('cuenta_bloqueada', true)
                ->withErrors([
                    'email' => 'Tu cuenta está bloqueada por seguridad tras 3 intentos fallidos. Revisa tu correo para restablecer tu contraseña o solicita un nuevo enlace abajo.',
                ]);
        }

        // Verificación exclusiva con Hash::check()
        if (!Hash::check($validated['password'], $user->password)) {
            $user->intentos_fallidos += 1;

            if ($user->intentos_fallidos >= 3) {
                $user->cuenta_bloqueada = true;
                $user->save();

                // Dispara automáticamente el correo de recuperación al email registrado
                Password::broker()->sendResetLink(['email' => $user->email]);

                return back()
                    ->withInput($request->only('email'))
                    ->with('cuenta_bloqueada', true)
                    ->withErrors([
                        'email' => 'Cuenta bloqueada por seguridad tras 3 intentos fallidos. Se envió un enlace de recuperación a tu correo registrado.',
                    ]);
            }

            $user->save();
            $restantes = 3 - $user->intentos_fallidos;

            return back()
                ->withInput($request->only('email'))
                ->withErrors([
                    'password' => "Contraseña incorrecta. Te quedan {$restantes} intento(s) antes del bloqueo de seguridad.",
                ]);
        }

        // Ingreso válido: reiniciar contador de intentos fallidos
        if ($user->intentos_fallidos > 0) {
            $user->intentos_fallidos = 0;
            $user->save();
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return redirect()->intended(route('app.index'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function showForgotPassword(): View
    {
        return view('auth.forgot-password');
    }

    public function sendResetLink(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
        ]);

        $email = mb_strtolower(trim($validated['email']));
        Password::broker()->sendResetLink(['email' => $email]);

        return back()->with(
            'status',
            'Si el correo está registrado, enviamos un enlace de recuperación a tu bandeja de entrada.'
        );
    }

    public function showResetPassword(Request $request, string $token): View
    {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => $request->query('email', ''),
        ]);
    }

    public function resetPassword(Request $request): RedirectResponse
    {
        $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $credentials = [
            'email' => mb_strtolower(trim($request->input('email'))),
            'password' => $request->input('password'),
            'password_confirmation' => $request->input('password_confirmation'),
            'token' => $request->input('token'),
        ];

        $status = Password::broker()->reset(
            $credentials,
            function (User $user, string $password): void {
                $user->password = Hash::make($password);
                $user->intentos_fallidos = 0;
                $user->cuenta_bloqueada = false;
                $user->setRememberToken(Str::random(60));
                $user->save();
            }
        );

        if ($status === Password::PASSWORD_RESET) {
            return redirect()
                ->route('login')
                ->with('status', 'Contraseña actualizada y cuenta desbloqueada. Ya puedes iniciar sesión.');
        }

        return back()
            ->withInput($request->only('email'))
            ->withErrors(['email' => 'El enlace de recuperación es inválido o ha expirado.']);
    }
}
