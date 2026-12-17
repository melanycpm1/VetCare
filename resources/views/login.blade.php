
@extends('layouts.app')

@section('title', 'Iniciar sesión | VetCare')

@section('content')

<section class="encabezado-pagina">
    <span>BIENVENIDO A VETCARE</span>
    <h2>Iniciá sesión</h2>
    <p>Ingresá a tu cuenta para gestionar tus mascotas y turnos.</p>
</section>

<section class="seccion-formulario">

    <form class="formulario formulario-acceso"
          action="{{ route('login.procesar') }}"
          method="POST">

        @csrf

        <div class="campo campo-completo">
            <label for="email">Correo electrónico</label>
            <input type="email" id="email" name="email"
                value="{{ old('email') }}"
                placeholder="Ingresá tu correo electrónico"
                required>
        </div>

        <div class="campo campo-completo">
            <label for="password">Contraseña</label>
            <input type="password" id="password" name="password"
                placeholder="Ingresá tu contraseña"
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
            Iniciar sesión
        </button>

        <p class="texto-acceso">
            ¿Todavía no tenés una cuenta?
            <a href="{{ route('registro') }}">Registrate</a>
        </p>

    </form>

</section>

@endsection
