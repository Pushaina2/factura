@extends('layouts.app')

@section('title', 'Editar Cliente')

@section('content')
<div class="container mt-4">
    <h2 class="text-warning mb-3">✏️ Editar Cliente</h2>

    <form action="{{ route('clientes.update', $cliente->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre:</label>
            <input type="text" name="nombre" class="form-control" value="{{ $cliente->nombre }}" required>
        </div>

        <div class="mb-3">
            <label for="nit" class="form-label">NIT:</label>
            <input type="text" name="nit" class="form-control" value="{{ $cliente->nit }}" required>
        </div>

        <div class="mb-3">
            <label for="telefono" class="form-label">Teléfono:</label>
            <input type="text" name="telefono" class="form-control" value="{{ $cliente->telefono }}">
        </div>

        <div class="mb-3">
            <label for="direccion" class="form-label">Dirección:</label>
            <input type="text" name="direccion" class="form-control" value="{{ $cliente->direccion }}">
        </div>

        <button type="submit" class="btn btn-warning">💾 Actualizar</button>
        <a href="{{ route('clientes.index') }}" class="btn btn-secondary">↩️ Cancelar</a>
    </form>
</div>
@endsection