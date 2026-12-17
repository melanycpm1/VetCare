<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    // Mostrar los usuarios con búsqueda y paginación
    public function index(Request $request)
    {
        // Obtener el término de búsqueda mediante $_GET.
        $busqueda = trim($_GET['buscar'] ?? '');

        $consulta = User::query();

        if ($busqueda !== '') {
            $consulta->where(function ($query) use ($busqueda) {
                $query->where('name', 'like', '%' . $busqueda . '%')
                    ->orWhere('email', 'like', '%' . $busqueda . '%')
                    ->orWhere('rol', 'like', '%' . $busqueda . '%');
            });
        }

        // Mostrar 10 usuarios por página.
        $usuarios = $consulta->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('usuarios.index', compact('usuarios', 'busqueda'));
    }

    // Actualizar el rol de un usuario
    public function actualizarRol(Request $request, $id)
    {
        $datos = $request->validate([
            'rol' => 'required|in:cliente,veterinario,administrador',
        ]);

        $usuario = User::findOrFail($id);

        // Evitar que el administrador cambie su propio rol.
        if ($usuario->id === auth()->id()) {
            return back()->withErrors([
                'rol' => 'No podés modificar tu propio rol.',
            ]);
        }

        $usuario->update([
            'rol' => $datos['rol'],
        ]);

        return redirect()->route('usuarios.index')
            ->with('success', 'El rol del usuario fue actualizado correctamente.');
    }
}
