
@extends('layouts.app')

@section('title', 'Historias clínicas | VetCare')

@section('content')

<section class="encabezado-pagina">
    <span>GESTIÓN VETERINARIA</span>
    <h2>Historias clínicas</h2>
    <p>Consultá los registros médicos de las mascotas atendidas en VetCare.</p>
</section>

<section class="seccion-formulario">

    <div style="text-align: center; margin-bottom: 30px;">
        <a href="{{ route('historias.create') }}" class="boton-principal">
            + Registrar historia clínica
        </a>
    </div>

    @if (session('success'))
        <div class="mensaje-exito">
            {{ session('success') }}
        </div>
    @endif

    @if ($historias->isEmpty())

        <div class="mensaje-vacio">
            <h3>Todavía no hay historias clínicas</h3>
            <p>Los registros de las consultas aparecerán en esta sección.</p>
        </div>

    @else

        <div class="tarjetas-servicios">

            @foreach ($historias as $historia)

                <article class="tarjeta">

                    <h3>{{ $historia->mascota->nombre }}</h3>

                    <p>
                        <strong>Fecha:</strong>
                        {{ $historia->fecha->format('d/m/Y') }}
                    </p>

                    <p>
                        <strong>Motivo:</strong>
                        {{ $historia->motivo }}
                    </p>

                    <p>
                        <strong>Diagnóstico:</strong>
                        {{ $historia->diagnostico ?? 'Sin registrar' }}
                    </p>

                    <p>
                        <strong>Tratamiento:</strong>
                        {{ $historia->tratamiento ?? 'Sin registrar' }}
                    </p>

                    <p>
                        <strong>Veterinario:</strong>
                        {{ $historia->veterinario->name ?? 'No asignado' }}
                    </p>

                    <a href="{{ route('historias.edit', $historia->id) }}" class="boton-principal">
                        Editar historia
                    </a>

                    <form action="{{ route('historias.destroy', $historia->id) }}" method="POST"
                        onsubmit="return confirm('¿Estás seguro de que querés eliminar esta historia clínica?');">

                        @csrf
                        @method('DELETE')

                        <button type="submit" class="boton-secundario">
                            Eliminar historia
                        </button>

                    </form>

                </article>

            @endforeach

        </div>

        <div class="paginacion">
            {{ $historias->links() }}
        </div>

    @endif

</section>

@endsection
