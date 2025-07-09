@extends('layouts.app')

@section('title', 'Iniciar Sesión')

@section('content')
<style>
    body {
        background: linear-gradient(135deg,rgb(74, 118, 119),rgb(116, 177, 185));
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 100vh;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    }

    .login-container {
        background: #ffffff;
        padding: 2.5rem;
        border-radius: 1rem;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.2);
        width: 100%;
        max-width: 420px;
        text-align: center;
        animation: fadeIn 0.5s ease-in-out;
    }

    .login-logo {
        width: 100px;
        height: auto;
        margin-bottom: 1rem;
    }

    .login-title {
        font-size: 1.3rem;
        color: #000;
        font-weight: bold;
    }

    .login-subtitle {
        font-size: 0.9rem;
        color: #8c7b4f;
        margin-bottom: 1.5rem;
        font-weight: 500;
    }

    .form-control {
        border-radius: 0.5rem;
        font-size: 0.95rem;
    }

    .btn-login {
        background: #8c7b4f;
        color: white;
        font-weight: bold;
        font-size: 1rem;
        padding: 0.6rem;
        border-radius: 0.5rem;
        transition: background 0.3s;
    }

    .btn-login:hover {
        background: #6f623f;
    }

    .register-link {
        font-size: 0.85rem;
        color: #555;
        margin-top: 1rem;
    }

    .register-link a {
        color: #8c7b4f;
        font-weight: bold;
        text-decoration: none;
    }

    .register-link a:hover {
        text-decoration: underline;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<div class="login-container">
    <img src="{{ asset('images/logo-san-marcos.png') }}" alt="Logo Parqueadero San Marcos" class="login-logo">
    
    <div class="login-title">PARQUEADERO SAN MARCOS</div>
    <div class="login-subtitle">SERVIMOS · PROTEGEMOS · EFICAZMENTE</div>

    @if (session('success'))
        <div class="alert alert-success text-center">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger text-start">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login.custom') }}">
        @csrf
        <div class="mb-3 text-start">
            <input type="email" name="email" class="form-control" placeholder="Correo electrónico" required value="{{ old('email') }}">
        </div>
        <div class="mb-3 text-start">
            <input type="password" name="password" class="form-control" placeholder="Contraseña" required>
        </div>
        <div class="d-grid mb-3">
            <button type="submit" class="btn btn-login">Iniciar sesión</button>
        </div>
        <div class="register-link">
            ¿No tienes cuenta? <a href="{{ route('register') }}">Regístrate aquí</a>
        </div>
    </form>
</div>
@endsection
