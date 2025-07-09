<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Factura - Parqueadero San Marcos</title>
    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 5px; text-align: left; }
    </style>
</head>
<body>
    <h1>Factura #{{ $factura->id }}</h1>
    <p><strong>Parqueadero:</strong> San Marcos</p>
    <p><strong>Cliente:</strong> {{ $cliente->nombre }}</p>
    <p><strong>Placa del Vehículo:</strong> {{ $cliente->placa ?? 'N/A' }}</p>
    <p><strong>Fecha:</strong> {{ $factura->fecha }}</p>

    <table>
        <thead>
            <tr>
                <th>Servicio</th>
                <th>Horas</th>
                <th>Tarifa por Hora</th>
                <th>IVA</th>
            </tr>
        </thead>
        <tbody>
            @foreach($items as $item)
                <tr>
                    <td>{{ $item->servicio ?? $item->producto->nombre }}</td>
                    <td>{{ $item->cantidad }}</td>
                    <td>${{ number_format($item->precio_unitario, 0, ',', '.') }}</td>
                    <td>${{ number_format($item->iva_por_item, 0, ',', '.') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <p><strong>Subtotal:</strong> ${{ number_format($factura->subtotal, 0, ',', '.') }}</p>
    <p><strong>IVA Total:</strong> ${{ number_format($factura->iva_total, 0, ',', '.') }}</p>
    <p><strong>Total a Pagar:</strong> ${{ number_format($factura->total, 0, ',', '.') }}</p>

    <p style="margin-top: 30px;"><em>Gracias por confiar en Parqueadero San Marcos - Protegemos eficazmente su vehículo.</em></p>
</body>
</html>
