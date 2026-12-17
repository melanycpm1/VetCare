
@extends('layouts.app')

@section('title', 'Inicio | VetCare')

@section('content')

<section class="portada">
    <div class="portada-contenido">
        <span class="etiqueta">CLÍNICA VETERINARIA</span>

        <h2>Su bienestar es nuestra prioridad</h2>

        <p>
            En VetCare cuidamos la salud de tus mascotas
            con atención profesional, compromiso y cariño.
        </p>

        <a href="{{ route('turnos') }}" class="boton-principal">
            Solicitar un turno
        </a>
    </div>
</section>

<section class="servicios-destacados">
    <div class="titulo-seccion">
        <span>NUESTROS SERVICIOS</span>
        <h2>Cuidamos de ellos en cada etapa</h2>
        <p>
            Ofrecemos diferentes servicios para acompañar
            la salud y el bienestar de tu mascota.
        </p>
    </div>

    <div class="tarjetas-servicios">

        <article class="tarjeta">
            <div class="icono">♡</div>
            <h3>Consultas veterinarias</h3>
            <p>
                Atención profesional para controlar
                la salud de tu mascota.
            </p>
        </article>

        <article class="tarjeta">
            <div class="icono">✚</div>
            <h3>Vacunación</h3>
            <p>
                Prevención y cuidado mediante
                los controles correspondientes.
            </p>
        </article>

        <article class="tarjeta">
            <div class="icono">♥</div>
            <h3>Controles de salud</h3>
            <p>
                Seguimiento del bienestar de perros y gatos.
            </p>
        </article>

    </div>

    <a href="{{ route('servicios') }}" class="boton-secundario">
        Conocer todos los servicios
    </a>
</section>

<section class="sobre-vetcare">
    <h2>¿Por qué elegir VetCare?</h2>

    <p>
        Porque entendemos que tu mascota es parte de tu familia.
        Nuestro compromiso es brindar una atención responsable,
        cercana y dedicada.
    </p>

    <a href="{{ route('nosotros') }}" class="boton-principal">
        Conocé nuestra clínica
    </a>
</section>

@endsection
