
@extends('layouts.app')

@section('title', 'Solicitar turno | VetCare')

@section('content')

<section class="encabezado-pagina">
    <span>MI ESPACIO VETCARE</span>
    <h2>Solicitar un turno</h2>
    <p>Completá los datos para solicitar una consulta veterinaria.</p>
</section>

<section class="seccion-formulario">

    <form class="formulario"
          action="{{ route('turnos.store') }}"
          method="POST">

        @csrf

        <div class="campo campo-completo">
            <label for="mascota_id">Mascota</label>

            <select id="mascota_id" name="mascota_id" required>
                <option value="">Seleccioná tu mascota</option>

                @foreach ($mascotas as $mascota)
                    <option value="{{ $mascota->id }}"
                        {{ old('mascota_id') == $mascota->id ? 'selected' : '' }}>
                        {{ $mascota->nombre }}
                    </option>
                @endforeach
            </select>

            @error('mascota_id')
                <p class="mensaje-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="campo">
            <label for="fecha">Fecha</label>

            <input type="date"
                   id="fecha"
                   name="fecha"
                   value="{{ old('fecha') }}"
                   min="{{ date('Y-m-d') }}"
                   required>

            @error('fecha')
                <p class="mensaje-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="campo">
            <label for="hora">Hora</label>

            <input type="time"
                   id="hora"
                   name="hora"
                   value="{{ old('hora') }}"
                   required>

            @error('hora')
                <p class="mensaje-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="campo campo-completo">
            <label for="motivo">Motivo de la consulta</label>

            <textarea id="motivo"
                      name="motivo"
                      rows="4"
                      placeholder="Contanos brevemente qué necesita tu mascota">{{ old('motivo') }}</textarea>

            @error('motivo')
                <p class="mensaje-error">{{ $message }}</p>
            @enderror
        </div>

        @if ($errors->has('turno'))
            <div class="errores-formulario">
                @error('turno')
                    <p>{{ $message }}</p>
                @enderror
            </div>
        @endif

        <button type="submit" class="boton-principal">
            Solicitar turno
        </button>

        <a href="{{ route('turnos.index') }}" class="boton-secundario">
            Cancelar
        </a>

    </form>

</section>

@endsection
