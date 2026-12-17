<?php

namespace App\Http\Controllers;

use App\Models\Turno;
use App\Models\Mascota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TurnoController extends Controller
{
    // Mostrar los turnos del cliente con paginación
    public function index()
    {
        $turnos = Turno::where('user_id', Auth::id())
            ->with('mascota')
            ->orderBy('fecha', 'desc')
            ->paginate(10);

        return view('turnos.index', compact('turnos'));
    }

    // Mostrar formulario para solicitar un turno
    public function create()
    {
        $mascotas = Mascota::where('user_id', Auth::id())->get();

        return view('turnos.create', compact('mascotas'));
    }

    // Guardar un nuevo turno
    public function store(Request $request)
    {
        $datos = $request->validate([
            'mascota_id' => 'required|exists:mascotas,id',
            'fecha' => 'required|date|after_or_equal:today',
            'hora' => 'required|date_format:H:i',
            'motivo' => 'nullable|string|max:1000',
        ]);

        $mascota = Mascota::where('id', $datos['mascota_id'])
            ->where('user_id', Auth::id())
            ->firstOrFail();

        // Comprobar si la mascota ya tiene un turno activo
        $turnoExistente = Turno::where('mascota_id', $mascota->id)
            ->where('fecha', $datos['fecha'])
            ->where('hora', $datos['hora'])
            ->whereIn('estado', ['Pendiente', 'Aceptado'])
            ->exists();

        if ($turnoExistente) {
            return back()
                ->withInput()
                ->withErrors([
                    'turno' => 'Esta mascota ya tiene un turno solicitado para esa fecha y horario.',
                ]);
        }

        Turno::create([
            'user_id' => Auth::id(),
            'mascota_id' => $mascota->id,
            'fecha' => $datos['fecha'],
            'hora' => $datos['hora'],
            'motivo' => $datos['motivo'] ?? null,
            'estado' => 'Pendiente',
        ]);

        return redirect()->route('turnos.index')
            ->with('success', '¡Tu solicitud de turno fue registrada correctamente!');
    }

    // Cancelar un turno
    public function destroy($id)
    {
        $turno = Turno::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if ($turno->estado !== 'Pendiente') {
            return back()->withErrors([
                'turno' => 'Solo se pueden cancelar turnos pendientes.',
            ]);
        }

        $turno->update([
            'estado' => 'Cancelado',
        ]);

        return redirect()->route('turnos.index')
            ->with('success', 'El turno fue cancelado correctamente.');
    }

    // Mostrar todos los turnos para veterinarios y administradores
    public function gestion()
    {
        $turnos = Turno::with(['mascota', 'usuario'])
            ->orderBy('fecha', 'desc')
            ->orderBy('hora', 'asc')
            ->paginate(10);

        return view('turnos.gestion', compact('turnos'));
    }

    // Actualizar el estado de un turno
    public function actualizarEstado(Request $request, $id)
    {
        $datos = $request->validate([
            'estado' => 'required|in:Pendiente,Aceptado,Rechazado,Atendido',
        ]);

        $turno = Turno::findOrFail($id);

        // Evitar aceptar turnos cuya fecha y hora ya pasaron
        if ($datos['estado'] === 'Aceptado') {
            $fechaHoraTurno = \Carbon\Carbon::parse(
                $turno->fecha->format('Y-m-d') . ' ' . $turno->hora
            );

            if ($fechaHoraTurno->isPast()) {
                return back()->withErrors([
                    'turno' => 'No se puede aceptar un turno cuya fecha y horario ya pasaron.',
                ]);
            }
        }

        $turno->update([
            'estado' => $datos['estado'],
        ]);

        return redirect()->route('turnos.gestion')
            ->with('success', 'El estado del turno fue actualizado correctamente.');
    }
}
