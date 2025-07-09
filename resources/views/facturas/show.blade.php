@extends('layouts.app')

@section('title', 'Detalle de Factura')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">🧾 Detalle de Factura #{{ $factura->id }}</h2>

    <div class="card mb-4">
        <div class="card-body">
            <p><strong>Cliente:</strong> {{ $factura->cliente->nombre }}</p>
            <p><strong>Fecha:</strong> {{ \Carbon\Carbon::parse($factura->fecha)->format('d/m/Y H:i') }}</p>
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-light">
            Servicios de Parqueadero
        </div>
        <div class="card-body p-0">
            <table class="table table-bordered mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Servicio</th>
                        <th>Cantidad</th>
                        <th>Precio Unitario</th>
                        <th>IVA</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($factura->items as $item)
                        <tr>
                            <td>{{ $item->producto->nombre }}</td>
                            <td>{{ $item->cantidad }}</td>
                            <td>${{ number_format($item->precio_unitario, 0, ',', '.') }}</td>
                            <td>${{ number_format($item->iva_por_item, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- TOTALES Y BOTONES -->
    <div class="mt-4 text-end">
        <p><strong>Subtotal:</strong> ${{ number_format($factura->subtotal, 0, ',', '.') }}</p>
        <p><strong>IVA Total:</strong> ${{ number_format($factura->iva_total, 0, ',', '.') }}</p>
        <h5><strong>Total:</strong> ${{ number_format($factura->total, 0, ',', '.') }}</h5>

        <!-- BOTONES DE ACCIÓN -->
        <div class="mt-4">
            <a href="{{ route('facturas.pdf', $factura->id) }}" class="btn btn-outline-danger me-2">
                📄 Descargar PDF
            </a>
            {{-- Ensure you have a route named 'facturas.ticket' defined in your web.php --}}
            <a href="{{ route('facturas.ticket', $factura->id) }}" class="btn btn-outline-dark" target="_blank">
                🖨️ Imprimir Ticket
            </a>
        </div>
    </div>
</div>
@endsection
