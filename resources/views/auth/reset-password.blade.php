@extends('adminlte::auth.auth-page', ['auth_type' => 'login'])

@section('auth_header', 'Restablecer contraseña')

@section('auth_body')
    <p class="text-muted text-center mb-4">
        Escribe tu correo y tu nueva contraseña.
    </p>

    <form method="POST" action="{{ url('/password/reset') }}">
        @csrf

        <input type="hidden" name="token" value="{{ request()->route('token') }}">

        <div class="input-group mb-3">
            <input 
                type="email" 
                name="email" 
                class="form-control @error('email') is-invalid @enderror"
                value="{{ request('email') ?? old('email') }}"
                placeholder="Correo electrónico"
                required
                autofocus
            >

            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fas fa-envelope text-danger"></span>
                </div>
            </div>

            @error('email')
                <span class="invalid-feedback d-block">
                    {{ $message }}
                </span>
            @enderror
        </div>

        <div class="input-group mb-3">
            <input 
                type="password" 
                name="password" 
                class="form-control @error('password') is-invalid @enderror"
                placeholder="Nueva contraseña"
                required
            >

            <div class="input-group-append">
                <div class="input-group-text">
                    <span class="fas fa-lock text-danger"></span>
                </div>
            </div>

            @error('password')
                <span class="invalid-feedback d-block">
                    {{ $message }}
                </span>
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

        <button type="submit" class="btn btn-danger btn-block">
            <i class="fas fa-save"></i> Restablecer contraseña
        </button>
    </form>
@endsection

@section('auth_footer')
    <p class="my-0">
        <a href="{{ route('login') }}">
            Volver al inicio de sesión
        </a>
    </p>
@endsection