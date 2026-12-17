
@extends('layouts.app')

@section('title', 'Mis turnos | VetCare')

@section('content')

<section class="encabezado-pagina">
    <span>MI ESPACIO VETCARE</span>
    <h2>Mis turnos</h2>
    <p>Acá podés consultar las solicitudes de atención de tus mascotas.</p>
</section>

<section class="seccion-formulario">

    <div style="text-align: center; margin-bottom: 30px;">
        <a href="{{ route('turnos.create') }}" class="boton-principal">
            + Solicitar un turno
        </a>
    </div>

    @if (session('success'))
        <div class="mensaje-exito">
            {{ session('success') }}
        </div>
    @endif

    @if ($turnos->isEmpty())

        <div class="mensaje-vacio">
            <h3>Todavía no tenés turnos solicitados</h3>
            <p>Cuando solicites un turno, aparecerá en esta sección.</p>
        </div>

    @else

        <div class="tarjetas-servicios">

            @foreach ($turnos as $turno)

                <article class="tarjeta">

                    <h3>{{ $turno->mascota->nombre }}</h3>

                    <p>
                        <strong>Fecha:</strong>
                        {{ $turno->fecha->format('d/m/Y') }}
                    </p>

                    <p>
                        <strong>Hora:</strong>
                        {{ substr($turno->hora, 0, 5) }}
                    </p>

                    <p>
                        <strong>Motivo:</strong>
                        {{ $turno->motivo ?? 'No especificado' }}
                    </p>

                    <p>
                        <strong>Estado:</strong>
                        {{ $turno->estado }}
                    </p>

                    @if ($turno->estado === 'Pendiente')

                        <form action="{{ route('turnos.destroy', $turno->id) }}"
                              method="POST"
                              onsubmit="return confirm('¿Estás seguro de que querés cancelar este turno?');">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="boton-principal">
                                Cancelar turno
                            </button>

                        </form>

                    @endif

                </article>

            @endforeach

        </div>

        <div class="paginacion">
            {{ $turnos->links() }}
        </div>

    @endif

</section>

@endsection
