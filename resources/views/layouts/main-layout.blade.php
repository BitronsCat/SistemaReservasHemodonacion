<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- Token de seguridad de Laravel. Podemos enviar formularios de forma segura --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('page-title', 'Centro de Hemodonación')</title>
    <meta name="description"
        content="@yield('page-description', 'Centro de donación de sangre. Reserva tu cita y ayuda a salvar vidas.')">

    {{-- Una vez descargado BootStrap en nuestro proyecto, ya podemos utilizar sus estilos --}}
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])

    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>

<body>
    {{-- HEADER --}}
    <header>
        <h1>Centro de Hemodonación</h1>
        <div class="nav-container">
            <nav class="nav-menu">
                <ul>
                    {{--@foreach ($paginas as $pagina => $enlace)
                    @if (request()->routeIs($enlace))
                    <a href="{{ route($enlace) }}">
                        <li><b>{{ $pagina }}</b></li>
                    </a>
                    @else
                    <a href="{{ route($enlace) }}">
                        <li>{{ $pagina }}</li>
                    </a>
                    @endif
                    @endforeach--}}
                    <a href="{{ route('inicio') }}">
                        <li><b>Inicio</b></li>
                    </a>
                    <!-- TODO: Añadir el resto de links -->
                    <a href="{{ route('requisitos') }}">
                        <li><b>¿Quién puede donar?</b></li>
                    </a>
                    <a href="{{ route('quienes-somos') }}">
                        <li><b>Contacto</b></li>
                    </a>
                    {{-- EXCLUSIVO USUARIOS REGISTRADOS --}}
                    <a href="{{ route('reservas.create') }}">
                        <li><b>Reservar cita</b></li>
                    </a>
                    <a href="{{ route('reservas.index') }}">
                        <li><b>Mis reservas</b></li>
                    </a>
                    {{-- EXCLUSIVO ADMINISTRADORES --}}
                    <a href="{{-- route('inicio') --}}">
                        <li><b>Panel de administración - WIP (falta url)</b></li>
                    </a>
                </ul>
            </nav>
        </div>
    </header>
    {{-- Contenido general --}}
    <main>
        @yield('content')
    </main>
    {{-- FOOTER --}}
    <footer>
        <div class="container py-3">
            {{-- Copyright --}}
            <div class="text-center">
                <p class="text-black-50 small mb-0">
                    &copy; {{ date('Y') }} Centro de Hemodonaciones · Todos los derechos reservados.
                </p>
            </div>
        </div>
    </footer>
</body>

</html>