<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class AuthController
{
    public function show()
    {
        return response()->view('login')->header('Cache-Control', 'no-store, private');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'username' => ['required', 'string', 'max:120'],
            'password' => ['required', 'string', 'max:255'],
        ], [
            'username.required' => 'Introduce tu nombre de usuario.',
            'password.required' => 'Introduce tu contraseña.',
            'username.max' => 'Usuario o contraseña incorrectos.',
            'password.max' => 'Usuario o contraseña incorrectos.',
        ]);

        $key = 'mja.login:'.$request->ip();
        if (RateLimiter::tooManyAttempts($key, 8)) {
            throw ValidationException::withMessages(['username' => 'Demasiados intentos. Espera un minuto e inténtalo de nuevo.']);
        }

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::hit($key, 60);
            throw ValidationException::withMessages(['username' => 'Usuario o contraseña incorrectos.']);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();
        $redirect = redirect()->intended(route('inicio'));

        return $request->expectsJson()
            ? response()->json(['redirect' => $redirect->getTargetUrl()])
            : $redirect;
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return $request->expectsJson() ? response()->noContent() : redirect()->route('login');
    }
}
