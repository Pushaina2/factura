@extends('layouts.app')

@section('title', 'Panel Parqueadero San Marcos')

@section('content')
<style>
    body {
        background-color: #f5f8fa;
    }

    .dashboard-container {
        padding: 2rem 0;
    }

    .dashboard-header {
        text-align: center;
        margin-bottom: 2rem;
        animation: fadeIn 1s ease-out;
    }

    .card {
        border: none;
        border-radius: 1rem;
        box-shadow: 0 0.75rem 1.5rem rgba(0, 0, 0, 0.1);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 1rem 2rem rgba(0, 0, 0, 0.15);
    }

    .card-title {
        font-size: 1.2rem;
        font-weight: 600;
    }

    .card-text {
        font-size: 2rem;
        font-weight: bold;
    }

    .quick-links h4 {
        margin-top: 3rem;
        margin-bottom: 1rem;
        font-weight: 600;
    }

    .quick-links a {
        transition: all 0.3s ease;
    }

    .quick-links a:hover {
        transform: scale(1.05);
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="container dashboard-container">
    <div class="dashboard-header">
        <h2 class="fw-bold">Bienvenido, {{ Auth::user()->name }}</h2>
        <p class="text-muted">Parqueadero San Marcos | Servicios: <strong>protegemos eficazmente</strong></p>
    </div>

    <div class="row g-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white text-center py-4">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-car-front-fill me-2"></i>Vehículos</h5>
                    <p class="card-text">{{ $vehiculosCount ?? '0' }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-success text-white text-center py-4">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-currency-dollar me-2"></i>Recaudado</h5>
                    <p class="card-text">${{ number_format($totalRecaudado ?? 0, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-warning text-dark text-center py-4">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-shield-lock-fill me-2"></i>Seguridad</h5>
                    <p class="card-text">{{ $personalCount ?? '0' }}</p>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-info text-white text-center py-4">
                <div class="card-body">
                    <h5 class="card-title"><i class="bi bi-people-fill me-2"></i>Clientes</h5>
                    <p class="card-text">{{ $clientesCount ?? '0' }}</p>
                </div>
            </div>
        </div>
    </div>

    <div class="quick-links">
        <h4 class="text-center">Accesos Rápidos</h4>
        <div class="row g-3 justify-content-center">

            <div class="col-md-4">
                <a href="{{ route('vehiculos.index') }}" class="btn btn-outline-primary w-100 py-3 rounded-pill">
                    <i class="bi bi-list-ul me-2"></i> Vehículos Registrados
                </a>
            </div>

            <div class="col-md-4">
                <a href="{{ route('vehiculos.create') }}" class="btn btn-outline-success w-100 py-3 rounded-pill">
                    <i class="bi bi-plus-circle me-2"></i> Registrar Vehículo
                </a>
            </div>

            <div class="col-md-4">
                <a href="{{ route('facturas.index') }}" class="btn btn-outline-dark w-100 py-3 rounded-pill">
                    <i class="bi bi-receipt me-2"></i> Ver Facturas
                </a>
            </div>

            <div class="col-md-4">
                <a href="{{ route('facturas.create') }}" class="btn btn-outline-info w-100 py-3 rounded-pill">
                    <i class="bi bi-plus-circle me-2"></i> Nueva Factura
                </a>
            </div>

            <div class="col-md-4">
                <a href="{{ route('clientes.index') }}" class="btn btn-outline-warning w-100 py-3 rounded-pill">
                    <i class="bi bi-people-fill me-2"></i> Ver Clientes
                </a>
            </div>

            <div class="col-md-4">
                <a href="#" class="btn btn-outline-secondary w-100 py-3 rounded-pill disabled">
                    <i class="bi bi-person-lock me-2"></i> Gestión de Usuarios (Próximamente)
                </a>
            </div>

        </div>
    </div>
</div>
@endsection

