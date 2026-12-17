<?php

namespace App\Http\Controllers;

use App\Models\HistoriaClinica;
use App\Models\Mascota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HistoriaClinicaController extends Controller
{
    // Mostrar las historias clínicas con paginación
    public function index()
    {
        $historias = HistoriaClinica::with(['mascota', 'veterinario'])
            ->orderBy('fecha', 'desc')
            ->paginate(10);

        return view('historias-clinicas.index', compact('historias'));
    }

    // Mostrar el formulario para crear una historia clínica
    public function create()
    {
        $mascotas = Mascota::orderBy('nombre')->get();

        return view('historias-clinicas.create', compact('mascotas'));
    }

    // Guardar una nueva historia clínica
    public function store(Request $request)
    {
        $datos = $request->validate([
            'mascota_id' => 'required|exists:mascotas,id',
            'fecha' => 'required|date',
            'motivo' => 'required|string|max:255',
            'diagnostico' => 'nullable|string|max:5000',
            'tratamiento' => 'nullable|string|max:5000',
            'observaciones' => 'nullable|string|max:5000',
        ]);

        HistoriaClinica::create([
            'mascota_id' => $datos['mascota_id'],
            'veterinario_id' => Auth::id(),
            'fecha' => $datos['fecha'],
            'motivo' => $datos['motivo'],
            'diagnostico' => $datos['diagnostico'] ?? null,
            'tratamiento' => $datos['tratamiento'] ?? null,
            'observaciones' => $datos['observaciones'] ?? null,
        ]);

        return redirect()->route('historias.index')
            ->with('success', 'La historia clínica fue registrada correctamente.');
    }

    // Mostrar el formulario para editar una historia clínica
    public function edit($id)
    {
        $historia = HistoriaClinica::findOrFail($id);

        $mascotas = Mascota::orderBy('nombre')->get();

        return view('historias-clinicas.edit', compact('historia', 'mascotas'));
    }

    // Actualizar una historia clínica
    public function update(Request $request, $id)
    {
        $historia = HistoriaClinica::findOrFail($id);

        $datos = $request->validate([
            'mascota_id' => 'required|exists:mascotas,id',
            'fecha' => 'required|date',
            'motivo' => 'required|string|max:255',
            'diagnostico' => 'nullable|string|max:5000',
            'tratamiento' => 'nullable|string|max:5000',
            'observaciones' => 'nullable|string|max:5000',
        ]);

        $historia->update($datos);

        return redirect()->route('historias.index')
            ->with('success', 'La historia clínica fue actualizada correctamente.');
    }

    // Eliminar una historia clínica
    public function destroy($id)
    {
        $historia = HistoriaClinica::findOrFail($id);

        $historia->delete();

        return redirect()->route('historias.index')
            ->with('success', 'La historia clínica fue eliminada correctamente.');
    }
}
