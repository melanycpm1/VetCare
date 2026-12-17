<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

class MensajeContactoController extends Controller
{
    // LISTAR MENSAJES
    public function index()
    {
        require_once app_path('Helpers/mensajes_mysqli.php');

        $todosLosMensajes = listarMensajes($conexion);

        $paginaActual = LengthAwarePaginator::resolveCurrentPage();
        $porPagina = 10;

        $mensajesPagina = array_slice(
            $todosLosMensajes,
            ($paginaActual - 1) * $porPagina,
            $porPagina
        );

        $mensajes = new LengthAwarePaginator(
            $mensajesPagina,
            count($todosLosMensajes),
            $porPagina,
            $paginaActual,
            [
                'path' => request()->url(),
                'query' => request()->query(),
            ]
        );

        $conexion->close();

        return view('mensajes-contacto.index', compact('mensajes'));
    }

    // MOSTRAR FORMULARIO DE EDICIÓN
    public function edit($id)
    {
        require_once app_path('Helpers/mensajes_mysqli.php');

        $mensaje = obtenerMensaje($conexion, (int) $id);

        $conexion->close();

        if (!$mensaje) {
            abort(404, 'El mensaje no existe.');
        }

        return view('mensajes-contacto.edit', compact('mensaje'));
    }

    // ACTUALIZAR MENSAJE
    public function update(Request $request, $id)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'asunto' => 'required|string|max:150',
            'mensaje' => 'required|string|max:2000',
        ]);

        require_once app_path('Helpers/mensajes_mysqli.php');

        $mensajeExistente = obtenerMensaje($conexion, (int) $id);

        if (!$mensajeExistente) {
            $conexion->close();
            abort(404, 'El mensaje no existe.');
        }

        $actualizado = actualizarMensaje(
            $conexion,
            (int) $id,
            trim($datos['nombre']),
            trim($datos['email']),
            trim($datos['asunto']),
            trim($datos['mensaje'])
        );

        $conexion->close();

        if (!$actualizado) {
            return back()
                ->withInput()
                ->withErrors(['mensaje' => 'No se pudo actualizar el mensaje.']);
        }

        return redirect()->route('mensajes-contacto.index')
            ->with('success', 'El mensaje fue actualizado correctamente.');
    }

    // ELIMINAR MENSAJE
    public function destroy($id)
    {
        require_once app_path('Helpers/mensajes_mysqli.php');

        $mensajeExistente = obtenerMensaje($conexion, (int) $id);

        if (!$mensajeExistente) {
            $conexion->close();
            abort(404, 'El mensaje no existe.');
        }

        $eliminado = eliminarMensaje($conexion, (int) $id);

        $conexion->close();

        if (!$eliminado) {
            return back()->withErrors([
                'mensaje' => 'No se pudo eliminar el mensaje.',
            ]);
        }

        return redirect()->route('mensajes-contacto.index')
            ->with('success', 'El mensaje fue eliminado correctamente.');
    }
}
