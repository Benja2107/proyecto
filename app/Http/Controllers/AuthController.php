<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function formulario()
    {
        return view('login');
    }

    public function ingresar(Request $request)
    {
        $datos = $request->validate([
            'usuario' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'usuario.required' => 'Ingresa tu RUT o correo institucional.',
            'password.required' => 'Ingresa tu contraseña.',
        ]);

        // maximo 5 intentos por minuto
        $clave = 'login:' . Str::lower($datos['usuario']) . '|' . $request->ip();
        if (RateLimiter::tooManyAttempts($clave, 5)) {
            throw ValidationException::withMessages([
                'usuario' => 'Demasiados intentos. Espera ' . RateLimiter::availableIn($clave) . ' segundos e inténtalo de nuevo.',
            ]);
        }

        // si tiene @ es correo, si no se toma como rut
        $credenciales = str_contains($datos['usuario'], '@')
            ? ['email' => Str::lower(trim($datos['usuario']))]
            : ['rut' => User::normalizarRut($datos['usuario'])];

        if (! Auth::attempt($credenciales + ['password' => $datos['password']])) {
            RateLimiter::hit($clave, 60);
            throw ValidationException::withMessages([
                'usuario' => 'El RUT/correo o la contraseña no son correctos.',
            ]);
        }

        RateLimiter::clear($clave);
        $request->session()->regenerate();

        return redirect()->intended('/');
    }

    public function salir(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
