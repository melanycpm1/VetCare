<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactoController extends Controller
{
    public function enviar(Request $request)
    {
        // Validar los datos del formulario.
        $datos = $request->validate([
            'nombre' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'asunto' => 'required|string|max:150',
            'mensaje' => 'required|string|max:2000',
        ]);

        // Incluir el archivo que utiliza las superglobales.
        $datosSuperglobales = require app_path('Helpers/superglobales.php');

        // Incluir las funciones de MySQLi.
        require_once app_path('Helpers/mensajes_mysqli.php');

        // Limpiar espacios innecesarios.
        $nombre = trim($datos['nombre']);
        $email = trim($datos['email']);
        $asunto = trim($datos['asunto']);
        $mensaje = trim($datos['mensaje']);

        // Guardar el mensaje utilizando MySQLi.
        $resultado = crearMensaje(
            $conexion,
            $nombre,
            $email,
            $asunto,
            $mensaje
        );

        // Cerrar la conexión.
        $conexion->close();

        if (!$resultado) {
            return back()
                ->withInput()
                ->withErrors([
                    'mensaje' => 'No se pudo enviar el mensaje. Intentá nuevamente.',
                ]);
        }

        // Mostrar los datos enviados en la misma página.
        return redirect()->route('contacto')
            ->with('success', '¡Tu consulta fue enviada correctamente!')
            ->with('datosEnviados', $datos);
    }
}
