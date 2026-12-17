<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PaginaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MascotaController;
use App\Http\Controllers\TurnoController;
use App\Http\Controllers\HistoriaClinicaController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\ContactoController;
use App\Http\Controllers\MensajeContactoController;

// Páginas públicas
Route::get('/', [PaginaController::class, 'inicio'])->name('inicio');

Route::get('/nosotros', [PaginaController::class, 'nosotros'])->name('nosotros');

Route::get('/servicios', [PaginaController::class, 'servicios'])->name('servicios');

Route::get('/turnos', [PaginaController::class, 'turnos'])->name('turnos');

Route::get('/contacto', [PaginaController::class, 'contacto'])->name('contacto');

Route::post('/contacto', [ContactoController::class, 'enviar'])
    ->name('contacto.enviar');

// Acceso y registro
Route::get('/login', [PaginaController::class, 'login'])->name('login');

Route::get('/registro', [PaginaController::class, 'registro'])->name('registro');

Route::post('/registro', [AuthController::class, 'registrar'])
    ->name('registro.procesar');

Route::post('/login', [AuthController::class, 'iniciarSesion'])
    ->name('login.procesar');

Route::post('/logout', [AuthController::class, 'cerrarSesion'])
    ->name('logout');


// Rutas exclusivas para clientes
Route::middleware(['auth', 'rol:cliente'])->group(function () {

    // Mascotas
    Route::get('/mis-mascotas', [MascotaController::class, 'index'])
        ->name('mascotas.index');

    Route::get('/mis-mascotas/crear', [MascotaController::class, 'create'])
        ->name('mascotas.create');

    Route::post('/mis-mascotas', [MascotaController::class, 'store'])
        ->name('mascotas.store');

    Route::get('/mis-mascotas/{id}/editar', [MascotaController::class, 'edit'])
        ->name('mascotas.edit');

    Route::put('/mis-mascotas/{id}', [MascotaController::class, 'update'])
        ->name('mascotas.update');

    Route::delete('/mis-mascotas/{id}', [MascotaController::class, 'destroy'])
        ->name('mascotas.destroy');

    // Turnos
    Route::get('/mis-turnos', [TurnoController::class, 'index'])
        ->name('turnos.index');

    Route::get('/mis-turnos/crear', [TurnoController::class, 'create'])
        ->name('turnos.create');

    Route::post('/mis-turnos', [TurnoController::class, 'store'])
        ->name('turnos.store');

    Route::delete('/mis-turnos/{id}', [TurnoController::class, 'destroy'])
        ->name('turnos.destroy');
});


// Rutas exclusivas para veterinarios y administradores
Route::middleware(['auth', 'rol:veterinario,administrador'])->group(function () {

    // Historias clínicas
    Route::get('/historias-clinicas', [HistoriaClinicaController::class, 'index'])
        ->name('historias.index');

    Route::get('/historias-clinicas/crear', [HistoriaClinicaController::class, 'create'])
        ->name('historias.create');

    Route::post('/historias-clinicas', [HistoriaClinicaController::class, 'store'])
        ->name('historias.store');

    Route::get('/historias-clinicas/{id}/editar', [HistoriaClinicaController::class, 'edit'])
        ->name('historias.edit');

    Route::put('/historias-clinicas/{id}', [HistoriaClinicaController::class, 'update'])
        ->name('historias.update');

    Route::delete('/historias-clinicas/{id}', [HistoriaClinicaController::class, 'destroy'])
        ->name('historias.destroy');

    // Gestión de turnos
    Route::get('/gestion-turnos', [TurnoController::class, 'gestion'])
        ->name('turnos.gestion');

    Route::put('/gestion-turnos/{id}', [TurnoController::class, 'actualizarEstado'])
        ->name('turnos.actualizarEstado');
});


// Rutas exclusivas para administradores
Route::middleware(['auth', 'rol:administrador'])->group(function () {

    // Gestión de usuarios
    Route::get('/gestion-usuarios', [UsuarioController::class, 'index'])
        ->name('usuarios.index');

    Route::put('/gestion-usuarios/{id}', [UsuarioController::class, 'actualizarRol'])
        ->name('usuarios.actualizarRol');

    // Mensajes de contacto
    Route::get('/mensajes-contacto', [MensajeContactoController::class, 'index'])
        ->name('mensajes-contacto.index');

    Route::get('/mensajes-contacto/{id}/editar', [MensajeContactoController::class, 'edit'])
        ->name('mensajes-contacto.edit');

    Route::put('/mensajes-contacto/{id}', [MensajeContactoController::class, 'update'])
        ->name('mensajes-contacto.update');

    Route::delete('/mensajes-contacto/{id}', [MensajeContactoController::class, 'destroy'])
        ->name('mensajes-contacto.destroy');
});
