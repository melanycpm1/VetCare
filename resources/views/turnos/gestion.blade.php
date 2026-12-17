
@extends('layouts.app')

@section('title', 'Gestión de turnos | VetCare')

@section('content')

<section class="encabezado-pagina">
    <span>GESTIÓN VETERINARIA</span>
    <h2>Gestión de turnos</h2>
    <p>Consultá y administrá las solicitudes de turnos de VetCare.</p>
</section>

<section class="seccion-formulario">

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

    @if ($turnos->isEmpty())

        <div class="mensaje-vacio">
            <h3>Todavía no hay turnos registrados</h3>
            <p>Las solicitudes de los clientes aparecerán en esta sección.</p>
        </div>

    @else

        <div class="tarjetas-servicios">

            @foreach ($turnos as $turno)

                <article class="tarjeta">

                    <h3>{{ $turno->mascota->nombre }}</h3>

                    <p>
                        <strong>Cliente:</strong>
                        {{ $turno->usuario->name }}
                    </p>

                    <p>
                        <strong>Fecha:</strong>
                        {{ $turno->fecha->format('d/m/Y') }}
                    </p>

                    <p>
                        <strong>Hora:</strong>
                        {{ $turno->hora }}
                    </p>

                    <p>
                        <strong>Motivo:</strong>
                        {{ $turno->motivo ?? 'Sin especificar' }}
                    </p>

                    <p>
                        <strong>Estado:</strong>
                        {{ $turno->estado }}
                    </p>

                    <form action="{{ route('turnos.actualizarEstado', $turno->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="campo campo-completo">
                            <label for="estado_{{ $turno->id }}">
                                Cambiar estado
                            </label>

                            <select name="estado" id="estado_{{ $turno->id }}" required>
                                <option value="Pendiente" {{ $turno->estado === 'Pendiente' ? 'selected' : '' }}>
                                    Pendiente
                                </option>

                                <option value="Aceptado" {{ $turno->estado === 'Aceptado' ? 'selected' : '' }}>
                                    Aceptado
                                </option>

                                <option value="Rechazado" {{ $turno->estado === 'Rechazado' ? 'selected' : '' }}>
                                    Rechazado
                                </option>

                                <option value="Atendido" {{ $turno->estado === 'Atendido' ? 'selected' : '' }}>
                                    Atendido
                                </option>
                            </select>
                        </div>

                        <button type="submit" class="boton-principal">
                            Actualizar estado
                        </button>
                    </form>

                </article>

            @endforeach

        </div>

        <div class="paginacion">
            {{ $turnos->links() }}
        </div>

    @endif

</section>

@endsection
