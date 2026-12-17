
@extends('layouts.app')

@section('title', 'Servicios | VetCare')

@section('content')

<section class="encabezado-pagina">
    <span>¿CÓMO PODEMOS AYUDARTE?</span>
    <h2>Servicios para cuidar su salud</h2>
    <p>
        Ofrecemos atención veterinaria para acompañar
        a tu mascota en cada etapa de su vida.
    </p>
</section>

<section class="lista-servicios">

    <article class="servicio-detalle">
        <div class="servicio-icono">♡</div>
        <h3>Consultas veterinarias</h3>
        <p>
            Evaluación general de la salud de tu mascota,
            diagnóstico y orientación profesional.
        </p>
    </article>

    <article class="servicio-detalle">
        <div class="servicio-icono">✚</div>
        <h3>Vacunación</h3>
        <p>
            Aplicación de vacunas y seguimiento del
            calendario de vacunación.
        </p>
    </article>

    <article class="servicio-detalle">
        <div class="servicio-icono">♥</div>
        <h3>Controles de salud</h3>
        <p>
            Controles periódicos para prevenir enfermedades
            y cuidar el bienestar de tu mascota.
        </p>
    </article>

    <article class="servicio-detalle">
        <div class="servicio-icono">✿</div>
        <h3>Desparasitación</h3>
        <p>
            Prevención y tratamiento de parásitos internos
            y externos.
        </p>
    </article>

    <article class="servicio-detalle">
        <div class="servicio-icono">✚</div>
        <h3>Atención de urgencias</h3>
        <p>
            Atención ante situaciones que requieren
            evaluación veterinaria inmediata.
        </p>
    </article>

    <article class="servicio-detalle">
        <div class="servicio-icono">♡</div>
        <h3>Orientación nutricional</h3>
        <p>
            Recomendaciones sobre alimentación según
            las necesidades de cada mascota.
        </p>
    </article>

</section>

<section class="sobre-vetcare">
    <h2>La salud de tu mascota es lo más importante</h2>
    <p>
        Estamos para acompañarte y brindarle el cuidado
        que necesita.
    </p>

    <a href="{{ route('turnos') }}" class="boton-principal">
        Solicitar un turno
    </a>
</section>

@endsection
