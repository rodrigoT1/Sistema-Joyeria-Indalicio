<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        // Validar campos
        $request->validate([
            'nombre_usuario' => 'required|string',
            'password' => 'required|string',
        ]);

        // Buscar usuario por nombre_usuario
        $user = User::where('nombre_usuario', $request->nombre_usuario)->first();

        // Si no existe usuario
        if (!$user) {
            return back()->withErrors([
                'nombre_usuario' => 'El usuario no existe.',
            ])->onlyInput('nombre_usuario');
        }

        // Verificar si está activo
        if (!$user->activo) {
            return back()->withErrors([
                'nombre_usuario' => 'El usuario está desactivado.',
            ])->onlyInput('nombre_usuario');
        }

        // Intentar autenticar
        $credentials = [
            'nombre_usuario' => $request->nombre_usuario,
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            $user->ultimo_acceso = now();
            $user->save();
            
            $request->session()->regenerate();
            
            return redirect()->intended('/dashboard')->with('success', 'Bienvenido ' . $user->nombre_completo);
        }

        return back()->withErrors([
            'nombre_usuario' => 'Las credenciales no coinciden.',
        ])->onlyInput('nombre_usuario');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login')->with('success', 'Sesión cerrada correctamente.');
    }
}