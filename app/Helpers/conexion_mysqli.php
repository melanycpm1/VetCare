<?php

$configuracion = config('database.connections.mysql');

$conexion = new mysqli(
    $configuracion['host'],
    $configuracion['username'],
    $configuracion['password'],
    $configuracion['database'],
    (int) $configuracion['port']
);

if ($conexion->connect_error) {
    throw new RuntimeException(
        'No se pudo conectar con MySQL: ' . $conexion->connect_error
    );
}

$conexion->set_charset('utf8mb4');
