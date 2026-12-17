
@extends('layouts.app')

@section('title', 'Nosotros | VetCare')

@section('content')

<section class="encabezado-pagina">
    <span>CONOCÉ VETCARE</span>
    <h2>Una clínica que cuida con compromiso y cariño</h2>
    <p>
        Trabajamos para acompañar a las mascotas y sus familias
        con atención veterinaria responsable y cercana.
    </p>
</section>

<section class="contenido-nosotros">

    <div class="bloque-nosotros">
        <h2>Quiénes somos</h2>
        <p>
            VetCare es una clínica veterinaria dedicada a brindar
            atención y cuidado integral para perros y gatos.
            Buscamos ofrecer un espacio de confianza donde cada
            mascota reciba la atención que necesita.
        </p>
    </div>

    <div class="bloque-nosotros">
        <h2>Nuestra misión</h2>
        <p>
            Promover la salud y el bienestar animal mediante
            una atención profesional, responsable y comprometida
            con cada paciente.
        </p>
    </div>

    <div class="bloque-nosotros">
        <h2>Nuestra visión</h2>
        <p>
            Ser una clínica veterinaria reconocida por la calidad
            de su atención, la confianza de las familias y el
            compromiso con el cuidado animal.
        </p>
    </div>

</section>

<section class="valores">
    <h2>Nuestros valores</h2>

    <div class="tarjetas-valores">
        <article class="tarjeta">
            <h3>Compromiso</h3>
            <p>Nos dedicamos al cuidado responsable de cada mascota.</p>
        </article>

        <article class="tarjeta">
            <h3>Respeto</h3>
            <p>Valoramos la vida y el bienestar de todos los animales.</p>
        </article>

        <article class="tarjeta">
            <h3>Confianza</h3>
            <p>Buscamos construir vínculos cercanos con las familias.</p>
        </article>
    </div>
</section>

@endsection
