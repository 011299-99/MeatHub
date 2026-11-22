@extends('adminlte::page')

@section('title', 'Registrar proveedor')

@section('content')
<div class="container-fluid proveedor-form-7h py-3">

    <div class="form-hero card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row align-items-center">

                <div class="col-lg-8 d-flex align-items-center">
                    <div class="form-logo mr-3">
                        <img src="{{ asset('img/logo-7h-bull.png') }}" alt="Carnicería 7 Hermanos">
                    </div>

                    <div>
                        <span class="form-label-hero">Proveedores</span>
                        <h1 class="form-title mb-1">Registrar proveedor</h1>
                        <p class="form-text mb-0">
                            Agrega proveedores para controlar compras, contactos y suministro.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 mt-3 mt-lg-0">
                    <div class="form-actions">
                        <a href="{{ route('proveedores.index') }}" class="btn btn-regresar">
                            <i class="fas fa-arrow-left mr-1"></i>
                            Regresar
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm">
            <h5 class="mb-2">
                <i class="fas fa-exclamation-triangle mr-1"></i>
                Revisa los datos del proveedor
            </h5>

            <ul class="mb-0 pl-3">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    <form action="{{ route('proveedores.store') }}" method="POST">
        @csrf

        <div class="row">

            <div class="col-xl-8">

                <div class="card card-form-7h shadow-sm">
                    <div class="card-header">
                        <div>
                            <h3 class="card-title mb-0">
                                <i class="fas fa-truck mr-2"></i>
                                Información del proveedor
                            </h3>
                            <small>Nombre comercial, tipo de producto y estado.</small>
                        </div>
                    </div>

                    <div class="card-body">

                        <div class="form-group">
                            <label for="nombre_proveedor">
                                <i class="fas fa-store mr-1"></i>
                                Nombre del proveedor
                            </label>
                            <input
                                type="text"
                                class="form-control @error('nombre_proveedor') is-invalid @enderror"
                                id="nombre_proveedor"
                                name="nombre_proveedor"
                                value="{{ old('nombre_proveedor') }}"
                                placeholder="Ejemplo: Proveedor Ganadero del Norte"
                                required
                            >

                            @error('nombre_proveedor')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="row">

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tipo_producto">
                                        <i class="fas fa-box-open mr-1"></i>
                                        Tipo de producto
                                    </label>
                                    <input
                                        type="text"
                                        class="form-control @error('tipo_producto') is-invalid @enderror"
                                        id="tipo_producto"
                                        name="tipo_producto"
                                        value="{{ old('tipo_producto') }}"
                                        placeholder="Ejemplo: Res, Cerdo, Pollo, Embutidos"
                                    >

                                    @error('tipo_producto')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="estado">
                                        <i class="fas fa-toggle-on mr-1"></i>
                                        Estado
                                    </label>
                                    <select
                                        class="form-control @error('estado') is-invalid @enderror"
                                        id="estado"
                                        name="estado"
                                        required
                                    >
                                        <option value="Activo" @selected(old('estado', 'Activo') == 'Activo')>Activo</option>
                                        <option value="Inactivo" @selected(old('estado') == 'Inactivo')>Inactivo</option>
                                    </select>

                                    @error('estado')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                        </div>

                        <div class="form-group mb-0">
                            <label for="direccion">
                                <i class="fas fa-map-marker-alt mr-1"></i>
                                Dirección
                            </label>
                            <textarea
                                class="form-control @error('direccion') is-invalid @enderror"
                                id="direccion"
                                name="direccion"
                                rows="4"
                                placeholder="Ejemplo: Guadalajara, Jalisco"
                            >{{ old('direccion') }}</textarea>

                            @error('direccion')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>
                </div>

                <div class="card card-form-7h shadow-sm">
                    <div class="card-header">
                        <div>
                            <h3 class="card-title mb-0">
                                <i class="fas fa-address-book mr-2"></i>
                                Datos de contacto
                            </h3>
                            <small>Persona encargada, teléfono y correo electrónico.</small>
                        </div>
                    </div>

                    <div class="card-body">

                        <div class="form-group">
                            <label for="nombre_contacto">
                                <i class="fas fa-user mr-1"></i>
                                Nombre del contacto
                            </label>
                            <input
                                type="text"
                                class="form-control @error('nombre_contacto') is-invalid @enderror"
                                id="nombre_contacto"
                                name="nombre_contacto"
                                value="{{ old('nombre_contacto') }}"
                                placeholder="Ejemplo: Carlos Ramírez"
                            >

                            @error('nombre_contacto')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="row">

                            <div class="col-md-6">
                                <div class="form-group mb-md-0">
                                    <label for="telefono">
                                        <i class="fas fa-phone mr-1"></i>
                                        Teléfono
                                    </label>
                                    <input
                                        type="text"
                                        class="form-control @error('telefono') is-invalid @enderror"
                                        id="telefono"
                                        name="telefono"
                                        value="{{ old('telefono') }}"
                                        placeholder="Ejemplo: 3334567890"
                                    >

                                    @error('telefono')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-0">
                                    <label for="correo">
                                        <i class="fas fa-envelope mr-1"></i>
                                        Correo electrónico
                                    </label>
                                    <input
                                        type="email"
                                        class="form-control @error('correo') is-invalid @enderror"
                                        id="correo"
                                        name="correo"
                                        value="{{ old('correo') }}"
                                        placeholder="Ejemplo: proveedor@correo.com"
                                    >

                                    @error('correo')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                        </div>

                    </div>
                </div>

            </div>

            <div class="col-xl-4">

                <div class="card card-form-7h resumen-card shadow-sm">
                    <div class="card-header">
                        <div>
                            <h3 class="card-title mb-0">
                                <i class="fas fa-clipboard-check mr-2"></i>
                                Resumen
                            </h3>
                            <small>Vista rápida del proveedor.</small>
                        </div>
                    </div>

                    <div class="card-body">

                        <div class="proveedor-avatar">
                            <img src="{{ asset('img/logo-7h-bull.png') }}" alt="Carnicería 7 Hermanos">
                        </div>

                        <div class="form-summary">
                            <div>
                                <span>Proveedor</span>
                                <strong id="resumenProveedor">Sin nombre</strong>
                            </div>

                            <div>
                                <span>Contacto</span>
                                <strong id="resumenContacto">Sin contacto</strong>
                            </div>

                            <div>
                                <span>Teléfono</span>
                                <strong id="resumenTelefono">Sin teléfono</strong>
                            </div>

                            <div>
                                <span>Producto</span>
                                <strong id="resumenTipo">No especificado</strong>
                            </div>

                            <div>
                                <span>Estado</span>
                                <strong id="resumenEstado">Activo</strong>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-guardar btn-block mt-3">
                            <i class="fas fa-save mr-1"></i>
                            Guardar proveedor
                        </button>

                        <a href="{{ route('proveedores.index') }}" class="btn btn-cancelar btn-block">
                            Cancelar
                        </a>

                    </div>
                </div>

            </div>

        </div>
    </form>
