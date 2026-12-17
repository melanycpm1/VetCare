
@extends('layouts.app')

@section('title', 'Editar mensaje | VetCare')

@section('content')

<section class="encabezado-pagina">
    <span>ADMINISTRACIÓN</span>
    <h2>Editar mensaje de contacto</h2>
    <p>Modificá los datos del mensaje recibido.</p>
</section>

<section class="seccion-formulario">

    <form action="{{ route('mensajes-contacto.update', $mensaje['id']) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="campo">
            <label for="nombre">Nombre</label>
            <input
                type="text"
                id="nombre"
                name="nombre"
                value="{{ old('nombre', $mensaje['nombre']) }}"
                maxlength="100"
                required
            >
            @error('nombre')
                <p class="mensaje-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="campo">
            <label for="email">Correo electrónico</label>
            <input
                type="email"
                id="email"
                name="email"
                value="{{ old('email', $mensaje['email']) }}"
                maxlength="150"
                required
            >
            @error('email')
                <p class="mensaje-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="campo">
            <label for="asunto">Asunto</label>
            <input
                type="text"
                id="asunto"
                name="asunto"
                value="{{ old('asunto', $mensaje['asunto']) }}"
                maxlength="150"
                required
            >
            @error('asunto')
                <p class="mensaje-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="campo">
            <label for="mensaje">Mensaje</label>
            <textarea
                id="mensaje"
                name="mensaje"
                rows="6"
                maxlength="2000"
                required
            >{{ old('mensaje', $mensaje['mensaje']) }}</textarea>
            @error('mensaje')
                <p class="mensaje-error">{{ $message }}</p>
            @enderror
        </div>

        <button type="submit" class="boton-principal">
            Guardar cambios
        </button>

        <a href="{{ route('mensajes-contacto.index') }}"
           class="boton-secundario">
            Volver a mensajes
        </a>

    </form>

</section>

@endsection
