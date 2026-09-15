@extends('adminlte::auth.auth-page', ['auth_type' => 'register'])

@section('auth_header')
    <div class="text-center">
        <img src="{{ asset('img/logo-7h-full.jpg') }}" alt="Carnicería 7 Hermanos" class="register-logo-7h">
        <h4 class="mt-3 mb-0 font-weight-bold">Crear cuenta</h4>
        <small class="text-muted">Sistema administrativo Carnicería 7 Hermanos</small>
    </div>
@endsection

@section('auth_body')
    <p class="login-box-msg text-muted">
        Registra un nuevo usuario para acceder al sistema
    </p>

    <form action="{{ route('register') }}" method="POST">
        @csrf

        <div class="input-group mb-3">
            <input
                type="text"
                name="name"
                class="form-control @error('name') is-invalid @enderror"
                value="{{ old('name') }}"
                placeholder="Nombre completo"
                required
                autofocus
            >

            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fas fa-user text-danger"></span>
                </div>
            </div>

            @error('name')
                <span class="invalid-feedback d-block">{{ $message }}</span>
            @enderror
        </div>

        <div class="input-group mb-3">
            <input
                type="email"
                name="email"
                class="form-control @error('email') is-invalid @enderror"
                value="{{ old('email') }}"
                placeholder="Correo electrónico"
                required
            >

            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fas fa-envelope text-danger"></span>
                </div>
            </div>

            @error('email')
                <span class="invalid-feedback d-block">{{ $message }}</span>
            @enderror
        </div>

        <div class="input-group mb-3">
            <input
                type="password"
                name="password"
                class="form-control @error('password') is-invalid @enderror"
                placeholder="Contraseña"
                required
            >

            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fas fa-lock text-danger"></span>
                </div>
            </div>

            @error('password')
                <span class="invalid-feedback d-block">{{ $message }}</span>
            @enderror
        </div>

        <div class="input-group mb-3">
            <input
                type="password"
                name="password_confirmation"
                class="form-control"
                placeholder="Confirmar contraseña"
                required
            >

            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fas fa-lock text-danger"></span>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-danger btn-block btn-lg shadow-sm">
            <i class="fas fa-user-plus"></i> Crear cuenta
        </button>
    </form>
@endsection

@section('auth_footer')
    <p class="my-0 text-center">
        ¿Ya tienes cuenta?
        <a href="{{ route('login') }}" class="text-danger font-weight-bold">
            Iniciar sesión
        </a>
    </p>
@endsection

@section('css')
<style>
    html,
    body,
    body.register-page,
    .register-page {
        min-height: 100vh !important;
        width: 100% !important;
        background:
            radial-gradient(circle at 18% 18%, rgba(184, 137, 74, .28), transparent 30%),
            radial-gradient(circle at 80% 80%, rgba(139, 0, 0, .38), transparent 35%),
            linear-gradient(135deg, #1f1a17 0%, #3b0909 48%, #7a0000 100%) !important;
    }

    .register-page {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 24px;
    }

    .register-logo {
        display: none !important;
    }

    .register-box {
        width: 460px;
        max-width: 100%;
    }

    .card {
        border-radius: 18px;
        overflow: hidden;
        border: none;
        box-shadow: 0 24px 60px rgba(0, 0, 0, .42);
    }

    .card-header {
        background: #ffffff;
        border-bottom: 4px solid #8B0000;
        padding: 28px 22px 22px;
    }

    .register-card-body {
        background: #f7f1e8;
        padding: 28px;
    }

    .register-logo-7h {
        width: 150px;
        max-width: 100%;
        border-radius: 4px;
    }

    .login-box-msg {
        font-size: 16px;
        padding-bottom: 18px;
    }

    .form-control {
        height: 48px;
        border-color: #ddcfc0;
    }

    .input-group-text {
        background: #fff;
        border-color: #ddcfc0;
        min-width: 48px;
        justify-content: center;
    }

    .btn-danger {
        background: #8B0000;
        border-color: #8B0000;
        font-weight: 700;
        border-radius: 8px;
    }

    .btn-danger:hover {
        background: #B5121B;
        border-color: #B5121B;
    }

    a.text-danger {
        color: #8B0000 !important;
    }

    a.text-danger:hover {
        color: #B5121B !important;
    }
</style>
@endsection