<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Registrar un usuario
    public function registrar(Request $request)
    {
        $datos = $request->validate([
            'name' => 'required|string|max:255',
            'username' => [
                'required',
                'string',
                'min:3',
                'max:20',
                'regex:/^[A-Za-z][A-Za-z0-9._]*$/',
                'unique:users,username',
            ],
            'email' => 'required|email|unique:users,email',
            'telefono' => 'nullable|string|max:30',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'username.required' => 'El nombre de usuario es obligatorio.',
            'username.min' => 'El nombre de usuario debe tener al menos 3 caracteres.',
            'username.max' => 'El nombre de usuario no puede superar los 20 caracteres.',
            'username.regex' => 'El nombre de usuario debe comenzar con una letra y solo puede contener letras, números, puntos y guiones bajos.',
            'username.unique' => 'Ese nombre de usuario ya está registrado.',
            'email.unique' => 'Ese correo electrónico ya está registrado.',
        ]);

        $usuario = User::create([
            'name' => $datos['name'],
            'username' => $datos['username'],
            'email' => $datos['email'],
            'telefono' => $datos['telefono'] ?? null,
            'password' => Hash::make($datos['password']),
            'rol' => 'cliente',
        ]);

        Auth::login($usuario);

        $request->session()->regenerate();

        return redirect()->route('inicio')
            ->with('success', '¡Tu cuenta fue creada correctamente!');
    }

    // Iniciar sesión
    public function iniciarSesion(Request $request)
    {
        $credenciales = $request->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ]);

        if (Auth::attempt($credenciales)) {
            $request->session()->regenerate();

            return redirect()->route('inicio');
        }

        return back()->withErrors([
            'email' => 'El correo o la contraseña son incorrectos.',
        ])->onlyInput('email');
    }

    // Cerrar sesión
    public function cerrarSesion(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('inicio');
    }
}
