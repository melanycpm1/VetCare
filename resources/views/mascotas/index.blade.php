@extends('layouts.app')

@section('title', 'Mis mascotas | VetCare')

@section('content')

<section class="encabezado-pagina">
    <span>MI ESPACIO VETCARE</span>
    <h2>Mis mascotas</h2>
    <p>Acá podés consultar y gestionar la información de tus mascotas.</p>
</section>

<section class="seccion-formulario">

    <div style="text-align: center; margin-bottom: 30px;">
        <a href="{{ route('mascotas.create') }}" class="boton-principal">
            + Agregar mascota
        </a>
    </div>

    @if (session('success'))
        <div class="mensaje-exito">
            {{ session('success') }}
        </div>
    @endif

    @if ($mascotas->isEmpty())

        <div class="mensaje-vacio">
            <h3>Todavía no registraste mascotas</h3>
            <p>Cuando agregues una mascota, aparecerá en esta sección.</p>
        </div>

    @else

        <div class="tarjetas-servicios">

            @foreach ($mascotas as $mascota)

                <article class="tarjeta">
                    <h3>{{ $mascota->nombre }}</h3>

                    <p><strong>Especie:</strong> {{ $mascota->especie }}</p>
                    <p><strong>Raza:</strong> {{ $mascota->raza ?? 'No especificada' }}</p>
                    <p><strong>Sexo:</strong> {{ $mascota->sexo ?? 'No especificado' }}</p>
                    <p><strong>Peso:</strong> {{ $mascota->peso ? $mascota->peso . ' kg' : 'No registrado' }}</p>

                    <a href="{{ route('mascotas.edit', $mascota->id) }}"
                       class="boton-secundario">
                        Editar
                    </a>

                    <form action="{{ route('mascotas.destroy', $mascota->id) }}"
                          method="POST"
                          onsubmit="return confirm('¿Estás seguro de que querés eliminar esta mascota?');">

                        @csrf
                        @method('DELETE')

                        <button type="submit" class="boton-principal">
                            Eliminar
                        </button>
                    </form>
                </article>

            @endforeach

        </div>

        <div class="paginacion">
            {{ $mascotas->links() }}
        </div>

    @endif

</section>

@endsection
