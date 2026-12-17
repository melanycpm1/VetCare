
@extends('layouts.app')

@section('title', 'Contacto | VetCare')

@section('content')

<section class="encabezado-pagina">
    <span>ESTAMOS PARA VOS</span>
    <h2>Contactate con nosotros</h2>
    <p>
        Si tenés alguna consulta, estamos para ayudarte.
        Queremos acompañarte en el cuidado de tu mascota.
    </p>
</section>

<section class="seccion-contacto">

    <div class="informacion-contacto">
        <h2>Información de contacto</h2>

        <div class="dato-contacto">
            <h3>Teléfono</h3>
            <p>11 4567-8900</p>
        </div>

        <div class="dato-contacto">
            <h3>Correo electrónico</h3>
            <p>contacto@vetcare.com</p>
        </div>

        <div class="dato-contacto">
            <h3>Dirección</h3>
            <p>Av. Siempre Viva 123, Buenos Aires</p>
        </div>

        <div class="dato-contacto">
            <h3>Horarios de atención</h3>
            <p>Lunes a viernes: 9:00 a 18:00 hs.</p>
            <p>Sábados: 9:00 a 13:00 hs.</p>
        </div>
    </div>

    <div class="formulario-contacto">
        <h2>Envianos tu consulta</h2>

        @if (session('success'))
            <div class="mensaje-exito">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="errores-formulario">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form class="formulario"
              action="{{ route('contacto.enviar') }}"
              method="POST">

            @csrf

            <div class="campo campo-completo">
                <label for="nombre">Nombre y apellido</label>
                <input type="text"
                       id="nombre"
                       name="nombre"
                       value="{{ old('nombre') }}"
                       placeholder="Ingresá tu nombre"
                       required>
            </div>

            <div class="campo campo-completo">
                <label for="email">Correo electrónico</label>
                <input type="email"
                       id="email"
                       name="email"
                       value="{{ old('email') }}"
                       placeholder="ejemplo@correo.com"
                       required>
            </div>

            <div class="campo campo-completo">
                <label for="asunto">Asunto</label>
                <input type="text"
                       id="asunto"
                       name="asunto"
                       value="{{ old('asunto') }}"
                       placeholder="Motivo de tu consulta"
                       required>
            </div>

            <div class="campo campo-completo">
                <label for="mensaje">Mensaje</label>
                <textarea id="mensaje"
                          name="mensaje"
                          rows="5"
                          placeholder="Escribí tu consulta"
                          required>{{ old('mensaje') }}</textarea>
            </div>

            <button type="submit" class="boton-principal">
                Enviar mensaje
            </button>

        </form>
    </div>

</section>

{{-- Mostrar los datos enviados --}}
@if (session('datosEnviados'))

    <section class="seccion-formulario">

        <div class="mensaje-exito">
            <h2>Consulta recibida correctamente</h2>
            <p>Así se vería el correo recibido por VetCare:</p>
        </div>

        <div class="tarjeta">

            <h3>Nuevo mensaje de contacto</h3>

            <p>
                <strong>De:</strong>
                {{ session('datosEnviados.nombre') }}
            </p>

            <p>
                <strong>Correo:</strong>
                {{ session('datosEnviados.email') }}
            </p>

            <p>
                <strong>Asunto:</strong>
                {{ session('datosEnviados.asunto') }}
            </p>

            <p><strong>Mensaje:</strong></p>

            <p>{{ session('datosEnviados.mensaje') }}</p>

        </div>

    </section>

@endif

@endsection
