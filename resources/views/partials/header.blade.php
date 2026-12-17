<header>
    <div class="contenedor-header">

        <div class="marca">
            <h1>VetCare</h1>
            <p>Cuidamos a quienes más querés.</p>
        </div>

        <nav>
            <a href="{{ route('inicio') }}">Inicio</a>
            <a href="{{ route('nosotros') }}">Nosotros</a>
            <a href="{{ route('servicios') }}">Servicios</a>
            <a href="{{ route('turnos') }}">Turnos</a>
            <a href="{{ route('contacto') }}">Contacto</a>
        </nav>

        <div class="accesos-usuario">

            @auth
                <span>Hola, {{ Auth::user()->name }}</span>
                @if (Auth::user()->rol === 'cliente')
                    <a href="{{ route('mascotas.index') }}">Mis mascotas</a>
                @endif
                @if (Auth::user()->rol === 'cliente')
                    <a href="{{ route('turnos.index') }}">Mis turnos</a>
                @endif
                @if (in_array(Auth::user()->rol, ['veterinario', 'administrador']))
                    <a href="{{ route('historias.index') }}">Historias clínicas</a>
                @endif
                @if (in_array(Auth::user()->rol, ['veterinario', 'administrador']))
                    <a href="{{ route('turnos.gestion') }}">Gestión de turnos</a>
                @endif
                @if (Auth::user()->rol === 'administrador')
                    <a href="{{ route('usuarios.index') }}">Gestión de usuarios</a>
                @endif
                <a href="{{ route('mensajes-contacto.index') }}">
                    Mensajes de contacto
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="boton-registro">
                        Cerrar sesión
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}">Iniciar sesión</a>

                <a href="{{ route('registro') }}" class="boton-registro">
                    Registrarse
                </a>
            @endauth

        </div>

    </div>
</header>