<?php

// $_SERVER: obtener información del servidor y de la solicitud.
$servidor = [
    'metodo' => $_SERVER['REQUEST_METHOD'] ?? 'Desconocido',
    'ruta' => $_SERVER['REQUEST_URI'] ?? '/',
    'nombre_servidor' => $_SERVER['SERVER_NAME'] ?? 'localhost',
];

// $_GET: obtener parámetros enviados por la URL.
$busqueda = trim($_GET['buscar'] ?? '');

// $_POST: obtener datos enviados mediante un formulario.
$datosFormulario = [
    'nombre' => trim($_POST['nombre'] ?? ''),
    'email' => trim($_POST['email'] ?? ''),
];

// $_SESSION: consultar la sesión nativa de PHP si está activa.
// No se inicia una sesión nueva para evitar interferir con Laravel.
$ultimaVisita = null;

if (session_status() === PHP_SESSION_ACTIVE) {
    $_SESSION['ultima_visita_vetcare'] = date('d/m/Y H:i:s');
    $ultimaVisita = $_SESSION['ultima_visita_vetcare'];
}

// $_COOKIE: consultar una cookie del navegador.
$preferenciaUsuario = $_COOKIE['vetcare_preferencia'] ?? 'sin_preferencia';

// Devolver los datos disponibles.
return [
    'servidor' => $servidor,
    'busqueda' => $busqueda,
    'formulario' => $datosFormulario,
    'ultima_visita' => $ultimaVisita,
    'preferencia' => $preferenciaUsuario,
];
