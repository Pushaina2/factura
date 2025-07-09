@extends('layouts.app')

@section('title', 'Ticket de Factura')

@section('content')
<div class="container mt-4">
    <div class="card shadow">
        <div class="card-body">
            <h4 class="text-center mb-3">🧾 Ticket - Parqueadero San Marcos</h4>

            <p><strong>Cliente:</strong> {{ $factura->cliente->nombre ?? 'N/A' }}</p>
            <p><strong>NIT:</strong> {{ $factura->cliente->nit ?? 'N/A' }}</p>
            <p><strong>Fecha:</strong> {{ $factura->created_at->format('d/m/Y H:i') }}</p>

            <table class="table table-sm mt-3">
                <thead class="table-light">
                    <tr>
                        <th>Servicio</th>
                        <th>Cantidad</th>
                        <th>Precio</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($factura->items as $item)
                        <tr>
                            <td>{{ $item->servicio }}</td>
                            <td>{{ $item->cantidad }}</td>
                            <td>${{ number_format($item->precio, 0, ',', '.') }}</td>
                            <td>${{ number_format(($item->cantidad * $item->precio) * (1 + $item->iva / 100), 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="text-end mt-3">
                <p><strong>Total a pagar:</strong> ${{ number_format($factura->total, 0, ',', '.') }}</p>
            </div>

            <div class="text-center mt-4">
                <a href="{{ route('facturas.index') }}" class="btn btn-secondary">
                    <i class="bi bi-arrow-left-circle me-1"></i> Volver a Facturas
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
