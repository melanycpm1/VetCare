
@extends('layouts.app')

@section('title', 'Gestión de usuarios | VetCare')

@section('content')

<section class="encabezado-pagina">
    <span>ADMINISTRACIÓN</span>
    <h2>Gestión de usuarios</h2>
    <p>Consultá y administrá los usuarios registrados en VetCare.</p>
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

    {{-- Buscador --}}
    <form action="{{ route('usuarios.index') }}" method="GET">

        <label for="buscar">Buscar usuario:</label>

        <input
            type="text"
            name="buscar"
            id="buscar"
            value="{{ $busqueda }}"
            placeholder="Nombre, correo electrónico o rol..."
        >

        <button type="submit" class="boton-principal">
            Buscar
        </button>

        <a href="{{ route('usuarios.index') }}">
            Limpiar búsqueda
        </a>

    </form>

    <br>

    @if ($usuarios->isEmpty())

        <div class="mensaje-vacio">
            <h3>No se encontraron usuarios</h3>
            <p>Probá con otro nombre, correo electrónico o rol.</p>
        </div>

    @else

        {{-- Tabla de usuarios --}}
        <div style="overflow-x: auto;">

            <table>
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Correo electrónico</th>
                        <th>Teléfono</th>
                        <th>Rol</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach ($usuarios as $usuario)

                        <tr>
                            <td>{{ $usuario->name }}</td>

                            <td>{{ $usuario->email }}</td>

                            <td>
                                {{ $usuario->telefono ?? 'No registrado' }}
                            </td>

                            <td>
                                {{ ucfirst($usuario->rol) }}
                            </td>

                            <td>
                                <form
                                    action="{{ route('usuarios.actualizarRol', $usuario->id) }}"
                                    method="POST"
                                >
                                    @csrf
                                    @method('PUT')

                                    <select name="rol" required>
                                        <option value="cliente"
                                            {{ $usuario->rol === 'cliente' ? 'selected' : '' }}>
                                            Cliente
                                        </option>

                                        <option value="veterinario"
                                            {{ $usuario->rol === 'veterinario' ? 'selected' : '' }}>
                                            Veterinario
                                        </option>

                                        <option value="administrador"
                                            {{ $usuario->rol === 'administrador' ? 'selected' : '' }}>
                                            Administrador
                                        </option>
                                    </select>

                                    <button type="submit" class="boton-principal">
                                        Actualizar rol
                                    </button>
                                </form>
                            </td>
                        </tr>

                    @endforeach
                </tbody>
            </table>

        </div>

        {{-- Paginación --}}
        <div class="paginacion">
            {{ $usuarios->links() }}
        </div>

    @endif

</section>

@endsection