</div>
@endsection

@section('css')
<style>
    :root {
        --vino-7h: #7a0b0b;
        --rojo-7h: #b20d12;
        --rojo-vivo-7h: #e33445;
        --carbon-7h: #211815;
        --marfil-7h: #f8f1e8;
        --dorado-7h: #b8894a;
        --gris-7h: #6c625b;
    }

    .content-wrapper {
        background:
            radial-gradient(circle at top right, rgba(178, 13, 18, .08), transparent 32%),
            linear-gradient(180deg, #fffaf3 0%, #f3eee8 100%);
    }

    .proveedor-form-7h {
        color: var(--carbon-7h);
    }

    .form-hero {
        background:
            linear-gradient(135deg, rgba(122, 11, 11, .96), rgba(33, 24, 21, .94)),
            url("{{ asset('img/logo-7h-full.jpg') }}");
        background-size: cover;
        background-position: center;
        color: #fff;
        border-radius: 12px;
        overflow: hidden;
    }

    .form-hero .card-body {
        padding: 1.55rem 1.7rem;
    }

    .form-logo {
        width: 76px;
        height: 76px;
        background: #fff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 14px 35px rgba(0, 0, 0, .25);
        flex: 0 0 auto;
        overflow: hidden;
        padding: 8px;
    }

    .form-logo img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
    }

    .form-label-hero {
        display: inline-block;
        color: #f3c27c;
        font-weight: 800;
        letter-spacing: .08em;
        text-transform: uppercase;
        font-size: .78rem;
        margin-bottom: .25rem;
    }

    .form-title {
        font-size: 1.9rem;
        font-weight: 900;
    }

    .form-text {
        color: rgba(255, 255, 255, .88);
        font-weight: 500;
    }

    .form-actions {
        display: flex;
        justify-content: flex-end;
    }

    .btn-regresar {
        height: 46px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        font-weight: 900;
        padding: 0 1rem;
        background: rgba(255, 255, 255, .12);
        color: #fff;
        border: 1px solid rgba(255, 255, 255, .24);
    }

    .btn-regresar:hover {
        background: #fff;
        color: var(--rojo-7h);
    }

    .card-form-7h {
        border: 0;
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 1rem;
    }

    .card-form-7h .card-header {
        background: #fff;
        border-bottom: 1px solid rgba(33, 24, 21, .08);
        padding: 1rem 1.15rem;
    }

    .card-form-7h .card-title {
        font-weight: 900;
        color: var(--carbon-7h);
    }

    .card-form-7h .card-header small {
        color: var(--gris-7h);
        font-weight: 600;
    }

    .card-form-7h label {
        font-weight: 800;
        color: var(--carbon-7h);
    }

    .card-form-7h .form-control {
        border-radius: 9px;
    }

    .resumen-card {
        position: sticky;
        top: 1rem;
    }

    .proveedor-avatar {
        background:
            linear-gradient(135deg, rgba(122, 11, 11, .95), rgba(33, 24, 21, .94));
        border-radius: 14px;
        min-height: 170px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1rem;
    }

    .proveedor-avatar img {
        width: 110px;
        height: 110px;
        object-fit: contain;
        background: #fff;
        border-radius: 50%;
        padding: 10px;
        box-shadow: 0 14px 30px rgba(0, 0, 0, .25);
    }

    .form-summary {
        background: linear-gradient(180deg, #fffaf3, #f8f1e8);
        border: 1px solid rgba(33, 24, 21, .08);
        border-radius: 12px;
        padding: 1rem;
    }

    .form-summary div {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .75rem;
        padding: .45rem 0;
        border-bottom: 1px dashed rgba(33, 24, 21, .16);
    }

    .form-summary div:last-child {
        border-bottom: 0;
    }

    .form-summary span {
        color: var(--gris-7h);
        font-weight: 800;
    }

    .form-summary strong {
        color: var(--rojo-7h);
        font-weight: 900;
        text-align: right;
        max-width: 55%;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .btn-guardar {
        background: var(--rojo-vivo-7h);
        border-color: var(--rojo-vivo-7h);
        color: #fff;
        border-radius: 10px;
        font-weight: 900;
        padding: .78rem 1rem;
        box-shadow: 0 12px 24px rgba(227, 52, 69, .25);
    }

    .btn-guardar:hover {
        background: #c82031;
        border-color: #c82031;
        color: #fff;
    }

    .btn-cancelar {
        background: #fff;
        border: 1px solid rgba(33, 24, 21, .12);
        color: var(--carbon-7h);
        border-radius: 10px;
        font-weight: 800;
    }

    .btn-cancelar:hover {
        background: var(--carbon-7h);
        color: #fff;
    }

    @media (max-width: 991px) {
        .form-actions {
            justify-content: flex-start;
        }

        .resumen-card {
            position: static;
        }
    }

    @media (max-width: 767px) {
        .form-hero .card-body {
            padding: 1.2rem;
        }

        .form-logo {
            width: 64px;
            height: 64px;
        }

        .form-title {
            font-size: 1.45rem;
        }

        .btn-regresar {
            width: 100%;
        }
    }
</style>
<link rel="stylesheet" href="{{ asset('css/meatpoint-proveedores-v56.css') }}?v=56">
@endsection

@section('js')
<script>
    const proveedorInput = document.getElementById('nombre_proveedor');
    const contactoInput = document.getElementById('nombre_contacto');
    const telefonoInput = document.getElementById('telefono');
    const tipoInput = document.getElementById('tipo_producto');
    const estadoInput = document.getElementById('estado');

    const resumenProveedor = document.getElementById('resumenProveedor');
    const resumenContacto = document.getElementById('resumenContacto');
    const resumenTelefono = document.getElementById('resumenTelefono');
    const resumenTipo = document.getElementById('resumenTipo');
    const resumenEstado = document.getElementById('resumenEstado');

    function actualizarResumen() {
        resumenProveedor.innerText = proveedorInput.value.trim() || 'Sin nombre';
        resumenContacto.innerText = contactoInput.value.trim() || 'Sin contacto';
        resumenTelefono.innerText = telefonoInput.value.trim() || 'Sin teléfono';
        resumenTipo.innerText = tipoInput.value.trim() || 'No especificado';
        resumenEstado.innerText = estadoInput.value || 'Activo';
    }

    proveedorInput.addEventListener('input', actualizarResumen);
    contactoInput.addEventListener('input', actualizarResumen);
    telefonoInput.addEventListener('input', actualizarResumen);
    tipoInput.addEventListener('input', actualizarResumen);
    estadoInput.addEventListener('change', actualizarResumen);

    actualizarResumen();
</script>
@endsection