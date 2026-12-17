
@extends('layouts.app')

@section('title', 'Crear cuenta | VetCare')

@section('content')

<section class="encabezado-pagina">
    <span>UNITE A VETCARE</span>
    <h2>Crear una cuenta</h2>
    <p>Registrate para gestionar tus mascotas y solicitar turnos.</p>
</section>

<section class="seccion-formulario">

    <form class="formulario formulario-acceso"
          action="{{ route('registro.procesar') }}"
          method="POST">

        @csrf

        <div class="campo campo-completo">
            <label for="name">Nombre y apellido</label>
            <input type="text"
                   id="name"
                   name="name"
                   value="{{ old('name') }}"
                   placeholder="Ingresá tu nombre y apellido"
                   required>
        </div>

        <div class="campo campo-completo">
            <label for="username">Nombre de usuario</label>
            <input type="text"
                   id="username"
                   name="username"
                   value="{{ old('username') }}"
                   placeholder="Elegí un nombre de usuario"
                   required>
        </div>

        <div class="campo campo-completo">
            <label for="email">Correo electrónico</label>
            <input type="email"
                   id="email"
                   name="email"
                   value="{{ old('email') }}"
                   placeholder="Ingresá tu correo electrónico"
                   required>
        </div>

        <div class="campo campo-completo">
            <label for="telefono">Teléfono</label>
            <input type="tel"
                   id="telefono"
                   name="telefono"
                   value="{{ old('telefono') }}"
                   placeholder="Ingresá tu teléfono">
        </div>

        <div class="campo campo-completo">
            <label for="password">Contraseña</label>
            <input type="password"
                   id="password"
                   name="password"
                   placeholder="Creá una contraseña"
                   required>
        </div>

        <div class="campo campo-completo">
            <label for="password_confirmation">Confirmar contraseña</label>
            <input type="password"
                   id="password_confirmation"
                   name="password_confirmation"
                   placeholder="Repetí tu contraseña"
                   required>
        </div>

        @if ($errors->any())
            <div class="errores-formulario">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <button type="submit" class="boton-principal">
            Crear cuenta
        </button>

        <p class="texto-acceso">
            ¿Ya tenés una cuenta?
            <a href="{{ route('login') }}">Iniciá sesión</a>
        </p>

    </form>

</section>

@endsection
