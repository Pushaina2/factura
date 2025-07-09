@extends('layouts.app')

@section('title', 'Recuperar Contraseña')

@section('content')
<style>
    body {
        background-color: #f8f9fa;
    }
    .reset-card {
        max-width: 450px;
        margin: auto;
        margin-top: 5rem;
        padding: 2rem;
        background: #ffffff;
        border-radius: 1rem;
        box-shadow: 0 4px 20px rgba(0,0,0,0.1);
        animation: fadeIn 0.7s ease-in-out;
    }
    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(15px); }
        to { opacity: 1; transform: translateY(0); }
    }
</style>

<div class="reset-card">
    <h4 class="text-center mb-4">Restablecer Contraseña</h4>

    @if (session('status'))
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Correo electrónico</label>
            <input type="email" name="email" id="email" class="form-control" required autofocus>
        </div>

        <div class="d-grid">
            <button type="submit" class="btn btn-primary">
                Enviar enlace de recuperación
            </button>
        </div>

        <div class="text-center mt-3">
            <a href="{{ route('login') }}">Volver al inicio de sesión</a>
        </div>
    </form>
</div>
@endsection
