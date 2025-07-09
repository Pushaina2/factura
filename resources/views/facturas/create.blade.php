@extends('layouts.app')

@section('title', 'Crear Factura - Parqueadero San Marcos')

@section('content')
<div class="container mt-4">
    <h2 class="text-primary mb-4"><i class="bi bi-car-front"></i> Nueva Factura - Parqueadero San Marcos</h2>
    <p class="text-muted">Servicios protegidos, ágiles y eficaces para nuestros clientes.</p>

    @if ($errors->any())
        <div class="alert alert-danger">
            <strong>Errores encontrados:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>⚠️ {{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- FORMULARIO --}}
    <form action="{{ route('facturas.store') }}" method="POST" id="formFactura">
        @csrf

        <div class="mb-3">
            <label for="cliente" class="form-label">Cliente:</label>
            <select name="cliente_id" id="cliente" class="form-select" required>
                <option value="">-- Selecciona un cliente --</option>
                @foreach ($clientes as $cliente)
                    <option value="{{ $cliente->id }}">{{ $cliente->nombre }} - {{ $cliente->nit }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-4">
            <label class="form-label">Servicios del Parqueadero:</label>
            <div class="table-responsive">
                <table class="table table-bordered align-middle text-center" id="tablaServicios">
                    <thead class="table-dark">
                        <tr>
                            <th>Servicio</th>
                            <th>Cantidad</th>
                            <th>Precio</th>
                            <th>IVA (%)</th>
                            <th>Subtotal</th>
                            <th>Eliminar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Filas dinámicas -->
                    </tbody>
                </table>
            </div>
            <button type="button" class="btn btn-sm btn-primary mt-2" onclick="agregarFila()">
                ➕ Agregar Servicio
            </button>
        </div>

        <div class="mb-4 text-end">
            <p><strong>Subtotal:</strong> $<span id="subtotal">0</span></p>
            <p><strong>IVA Total:</strong> $<span id="ivaTotal">0</span></p>
            <h5><strong>Total a Pagar:</strong> $<span id="total">0</span></h5>
        </div>

        <input type="hidden" name="total" id="totalInput">

        <div class="text-end">
            <button type="submit" class="btn btn-success px-4">
                💾 Guardar Factura
            </button>
        </div>
    </form>
</div>

<script>
    const servicios = [
        { id: 1, descripcion: 'Parqueo por Hora', precio: 3000, iva: 19 },
        { id: 2, descripcion: 'Parqueo por Día', precio: 12000, iva: 19 },
        { id: 3, descripcion: 'Parqueo Nocturno', precio: 8000, iva: 19 },
        { id: 4, descripcion: 'Mensualidad Moto', precio: 60000, iva: 19 },
        { id: 5, descripcion: 'Mensualidad Carro', precio: 120000, iva: 19 }
    ];

    function agregarFila() {
        const tabla = document.querySelector('#tablaServicios tbody');
        const fila = document.createElement('tr');

        const opciones = servicios.map(s =>
            `<option value="${s.descripcion}" data-precio="${s.precio}" data-iva="${s.iva}">${s.descripcion}</option>`
        ).join('');

        fila.innerHTML = `
            <td>
                <select name="servicios[]" class="form-select producto" onchange="actualizarPrecio(this)" required>
                    <option value="">Seleccionar</option>
                    ${opciones}
                </select>
            </td>
            <td><input type="number" name="cantidades[]" class="form-control cantidad" value="1" min="1" onchange="calcularTotales()" required></td>
            <td><input type="text" class="form-control precio" readonly></td>
            <td><input type="text" class="form-control iva" readonly></td>
            <td><input type="text" class="form-control subtotal" readonly></td>
            <td><button type="button" onclick="this.closest('tr').remove(); calcularTotales();" class="btn btn-sm btn-outline-danger">🗑️</button></td>
        `;

        tabla.appendChild(fila);
    }

    function actualizarPrecio(select) {
        const option = select.selectedOptions[0];
        const precio = parseFloat(option.dataset.precio || 0);
        const iva = parseFloat(option.dataset.iva || 0);

        const row = select.closest('tr');
        row.querySelector('.precio').value = precio.toFixed(2);
        row.querySelector('.iva').value = iva.toFixed(2);

        calcularTotales();
    }

    function calcularTotales() {
        let subtotal = 0;
        let ivaTotal = 0;
        let total = 0;

        document.querySelectorAll('#tablaServicios tbody tr').forEach(row => {
            const cantidad = parseFloat(row.querySelector('.cantidad').value || 0);
            const precio = parseFloat(row.querySelector('.precio').value || 0);
            const iva = parseFloat(row.querySelector('.iva').value || 0);

            const base = precio * cantidad;
            const ivaValor = base * (iva / 100);
            const totalFila = base + ivaValor;

            row.querySelector('.subtotal').value = totalFila.toFixed(2);

            subtotal += base;
            ivaTotal += ivaValor;
            total += totalFila;
        });

        document.getElementById('subtotal').innerText = subtotal.toFixed(2);
        document.getElementById('ivaTotal').innerText = ivaTotal.toFixed(2);
        document.getElementById('total').innerText = total.toFixed(2);
        document.getElementById('totalInput').value = total.toFixed(2);
    }
</script>
@endsection
