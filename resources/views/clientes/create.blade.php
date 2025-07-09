@extends('layouts.app')

@section('title', 'Nuevo Cliente')

@section('content')
<div class="container mt-4">
    <h2 class="text-primary mb-3">➕ Agregar Nuevo Cliente</h2>

    <form action="{{ route('clientes.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre:</label>
            <input type="text" name="nombre" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="nit" class="form-label">NIT:</label>
            <input type="text" name="nit" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="telefono" class="form-label">Teléfono:</label>
            <input type="text" name="telefono" class="form-control">
        </div>

        <div class="mb-3">
            <label for="direccion" class="form-label">Dirección:</label>
            <input type="text" name="direccion" class="form-control">
        </div>

        <button type="submit" class="btn btn-success">💾 Guardar Cliente</button>
        <a href="{{ route('clientes.index') }}" class="btn btn-secondary">↩️ Cancelar</a>
    </form>
</div>
@endsection