<?php

require_once __DIR__ . '/conexion_mysqli.php';

// LIMPIAR DATOS RECIBIDOS
function limpiarDato(string $dato): string
{
    $dato = trim($dato);
    $dato = stripslashes($dato);

    return $dato;
}

// PROTEGER DATOS ANTES DE MOSTRARLOS EN HTML
function escaparHTML(string $dato): string
{
    return htmlspecialchars($dato, ENT_QUOTES, 'UTF-8');
}

// PROTEGER DATOS PARA CONSULTAS SQL
function escaparSQL(mysqli $conexion, string $dato): string
{
    return mysqli_real_escape_string($conexion, $dato);
}

// CONSULTAR TODOS LOS MENSAJES (READ)
function listarMensajes(mysqli $conexion): array
{
    $sql = "SELECT * FROM mensajes_contacto ORDER BY created_at DESC";

    $resultado = $conexion->query($sql);

    if (!$resultado) {
        throw new RuntimeException('Error al consultar los mensajes.');
    }

    return $resultado->fetch_all(MYSQLI_ASSOC);
}

// CONSULTAR UN MENSAJE (READ)
function obtenerMensaje(mysqli $conexion, int $id): ?array
{
    $sql = "SELECT * FROM mensajes_contacto WHERE id = ?";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param('i', $id);
    $stmt->execute();

    $resultado = $stmt->get_result();
    $mensaje = $resultado->fetch_assoc();

    $stmt->close();

    return $mensaje ?: null;
}

// REGISTRAR UN MENSAJE (CREATE)
function crearMensaje(
    mysqli $conexion,
    string $nombre,
    string $email,
    string $asunto,
    string $mensaje
): bool {
    $sql = "INSERT INTO mensajes_contacto
            (nombre, email, asunto, mensaje, created_at, updated_at)
            VALUES (?, ?, ?, ?, NOW(), NOW())";

    $stmt = $conexion->prepare($sql);

    $stmt->bind_param(
        'ssss',
        $nombre,
        $email,
        $asunto,
        $mensaje
    );

    $resultado = $stmt->execute();

    $stmt->close();

    return $resultado;
}

// MODIFICAR UN MENSAJE (UPDATE)
function actualizarMensaje(
    mysqli $conexion,
    int $id,
    string $nombre,
    string $email,
    string $asunto,
    string $mensaje
): bool {
    $sql = "UPDATE mensajes_contacto
            SET nombre = ?, email = ?, asunto = ?, mensaje = ?, updated_at = NOW()
            WHERE id = ?";

    $stmt = $conexion->prepare($sql);

    $stmt->bind_param(
        'ssssi',
        $nombre,
        $email,
        $asunto,
        $mensaje,
        $id
    );

    $resultado = $stmt->execute();

    $stmt->close();

    return $resultado;
}

// ELIMINAR UN MENSAJE (DELETE)
function eliminarMensaje(mysqli $conexion, int $id): bool
{
    $sql = "DELETE FROM mensajes_contacto WHERE id = ?";

    $stmt = $conexion->prepare($sql);
    $stmt->bind_param('i', $id);

    $resultado = $stmt->execute();

    $stmt->close();

    return $resultado;
}
