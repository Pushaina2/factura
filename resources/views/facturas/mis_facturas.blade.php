@extends('layouts.app')

@section('title', 'Mis Facturas')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4">📋 Mis Facturas Generadas</h2>

    @if ($facturas->isEmpty())
        <div class="alert alert-info text-center">
            No has generado facturas aún. Empieza desde el botón de <strong>crear factura</strong>.
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover table-striped align-middle">
                <thead class="table-light">
                    <tr>
                        <th>#</th>
                        <th>Cliente</th>
                        <th>Fecha</th>
                        <th>Total</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($facturas as $factura)
                        <tr>
                            <td>{{ $factura->id }}</td>
                            <td>{{ $factura->cliente->nombre }}</td>
                            <td>{{ \Carbon\Carbon::parse($factura->fecha)->format('d/m/Y H:i') }}</td>
                            <td><strong>${{ number_format($factura->total, 0, ',', '.') }}</strong></td>
                            <td>
                                <a href="{{ route('facturas.show', $factura->id) }}" class="btn btn-sm btn-outline-primary me-1">
                                    Ver
                                </a>
                                <a href="{{ route('facturas.pdf', $factura->id) }}" class="btn btn-sm btn-outline-danger me-1">
                                    PDF
                                </a>
                                <a href="{{ route('facturas.ticket', $factura->id) }}" class="btn btn-sm btn-outline-secondary" target="_blank">
                                    Ticket
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
