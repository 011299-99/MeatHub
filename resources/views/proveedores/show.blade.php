@extends('adminlte::page')

@section('title', 'Detalle del proveedor')

@section('content')
@php
    $estadoActivo = $proveedor->estado == 'Activo';
    $tieneContacto = $proveedor->nombre_contacto || $proveedor->telefono || $proveedor->correo;
@endphp

<div class="container-fluid proveedor-show-7h py-3">

    <div class="show-hero card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row align-items-center">

                <div class="col-lg-8 d-flex align-items-center">
                    <div class="show-logo mr-3">
                        <img src="{{ asset('img/logo-7h-bull.png') }}" alt="Carnicería 7 Hermanos">
                    </div>

                    <div>
                        <span class="show-label">Ficha de proveedor</span>
                        <h1 class="show-title mb-1">{{ $proveedor->nombre_proveedor }}</h1>
                        <p class="show-text mb-0">
                            Información de contacto, suministro y estado del proveedor.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 mt-3 mt-lg-0">
                    <div class="show-actions">
                        <a href="{{ route('proveedores.index') }}" class="btn btn-regresar">
                            <i class="fas fa-arrow-left mr-1"></i>
                            Regresar
                        </a>

                        <a href="{{ route('proveedores.edit', $proveedor->id_proveedor) }}" class="btn btn-editar-principal">
                            <i class="fas fa-edit mr-1"></i>
                            Editar
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="row">

        <div class="col-xl-4">

            <div class="card proveedor-perfil-card shadow-sm">
                <div class="perfil-box">
                    <div class="perfil-avatar">
                        <img src="{{ asset('img/logo-7h-bull.png') }}" alt="Carnicería 7 Hermanos">
                    </div>

                    <span>Proveedor</span>
                    <strong>{{ $proveedor->nombre_proveedor }}</strong>

                    @if($estadoActivo)
                        <div class="estado-pill estado-ok mt-3">
                            <i class="fas fa-check mr-1"></i>
                            Activo
                        </div>
                    @else
                        <div class="estado-pill estado-inactivo mt-3">
                            <i class="fas fa-ban mr-1"></i>
                            Inactivo
                        </div>
                    @endif
                </div>

                <div class="proveedor-nombre-box">
                    <span>Tipo de producto</span>
                    <strong>{{ $proveedor->tipo_producto ?: 'No especificado' }}</strong>
                </div>
            </div>

            <div class="card proveedor-resumen-card shadow-sm">
                <div class="card-body">

                    <div class="resumen-item">
                        <i class="fas fa-hashtag"></i>
                        <div>
                            <span>Folio</span>
                            <strong>#{{ str_pad($proveedor->id_proveedor, 4, '0', STR_PAD_LEFT) }}</strong>
                        </div>
                    </div>

                    <div class="resumen-item">
                        <i class="fas fa-address-book"></i>
                        <div>
                            <span>Contacto</span>
                            <strong>{{ $tieneContacto ? 'Registrado' : 'Sin contacto' }}</strong>
                            <small>Teléfono, correo o encargado</small>
                        </div>
                    </div>

                    <div class="resumen-item">
                        <i class="fas fa-toggle-on"></i>
                        <div>
                            <span>Estado</span>

                            @if($estadoActivo)
                                <strong class="estado-ok-text">Activo</strong>
                                <small>Disponible para compras</small>
                            @else
                                <strong class="estado-inactivo-text">Inactivo</strong>
                                <small>Proveedor dado de baja</small>
                            @endif
                        </div>
                    </div>

                </div>
            </div>

        </div>

        <div class="col-xl-8">

            <div class="row">

                <div class="col-md-4">
                    <div class="metric-card metric-red">
                        <span>Folio</span>
                        <strong>#{{ str_pad($proveedor->id_proveedor, 4, '0', STR_PAD_LEFT) }}</strong>
                        <i class="fas fa-truck"></i>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="metric-card {{ $estadoActivo ? 'metric-green' : 'metric-dark' }}">
                        <span>Estado</span>
                        <strong>{{ $proveedor->estado }}</strong>
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="metric-card metric-gold">
                        <span>Contacto</span>
                        <strong>{{ $tieneContacto ? 'Sí' : 'No' }}</strong>
                        <i class="fas fa-phone"></i>
                    </div>
                </div>

            </div>

            <div class="card card-show-7h shadow-sm">
                <div class="card-header">
                    <div>
                        <h3 class="card-title mb-0">
                            <i class="fas fa-info-circle mr-2"></i>
                            Información general
                        </h3>
                        <small>Datos principales del proveedor.</small>
                    </div>
                </div>

                <div class="card-body">

                    <div class="info-grid">

                        <div class="info-box">
                            <span>Proveedor</span>
                            <strong>
                                <i class="fas fa-store mr-1"></i>
                                {{ $proveedor->nombre_proveedor }}
                            </strong>
                        </div>

                        <div class="info-box">
                            <span>Tipo de producto</span>
                            <strong>
                                <i class="fas fa-box-open mr-1"></i>
                                {{ $proveedor->tipo_producto ?: 'No especificado' }}
                            </strong>
                        </div>

                        <div class="info-box">
                            <span>Estado</span>

                            @if($estadoActivo)
                                <strong class="estado-ok-text">
                                    <i class="fas fa-check-circle mr-1"></i>
                                    Activo
                                </strong>
                            @else
                                <strong class="estado-inactivo-text">
                                    <i class="fas fa-ban mr-1"></i>
                                    Inactivo
                                </strong>
                            @endif
                        </div>

                        <div class="info-box">
                            <span>Identificador</span>
                            <strong>
                                <i class="fas fa-hashtag mr-1"></i>
                                {{ $proveedor->id_proveedor }}
                            </strong>
                        </div>

                    </div>

                    <div class="direccion-box mt-4">
                        <span>Dirección</span>
                        <p class="mb-0">
                            {{ $proveedor->direccion ?: 'Sin dirección registrada.' }}
                        </p>
                    </div>

                </div>
            </div>

            <div class="card card-show-7h shadow-sm">
                <div class="card-header">
                    <div>
                        <h3 class="card-title mb-0">
                            <i class="fas fa-address-book mr-2"></i>
                            Datos de contacto
                        </h3>
                        <small>Información para comunicación con el proveedor.</small>
                    </div>
                </div>

                <div class="card-body">

                    <div class="info-grid">

                        <div class="info-box">
                            <span>Contacto</span>
                            <strong>
                                <i class="fas fa-user mr-1"></i>
                                {{ $proveedor->nombre_contacto ?: 'Sin contacto registrado' }}
                            </strong>
                        </div>

                        <div class="info-box">
                            <span>Teléfono</span>
                            <strong>
                                <i class="fas fa-phone mr-1"></i>
                                {{ $proveedor->telefono ?: 'Sin teléfono registrado' }}
                            </strong>
                        </div>

                        <div class="info-box info-box-wide">
                            <span>Correo electrónico</span>
                            <strong>
                                <i class="fas fa-envelope mr-1"></i>
                                {{ $proveedor->correo ?: 'Sin correo registrado' }}
                            </strong>
                        </div>

                    </div>

                </div>
            </div>

            <div class="card card-show-7h shadow-sm">
                <div class="card-header">
                    <div>
                        <h3 class="card-title mb-0">
                            <i class="fas fa-calendar-alt mr-2"></i>
                            Fechas del registro
                        </h3>
                        <small>Seguimiento de creación y baja.</small>
                    </div>
                </div>

                <div class="card-body">
                    <div class="timeline-mini">

                        <div class="timeline-item-mini">
                            <div class="timeline-icon bg-registro">
                                <i class="fas fa-plus"></i>
                            </div>
                            <div>
                                <span>Fecha de registro</span>
                                <strong>
                                    {{ $proveedor->fecha_registro ? \Carbon\Carbon::parse($proveedor->fecha_registro)->format('d/m/Y h:i A') : 'Sin fecha registrada' }}
                                </strong>
                            </div>
                        </div>

                        <div class="timeline-item-mini">
                            <div class="timeline-icon bg-baja">
                                <i class="fas fa-ban"></i>
                            </div>
                            <div>
                                <span>Fecha de baja</span>
                                <strong>
                                    {{ $proveedor->fecha_borrado ? \Carbon\Carbon::parse($proveedor->fecha_borrado)->format('d/m/Y h:i A') : 'Sin baja registrada' }}
                                </strong>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

        </div>

    </div>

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

    .proveedor-show-7h {
        color: var(--carbon-7h);
    }

    .show-hero {
        background:
            linear-gradient(135deg, rgba(122, 11, 11, .96), rgba(33, 24, 21, .94)),
            url("{{ asset('img/logo-7h-full.jpg') }}");
        background-size: cover;
        background-position: center;
        color: #fff;
        border-radius: 12px;
        overflow: hidden;
    }

    .show-hero .card-body {
        padding: 1.55rem 1.7rem;
    }

    .show-logo {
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

    .show-logo img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
    }

    .show-label {
        display: inline-block;
        color: #f3c27c;
        font-weight: 800;
        letter-spacing: .08em;
        text-transform: uppercase;
        font-size: .78rem;
        margin-bottom: .25rem;
    }

    .show-title {
        font-size: 1.9rem;
        font-weight: 900;
    }

    .show-text {
        color: rgba(255, 255, 255, .88);
        font-weight: 500;
    }

    .show-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: .75rem;
        flex-wrap: wrap;
    }

    .btn-regresar,
    .btn-editar-principal {
        height: 46px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        font-weight: 900;
        padding: 0 1rem;
    }

    .btn-regresar {
        background: rgba(255, 255, 255, .12);
        color: #fff;
        border: 1px solid rgba(255, 255, 255, .24);
    }

    .btn-regresar:hover {
        background: #fff;
        color: var(--rojo-7h);
    }

    .btn-editar-principal {
        background: var(--rojo-vivo-7h);
        border-color: var(--rojo-vivo-7h);
        color: #fff;
        box-shadow: 0 12px 24px rgba(227, 52, 69, .25);
    }

    .btn-editar-principal:hover {
        background: #c82031;
        border-color: #c82031;
        color: #fff;
    }

    .proveedor-perfil-card,
    .proveedor-resumen-card,
    .card-show-7h {
        border: 0;
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 1rem;
    }

    .perfil-box {
        background:
            linear-gradient(135deg, rgba(122, 11, 11, .96), rgba(33, 24, 21, .94));
        min-height: 310px;
        color: #fff;
        text-align: center;
        padding: 2rem 1rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .perfil-avatar {
        width: 118px;
        height: 118px;
        background: #fff;
        border-radius: 50%;
        padding: 11px;
        box-shadow: 0 16px 34px rgba(0, 0, 0, .26);
        margin-bottom: 1rem;
    }

    .perfil-avatar img {
        width: 100%;
        height: 100%;
        object-fit: contain;
    }

    .perfil-box span {
        color: #f3c27c;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .08em;
        font-size: .76rem;
    }

    .perfil-box strong {
        font-size: 1.35rem;
        font-weight: 900;
    }

    .estado-pill {
        border-radius: 999px;
        padding: .4rem .85rem;
        font-weight: 900;
    }

    .estado-pill.estado-ok {
        background: #eaf8ee;
        color: #16803a !important;
    }

    .estado-pill.estado-inactivo {
        background: #ffe8e8;
        color: var(--rojo-7h) !important;
    }

    .proveedor-nombre-box {
        background: linear-gradient(135deg, #8b0000, #dc2430);
        color: #fff;
        padding: 1rem;
    }

    .proveedor-nombre-box span {
        display: block;
        text-transform: uppercase;
        letter-spacing: .08em;
        font-size: .76rem;
        font-weight: 800;
        opacity: .85;
    }

    .proveedor-nombre-box strong {
        display: block;
        font-size: 1.25rem;
        font-weight: 900;
    }

    .proveedor-resumen-card .card-body {
        padding: 1rem;
    }

    .resumen-item {
        display: flex;
        align-items: flex-start;
        gap: .85rem;
        padding: .85rem 0;
        border-bottom: 1px solid rgba(33, 24, 21, .08);
    }

    .resumen-item:last-child {
        border-bottom: 0;
    }

    .resumen-item i {
        width: 42px;
        height: 42px;
        background: var(--marfil-7h);
        color: var(--rojo-7h);
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 auto;
    }

    .resumen-item span {
        display: block;
        color: var(--gris-7h);
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .04em;
        font-size: .76rem;
    }

    .resumen-item strong {
        display: block;
        color: var(--carbon-7h);
        font-weight: 900;
        font-size: 1.1rem;
    }

    .resumen-item small {
        font-weight: 800;
        color: var(--gris-7h);
    }

    .estado-ok-text {
        color: #16803a !important;
    }

    .estado-inactivo-text {
        color: var(--rojo-7h) !important;
    }

    .metric-card {
        min-height: 120px;
        border-radius: 12px;
        padding: 1.15rem;
        color: #fff;
        margin-bottom: 1rem;
        box-shadow: 0 12px 26px rgba(33, 24, 21, .12);
        position: relative;
        overflow: hidden;
    }

    .metric-card span {
        display: block;
        font-size: .82rem;
        text-transform: uppercase;
        letter-spacing: .04em;
        opacity: .88;
        font-weight: 700;
    }

    .metric-card strong {
        display: block;
        font-size: 1.5rem;
        line-height: 1.1;
        margin-top: .35rem;
        font-weight: 900;
    }

    .metric-card i {
        position: absolute;
        right: 1rem;
        bottom: .8rem;
        font-size: 3rem;
        opacity: .22;
    }

    .metric-red {
        background: linear-gradient(135deg, #8b0000, #dc2430);
    }

    .metric-green {
        background: linear-gradient(135deg, #176734, #28a745);
    }

    .metric-gold {
        background: linear-gradient(135deg, #8a5b24, #c9964d);
    }

    .metric-dark {
        background: linear-gradient(135deg, #211815, #4b3932);
    }

    .card-show-7h .card-header {
        background: #fff;
        border-bottom: 1px solid rgba(33, 24, 21, .08);
        padding: 1rem 1.15rem;
    }

    .card-show-7h .card-title {
        font-weight: 900;
        color: var(--carbon-7h);
    }

    .card-show-7h .card-header small {
        color: var(--gris-7h);
        font-weight: 600;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: .85rem;
    }

    .info-box {
        background: var(--marfil-7h);
        border: 1px solid rgba(33, 24, 21, .08);
        border-radius: 12px;
        padding: 1rem;
    }

    .info-box-wide {
        grid-column: 1 / -1;
    }

    .info-box span,
    .direccion-box span {
        display: block;
        color: var(--gris-7h);
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .04em;
        font-size: .76rem;
        margin-bottom: .25rem;
    }

    .info-box strong {
        color: var(--carbon-7h);
        font-weight: 900;
    }

    .direccion-box {
        background: #fffaf3;
        border-left: 4px solid var(--rojo-7h);
        border-radius: 12px;
        padding: 1rem;
    }

    .direccion-box p {
        color: var(--carbon-7h);
        font-weight: 600;
    }

    .timeline-mini {
        display: grid;
        gap: .85rem;
    }

    .timeline-item-mini {
        display: flex;
        align-items: center;
        gap: .85rem;
        background: var(--marfil-7h);
        border: 1px solid rgba(33, 24, 21, .08);
        border-radius: 12px;
        padding: 1rem;
    }

    .timeline-icon {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        color: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 auto;
    }

    .bg-registro {
        background: var(--rojo-7h);
    }

    .bg-baja {
        background: var(--carbon-7h);
    }

    .timeline-item-mini span {
        display: block;
        color: var(--gris-7h);
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .04em;
        font-size: .76rem;
    }

    .timeline-item-mini strong {
        color: var(--carbon-7h);
        font-weight: 900;
    }

    @media (max-width: 991px) {
        .show-actions {
            justify-content: flex-start;
        }
    }

    @media (max-width: 767px) {
        .show-hero .card-body {
            padding: 1.2rem;
        }

        .show-logo {
            width: 64px;
            height: 64px;
        }

        .show-title {
            font-size: 1.45rem;
        }

        .btn-regresar,
        .btn-editar-principal {
            width: 100%;
        }

        .info-grid {
            grid-template-columns: 1fr;
        }

        .info-box-wide {
            grid-column: auto;
        }
    }
</style>
<link rel="stylesheet" href="{{ asset('css/meatpoint-proveedores-v56.css') }}?v=56">
@endsection