<?php

namespace App\Http\Controllers;

use App\Models\Mascota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MascotaController extends Controller
{
    // Mostrar las mascotas del cliente con paginación
    public function index()
    {
        $mascotas = Mascota::where('user_id', Auth::id())
            ->orderBy('nombre')
            ->paginate(6);

        return view('mascotas.index', compact('mascotas'));
    }

    // Mostrar el formulario para registrar una mascota
    public function create()
    {
        return view('mascotas.create');
    }

    // Guardar una nueva mascota
    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:100',
            'especie' => 'required|in:Perro,Gato',
            'raza' => 'nullable|string|max:100',
            'sexo' => 'nullable|in:Macho,Hembra',
            'fecha_nacimiento' => 'nullable|date|before_or_equal:today',
            'peso' => 'nullable|numeric|min:0|max:9999.99',
            'observaciones' => 'nullable|string',
        ]);

        $datos['user_id'] = Auth::id();

        Mascota::create($datos);

        return redirect()->route('mascotas.index')
            ->with('success', '¡La mascota fue registrada correctamente!');
    }

    // Mostrar el formulario para editar una mascota
    public function edit($id)
    {
        $mascota = Mascota::where('user_id', Auth::id())
            ->findOrFail($id);

        return view('mascotas.edit', compact('mascota'));
    }

    // Actualizar los datos de una mascota
    public function update(Request $request, $id)
    {
        $mascota = Mascota::where('user_id', Auth::id())
            ->findOrFail($id);

        $datos = $request->validate([
            'nombre' => 'required|string|max:100',
            'especie' => 'required|in:Perro,Gato',
            'raza' => 'nullable|string|max:100',
            'sexo' => 'nullable|in:Macho,Hembra',
            'fecha_nacimiento' => 'nullable|date|before_or_equal:today',
            'peso' => 'nullable|numeric|min:0|max:9999.99',
            'observaciones' => 'nullable|string',
        ]);

        $mascota->update($datos);

        return redirect()->route('mascotas.index')
            ->with('success', '¡Los datos de la mascota fueron actualizados correctamente!');
    }

    // Eliminar una mascota
    public function destroy($id)
    {
        $mascota = Mascota::where('user_id', Auth::id())
            ->findOrFail($id);

        $mascota->delete();

        return redirect()->route('mascotas.index')
            ->with('success', 'La mascota fue eliminada correctamente.');
    }
}
