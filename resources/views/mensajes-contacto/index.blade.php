
@extends('layouts.app')

@section('title', 'Mensajes de contacto | VetCare')

@section('content')

<section class="encabezado-pagina">
    <span>ADMINISTRACIÓN</span>
    <h2>Mensajes de contacto</h2>
    <p>Consultá y administrá las consultas enviadas por los usuarios.</p>
</section>

<section class="seccion-formulario">

    @if (session('success'))
        <div class="mensaje-exito">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mensaje-error">
            {{ $errors->first() }}
        </div>
    @endif

    @if ($mensajes->isEmpty())

        <div class="mensaje-vacio">
            <h3>Todavía no hay mensajes recibidos</h3>
            <p>Los mensajes enviados desde el formulario de contacto aparecerán acá.</p>
        </div>

    @else

        <div class="tarjetas-servicios">

            @foreach ($mensajes as $mensaje)

                <article class="tarjeta">

                    <h3>{{ $mensaje['asunto'] }}</h3>

                    <p>
                        <strong>Nombre:</strong>
                        {{ $mensaje['nombre'] }}
                    </p>

                    <p>
                        <strong>Correo electrónico:</strong>
                        {{ $mensaje['email'] }}
                    </p>

                    <p>
                        <strong>Fecha de envío:</strong>
                        {{ \Carbon\Carbon::parse($mensaje['created_at'])->format('d/m/Y H:i') }}
                    </p>

                    <div>
                        <strong>Mensaje:</strong>
                        <p>{{ $mensaje['mensaje'] }}</p>
                    </div>

                    <div class="acciones-tarjeta">

                        <a href="{{ route('mensajes-contacto.edit', $mensaje['id']) }}"
                           class="boton-secundario">
                            Editar
                        </a>

                        <form action="{{ route('mensajes-contacto.destroy', $mensaje['id']) }}"
                              method="POST"
                              onsubmit="return confirm('¿Estás seguro de que querés eliminar este mensaje?')">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="boton-peligro">
                                Eliminar
                            </button>

                        </form>

                    </div>

                </article>

            @endforeach

        </div>

        <div class="paginacion">
            {{ $mensajes->links() }}
        </div>

    @endif

</section>

@endsection
