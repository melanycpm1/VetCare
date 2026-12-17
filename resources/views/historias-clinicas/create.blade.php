
@extends('layouts.app')

@section('title', 'Registrar historia clínica | VetCare')

@section('content')

<section class="encabezado-pagina">
    <span>GESTIÓN VETERINARIA</span>
    <h2>Registrar historia clínica</h2>
    <p>Completá los datos de la consulta veterinaria.</p>
</section>

<section class="seccion-formulario">

    <form class="formulario" action="{{ route('historias.store') }}" method="POST">
        @csrf

        <div class="campo campo-completo">
            <label for="mascota_id">Mascota</label>
            <select id="mascota_id" name="mascota_id" required>
                <option value="">Seleccioná una mascota</option>

                @foreach ($mascotas as $mascota)
                    <option value="{{ $mascota->id }}"
                        {{ old('mascota_id') == $mascota->id ? 'selected' : '' }}>
                        {{ $mascota->nombre }} ({{ $mascota->especie }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="campo campo-completo">
            <label for="fecha">Fecha de consulta</label>
            <input type="date" id="fecha" name="fecha"
                value="{{ old('fecha', date('Y-m-d')) }}" required>
        </div>

        <div class="campo campo-completo">
            <label for="motivo">Motivo de consulta</label>
            <input type="text" id="motivo" name="motivo"
                value="{{ old('motivo') }}"
                placeholder="Ejemplo: Control general" required>
        </div>

        <div class="campo campo-completo">
            <label for="diagnostico">Diagnóstico</label>
            <textarea id="diagnostico" name="diagnostico" rows="4"
                placeholder="Ingresá el diagnóstico">{{ old('diagnostico') }}</textarea>
        </div>

        <div class="campo campo-completo">
            <label for="tratamiento">Tratamiento</label>
            <textarea id="tratamiento" name="tratamiento" rows="4"
                placeholder="Describí el tratamiento indicado">{{ old('tratamiento') }}</textarea>
        </div>

        <div class="campo campo-completo">
            <label for="observaciones">Observaciones</label>
            <textarea id="observaciones" name="observaciones" rows="4"
                placeholder="Agregá otras observaciones">{{ old('observaciones') }}</textarea>
        </div>

        @if ($errors->any())
            <div class="errores-formulario">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <button type="submit" class="boton-principal">
            Guardar historia clínica
        </button>

        <a href="{{ route('historias.index') }}" class="boton-secundario">
            Cancelar
        </a>

    </form>

</section>

@endsection
