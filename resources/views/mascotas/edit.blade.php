@extends('layouts.app')

@section('title', 'Editar mascota | VetCare')

@section('content')

<section class="encabezado-pagina">
    <span>MI ESPACIO VETCARE</span>
    <h2>Editar mascota</h2>
    <p>Modificá los datos de {{ $mascota->nombre }}.</p>
</section>

<section class="seccion-formulario">

    <form class="formulario"
          action="{{ route('mascotas.update', $mascota->id) }}"
          method="POST">

        @csrf
        @method('PUT')

        <div class="campo">
            <label for="nombre">Nombre de la mascota</label>
            <input type="text"
                   id="nombre"
                   name="nombre"
                   value="{{ old('nombre', $mascota->nombre) }}"
                   required>
        </div>

        <div class="campo">
            <label for="especie">Especie</label>
            <select id="especie" name="especie" required>
                <option value="Perro" {{ old('especie', $mascota->especie) == 'Perro' ? 'selected' : '' }}>Perro</option>
                <option value="Gato" {{ old('especie', $mascota->especie) == 'Gato' ? 'selected' : '' }}>Gato</option>
            </select>
        </div>

        <div class="campo">
            <label for="raza">Raza</label>
            <input type="text"
                   id="raza"
                   name="raza"
                   value="{{ old('raza', $mascota->raza) }}">
        </div>

        <div class="campo">
            <label for="sexo">Sexo</label>
            <select id="sexo" name="sexo">
                <option value="">Seleccioná una opción</option>
                <option value="Macho" {{ old('sexo', $mascota->sexo) == 'Macho' ? 'selected' : '' }}>Macho</option>
                <option value="Hembra" {{ old('sexo', $mascota->sexo) == 'Hembra' ? 'selected' : '' }}>Hembra</option>
            </select>
        </div>

        <div class="campo">
            <label for="fecha_nacimiento">Fecha de nacimiento</label>
            <input type="date"
                   id="fecha_nacimiento"
                   name="fecha_nacimiento"
                   value="{{ old('fecha_nacimiento', $mascota->fecha_nacimiento?->format('Y-m-d')) }}">
        </div>

        <div class="campo">
            <label for="peso">Peso (kg)</label>
            <input type="number"
                   id="peso"
                   name="peso"
                   step="0.01"
                   min="0"
                   value="{{ old('peso', $mascota->peso) }}">
        </div>

        <div class="campo campo-completo">
            <label for="observaciones">Observaciones</label>
            <textarea id="observaciones"
                      name="observaciones"
                      rows="4">{{ old('observaciones', $mascota->observaciones) }}</textarea>
        </div>

        @if ($errors->any())
            <div class="errores-formulario campo-completo">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <button type="submit" class="boton-principal">
            Guardar cambios
        </button>

        <a href="{{ route('mascotas.index') }}" class="boton-secundario">
            Cancelar
        </a>

    </form>

</section>

@endsection