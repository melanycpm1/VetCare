
@extends('layouts.app')

@section('title', 'Turnos | VetCare')

@section('content')

<section class="encabezado-pagina">
    <span>ESTAMOS PARA AYUDARTE</span>
    <h2>Solicitá un turno</h2>
    <p>
        Completá el siguiente formulario para solicitar
        una consulta para tu mascota.
    </p>
</section>

<section class="seccion-formulario">

    <form class="formulario">

        <div class="campo">
            <label for="nombre">Nombre y apellido</label>
            <input type="text" id="nombre" name="nombre"
                placeholder="Ingresá tu nombre">
        </div>

        <div class="campo">
            <label for="email">Correo electrónico</label>
            <input type="email" id="email" name="email"
                placeholder="ejemplo@correo.com">
        </div>

        <div class="campo">
            <label for="telefono">Teléfono</label>
            <input type="tel" id="telefono" name="telefono"
                placeholder="Ingresá tu teléfono">
        </div>

        <div class="campo">
            <label for="mascota">Nombre de tu mascota</label>
            <input type="text" id="mascota" name="mascota"
                placeholder="Nombre de tu mascota">
        </div>

        <div class="campo">
            <label for="tipo">Tipo de mascota</label>
            <select id="tipo" name="tipo">
                <option value="">Seleccioná una opción</option>
                <option value="perro">Perro</option>
                <option value="gato">Gato</option>
            </select>
        </div>

        <div class="campo">
            <label for="fecha">Fecha solicitada</label>
            <input type="date" id="fecha" name="fecha">
        </div>

        <div class="campo campo-completo">
            <label for="motivo">Motivo de la consulta</label>
            <textarea id="motivo" name="motivo"
                placeholder="Contanos brevemente qué necesita tu mascota"></textarea>
        </div>

        <button type="button" class="boton-principal">
            Solicitar turno
        </button>

    </form>

</section>

@endsection
