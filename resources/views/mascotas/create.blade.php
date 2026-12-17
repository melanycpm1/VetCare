@extends('layouts.app')

@section('title', 'Registrar mascota | VetCare')

@section('content')

<section class="encabezado-pagina">
    <span>MI ESPACIO VETCARE</span>
    <h2>Registrar una mascota</h2>
    <p>Completá los datos para agregar una mascota a tu perfil.</p>
</section>

<section class="seccion-formulario">

    <form class="formulario"
          action="{{ route('mascotas.store') }}"
          method="POST">

        @csrf

        <div class="campo">
            <label for="nombre">Nombre de la mascota</label>
            <input type="text"
                   id="nombre"
                   name="nombre"
                   value="{{ old('nombre') }}"
                   placeholder="Ej. Luna"
                   required>
        </div>

        <div class="campo">
            <label for="especie">Especie</label>
            <select id="especie" name="especie" required>
                <option value="">Seleccioná una especie</option>
                <option value="Perro" {{ old('especie') == 'Perro' ? 'selected' : '' }}>Perro</option>
                <option value="Gato" {{ old('especie') == 'Gato' ? 'selected' : '' }}>Gato</option>
            </select>
        </div>

        <div class="campo">
            <label for="raza">Raza</label>
            <input type="text"
                   id="raza"
                   name="raza"
                   value="{{ old('raza') }}"
                   placeholder="Ej. Labrador">
        </div>

        <div class="campo">
            <label for="sexo">Sexo</label>
            <select id="sexo" name="sexo">
                <option value="">Seleccioná una opción</option>
                <option value="Macho" {{ old('sexo') == 'Macho' ? 'selected' : '' }}>Macho</option>
                <option value="Hembra" {{ old('sexo') == 'Hembra' ? 'selected' : '' }}>Hembra</option>
            </select>
        </div>

        <div class="campo">
            <label for="fecha_nacimiento">Fecha de nacimiento</label>
            <input type="date"
                   id="fecha_nacimiento"
                   name="fecha_nacimiento"
                   value="{{ old('fecha_nacimiento') }}">
        </div>

        <div class="campo">
            <label for="peso">Peso (kg)</label>
            <input type="number"
                   id="peso"
                   name="peso"
                   step="0.01"
                   min="0"
                   value="{{ old('peso') }}"
                   placeholder="Ej. 5.50">
        </div>

        <div class="campo campo-completo">
            <label for="observaciones">Observaciones</label>
            <textarea id="observaciones"
                      name="observaciones"
                      rows="4"
                      placeholder="Información adicional sobre tu mascota">{{ old('observaciones') }}</textarea>
        </div>

        @if ($errors->any())
            <div class="errores-formulario campo-completo">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <button type="submit" class="boton-principal">
            Guardar mascota
        </button>

        <a href="{{ route('mascotas.index') }}" class="boton-secundario">
            Volver a mis mascotas
        </a>

    </form>

</section>

@endsection