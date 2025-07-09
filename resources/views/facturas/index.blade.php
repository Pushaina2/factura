@extends('layouts.app')

@section('content')
    <!-- Incluir Bootstrap desde CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>

    <style>
        body {
            background-color: #f8f9fa;
        }
        .container {
            padding-top: 3rem;
            padding-bottom: 3rem;
        }
        .card {
            border-radius: 0.75rem;
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.08);
        }
        .btn-primary-custom {
            background: linear-gradient(45deg, #007bff, #0056b3);
            border: none;
            transition: all 0.3s ease;
            box-shadow: 0 4px 8px rgba(0, 123, 255, 0.3);
            font-weight: bold;
        }
        .btn-primary-custom:hover {
            background: linear-gradient(45deg, #0056b3, #007bff);
            box-shadow: 0 6px 12px rgba(0, 123, 255, 0.4);
            transform: translateY(-2px);
        }
        .table thead th {
            background-color: #e9ecef;
            border-bottom: 2px solid #dee2e6;
            color: #495057;
            font-weight: 600;
        }
        .table-striped tbody tr:nth-of-type(odd) {
            background-color: rgba(0, 0, 0, 0.03);
        }
        .table tbody tr:hover {
            background-color: #f2f2f2;
        }
        .action-link {
            font-weight: 500;
            transition: color 0.2s ease;
        }
        .action-link.view {
            color: #0d6efd;
        }
        .action-link.view:hover {
            color: #084298;
        }
        .action-link.pdf {
            color: #dc3545;
        }
        .action-link.pdf:hover {
            color: #a71d2a;
        }
        .alert {
            border-radius: 0.5rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.08);
        }
        .empty-state {
            background-color: #ffffff;
            border: 1px dashed #ced4da;
            border-radius: 0.75rem;
            padding: 3rem;
            text-align: center;
            color: #6c757d;
        }
    </style>

    <div class="container">
        <!-- Header and Create Button -->
        <div class="d-flex justify-content-between align-items-center mb-5">
            <h1 class="display-5 fw-bold text-dark">
                Facturas de Parqueadero San Marcos
            </h1>
            <a href="{{ route('facturas.create') }}" class="btn btn-primary-custom px-4 py-2">
                <i class="bi bi-plus-circle-fill me-2"></i>
                Crear Nueva Factura
            </a>
        </div>

        <!-- Flash Messages -->
        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <h4 class="alert-heading">¡Éxito!</h4>
                <p>{{ session('success') }}</p>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <h4 class="alert-heading">¡Error!</h4>
                <p>{{ session('error') }}</p>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Cerrar"></button>
            </div>
        @endif

        <!-- Invoice Table -->
        <div class="card">
            <div class="card-body p-0">
                @if ($facturas->isEmpty())
                    <div class="empty-state">
                        <p class="lead mb-3">¡No hay facturas registradas aún!</p>
                        <p class="text-muted">Haz clic en “Crear Nueva Factura” para comenzar.</p>
                    </div>
                @else
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th scope="col" class="text-start ps-4 py-3"># ID</th>
                                    <th scope="col" class="text-start py-3">Cliente</th>
                                    <th scope="col" class="text-start py-3">Fecha</th>
                                    <th scope="col" class="text-end pe-4 py-3">Total</th>
                                    <th scope="col" class="text-center py-3">Acciones</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($facturas as $factura)
                                    <tr>
                                        <td class="text-start ps-4 py-3">{{ $factura->id }}</td>
                                        <td class="text-start py-3">{{ $factura->cliente->nombre ?? 'N/A' }}</td>
                                        <td class="text-start py-3">{{ \Carbon\Carbon::parse($factura->fecha)->format('d/m/Y H:i') }}</td>
                                        <td class="text-end pe-4 py-3 fw-bold text-success">
                                            ${{ number_format($factura->total, 2, ',', '.') }}
                                        </td>
                                        <td class="text-center py-3">
                                            <a href="{{ route('facturas.show', $factura->id) }}" class="action-link view me-3">
                                                <i class="bi bi-eye-fill me-1"></i> Ver
                                            </a>
                                            <a href="{{ route('facturas.pdf', $factura->id) }}" class="action-link pdf">
                                                <i class="bi bi-file-earmark-pdf-fill me-1"></i> PDF
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
