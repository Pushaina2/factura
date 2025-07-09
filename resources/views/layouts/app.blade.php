<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Parqueadero San Marcos')</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    {{-- Estilos para login pantalla completa --}}
    @guest
    <style>
        body, html {
            height: 100%;
            margin: 0;
            padding: 0;
            background-color: #f8f9fa;
        }
        main.container {
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>
    @endguest
</head>
<body>

    {{-- Navbar solo para usuarios autenticados --}}
    @auth
    <header class="bg-dark text-white">
        <nav class="navbar navbar-expand-lg navbar-dark container">
            <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">
                <i class="bi bi-car-front-fill me-2"></i> Parqueadero San Marcos
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse justify-content-end" id="navMenu">
                <ul class="navbar-nav">
                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}" class="nav-link">
                            <i class="bi bi-house-door-fill me-1"></i> Inicio
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('clientes.index') }}" class="nav-link">
                            <i class="bi bi-people-fill me-1"></i> Clientes
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('vehiculos.index') }}" class="nav-link">
                            <i class="bi bi-car-front me-1"></i> Vehículos
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('facturas.index') }}" class="nav-link">
                            <i class="bi bi-receipt me-1"></i> Facturas
                        </a>
                    </li>
                    <li class="nav-item">
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button class="nav-link btn btn-link text-white" type="submit">
                                <i class="bi bi-box-arrow-right me-1"></i> Salir
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </nav>
    </header>
    @endauth

    {{-- Contenido --}}
    <main class="container my-5">
        @yield('content')
    </main>

    {{-- Footer solo para usuarios autenticados --}}
    @auth
    <footer class="bg-light text-center py-3 border-top">
        <small>
            &copy; {{ date('Y') }} Parqueadero San Marcos. Todos los derechos reservados.<br>
            Desarrollado por <strong>Pushaina</strong>.
        </small>
    </footer>
    @endauth

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>
</html>
