@extends('layouts.app')

@section('title', 'Página no encontrada')

@section('content')
<div class="container text-center mt-5">
    <h1 class="display-1 text-danger">404</h1>
    <h2 class="mb-4">Página no encontrada</h2>
    <p class="lead mb-4">Lo sentimos, la página que buscas no existe o fue movida.</p>
    <a href="{{ route('dashboard') }}" class="btn btn-primary">Volver al inicio</a>
</div>
@endsection
