<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bienvenido al Sistema de Parqueadero San Marcos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            text-align: center;
            padding: 2rem;
        }
        .hero h1 {
            font-weight: bold;
            font-size: 2.8rem;
        }
        .hero p {
            font-size: 1.2rem;
            color: #6c757d;
        }
        .btn-custom {
            margin-top: 1rem;
        }
        footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            text-align: center;
            padding: 1rem;
            font-size: 0.9rem;
            background-color: #e9ecef;
        }
    </style>
</head>
<body>
    <div class="hero">
        <h1>Bienvenido al Sistema de Parqueadero San Marcos</h1>
        <p class="mb-4">Administra vehículos y controla el acceso de forma eficaz</p>

        @auth
            <p class="mb-3">Hola, {{ Auth::user()->name }} ({{ Auth::user()->rol }})</p>
            @if (Auth::user()->rol === 'admin')
                <a href="{{ route('vehiculos.index') }}" class="btn btn-primary btn-lg btn-custom">
                    Panel de Administración
                </a>
            @elseif (Auth::user()->rol === 'operador')
                <a href="{{ route('vehiculos.create') }}" class="btn btn-success btn-lg btn-custom">
                    Registrar Vehículo
                </a>
            @endif

            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf
                <button type="submit" class="btn btn-outline-secondary">Cerrar sesión</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="btn btn-outline-primary btn-lg me-2 btn-custom">Iniciar Sesión</a>
            <a href="{{ route('register') }}" class="btn btn-outline-success btn-lg btn-custom">Registrarse</a>
        @endauth
    </div>

    <footer>
        Desarrollado por <strong>Pushaina</strong> &copy; {{ date('Y') }}
    </footer>
</body>
</html>

