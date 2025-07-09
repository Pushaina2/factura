<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Factura #{{ $factura->id }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 13px;
            color: #333;
            margin: 0;
            padding: 20px;
        }

        .center {
            text-align: center;
            margin-bottom: 15px;
        }

        .line {
            border-top: 2px dashed #000;
            margin: 15px 0;
        }

        .info, .productos, .totales {
            width: 100%;
            margin-bottom: 20px;
        }

        .productos table {
            width: 100%;
            border-collapse: collapse;
        }

        .productos th, .productos td {
            border: 1px solid #ccc;
            padding: 6px;
            text-align: left;
        }

        .productos th {
            background-color: #f2f2f2;
        }

        .totales td {
            text-align: right;
        }

        .totales td.label {
            font-weight: bold;
        }

        p {
            margin: 5px 0;
        }
    </style>
</head>
<body>

    <div class="center">
        <h2>🅿️ Parqueadero San Marcos</h2>
        <p><strong>Factura N°:</strong> {{ $factura->id }}</p>
        <p><strong>Fecha:</strong> {{ $factura->fecha?->format('d/m/Y H:i') ?? 'No disponible' }}</p>
    </div>

    <div class="line"></div>

    <div class="info">
        <p><strong>Cliente:</strong> {{ $cliente->nombre ?? 'N/A' }}</p>
        <p><strong>Identificación:</strong> {{ $cliente->documento ?? 'N/A' }}</p>
        <p><strong>Teléfono:</strong> {{ $cliente->telefono ?? 'N/A' }}</p>
    </div>

    <div class="productos">
        <h4>Detalle de Servicios</h4>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Producto / Servicio</th>
                    <th>Cantidad</th>
                    <th>Precio Unitario</th>
                    <th>IVA</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item->producto->nombre ?? 'Producto no disponible' }}</td>
                        <td>{{ $item->cantidad }}</td>
                        <td>${{ number_format($item->precio_unitario, 0, ',', '.') }}</td>
                        <td>${{ number_format($item->iva_por_item ?? 0, 0, ',', '.') }}</td>
                        <td>
                            ${{ number_format(
                                ($item->precio_unitario * $item->cantidad) + ($item->iva_por_item ?? 0),
                                0, ',', '.'
                            ) }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">No se encontraron servicios asociados a esta factura.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="totales">
        <table>
            <tr>
                <td class="label">Subtotal:</td>
                <td>${{ number_format($factura->subtotal ?? 0, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="label">IVA Total:</td>
                <td>${{ number_format($factura->iva_total ?? 0, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td class="label">Total:</td>
                <td><strong>${{ number_format($factura->total ?? 0, 0, ',', '.') }}</strong></td>
            </tr>
        </table>
    </div>

    <div class="center">
        <p>Gracias por su confianza. ¡Vuelva pronto!</p>
    </div>

</body>
</html>
