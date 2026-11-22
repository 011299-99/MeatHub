@extends('adminlte::page')

@section('title', 'Detalle de categoría')

@section('content')
@php
    $estadoActivo = $categoria->estado == 'Activo';
    $tieneContenido = $categoria->imagen || $categoria->video;
@endphp

<div class="container-fluid categoria-show-7h py-3">

    <div class="show-hero card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row align-items-center">

                <div class="col-lg-8 d-flex align-items-center">
                    <div class="show-logo mr-3">
                        <img src="{{ asset('img/logo-7h-bull.png') }}" alt="Carnicería 7 Hermanos">
                    </div>

                    <div>
                        <span class="show-label">Ficha de categoría</span>
                        <h1 class="show-title mb-1">{{ $categoria->nombre_categoria }}</h1>
                        <p class="show-text mb-0">
                            Información, contenido visual y estado de la categoría.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 mt-3 mt-lg-0">
                    <div class="show-actions">
                        <a href="{{ route('categorias.index') }}" class="btn btn-regresar">
                            <i class="fas fa-arrow-left mr-1"></i>
                            Regresar
                        </a>

                        <a href="{{ route('categorias.edit', $categoria->id_categoria) }}" class="btn btn-editar-principal">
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

            <div class="card categoria-imagen-card shadow-sm">
                <div class="imagen-box">
                    @if($categoria->imagen)
                        <img src="{{ asset('uploads/categorias/' . $categoria->imagen) }}" alt="{{ $categoria->nombre_categoria }}">
                    @else
                        <div class="sin-imagen">
                            <img src="{{ asset('img/logo-7h-bull.png') }}" alt="Sin imagen">
                            <span>Sin imagen registrada</span>
                        </div>
                    @endif
                </div>

                <div class="categoria-nombre-box">
                    <span>Categoría</span>
                    <strong>{{ $categoria->nombre_categoria }}</strong>
                </div>
            </div>

            <div class="card categoria-resumen-card shadow-sm">
                <div class="card-body">

                    <div class="resumen-item">
                        <i class="fas fa-hashtag"></i>
                        <div>
                            <span>Folio</span>
                            <strong>#{{ str_pad($categoria->id_categoria, 4, '0', STR_PAD_LEFT) }}</strong>
                        </div>
                    </div>

                    <div class="resumen-item">
                        <i class="fas fa-toggle-on"></i>
                        <div>
                            <span>Estado</span>

                            @if($estadoActivo)
                                <strong class="estado-ok">Activo</strong>
                                <small>Disponible en sistema</small>
                            @else
                                <strong class="estado-inactivo">Inactivo</strong>
                                <small>Categoría dada de baja</small>
                            @endif
                        </div>
                    </div>

                    <div class="resumen-item">
                        <i class="fas fa-photo-video"></i>
                        <div>
                            <span>Contenido</span>
                            <strong>{{ $tieneContenido ? 'Registrado' : 'Sin contenido' }}</strong>
                            <small>Imagen o video</small>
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
                        <strong>#{{ str_pad($categoria->id_categoria, 4, '0', STR_PAD_LEFT) }}</strong>
                        <i class="fas fa-tag"></i>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="metric-card {{ $estadoActivo ? 'metric-green' : 'metric-dark' }}">
                        <span>Estado</span>
                        <strong>{{ $categoria->estado }}</strong>
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="metric-card metric-gold">
                        <span>Contenido</span>
                        <strong>{{ $tieneContenido ? 'Sí' : 'No' }}</strong>
                        <i class="fas fa-photo-video"></i>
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
                        <small>Datos principales de la categoría.</small>
                    </div>
                </div>

                <div class="card-body">

                    <div class="descripcion-box">
                        <span>Descripción</span>
                        <p class="mb-0">
                            {{ $categoria->descripcion ?: 'Sin descripción registrada.' }}
                        </p>
                    </div>

                    <div class="info-grid mt-4">

                        <div class="info-box">
                            <span>Imagen</span>
                            <strong>
                                <i class="fas fa-image mr-1"></i>
                                {{ $categoria->imagen ? 'Registrada' : 'Sin imagen' }}
                            </strong>
                        </div>

                        <div class="info-box">
                            <span>Video</span>
                            <strong>
                                <i class="fas fa-video mr-1"></i>
                                {{ $categoria->video ? 'Registrado' : 'Sin video' }}
                            </strong>
                        </div>

                        <div class="info-box">
                            <span>Estado</span>

                            @if($estadoActivo)
                                <strong class="estado-ok">
                                    <i class="fas fa-check-circle mr-1"></i>
                                    Activo
                                </strong>
                            @else
                                <strong class="estado-inactivo">
                                    <i class="fas fa-ban mr-1"></i>
                                    Inactivo
                                </strong>
                            @endif
                        </div>

                        <div class="info-box">
                            <span>Identificador</span>
                            <strong>
                                <i class="fas fa-hashtag mr-1"></i>
                                {{ $categoria->id_categoria }}
                            </strong>
                        </div>

                    </div>

                </div>
            </div>

            <div class="card card-show-7h shadow-sm">
                <div class="card-header">
                    <div>
                        <h3 class="card-title mb-0">
                            <i class="fas fa-video mr-2"></i>
                            Video de la categoría
                        </h3>
                        <small>Material audiovisual asociado.</small>
                    </div>
                </div>

                <div class="card-body">
                    @if($categoria->video)
                        <div class="video-box">
                            <video controls>
                                <source src="{{ asset('uploads/categorias/videos/' . $categoria->video) }}" type="video/mp4">
                                Tu navegador no soporta video HTML5.
                            </video>
                        </div>
                    @else
                        <div class="empty-media">
                            <i class="fas fa-video"></i>
                            <h5>Sin video registrado</h5>
                            <p class="mb-0">Puedes agregar un video desde la edición de la categoría.</p>
                        </div>
                    @endif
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
                                <span>Fecha de creación</span>
                                <strong>
                                    {{ $categoria->fecha_creacion ? \Carbon\Carbon::parse($categoria->fecha_creacion)->format('d/m/Y h:i A') : 'Sin fecha registrada' }}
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
                                    {{ $categoria->fecha_borrado ? \Carbon\Carbon::parse($categoria->fecha_borrado)->format('d/m/Y h:i A') : 'Sin baja registrada' }}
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

    .categoria-show-7h {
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

    .categoria-imagen-card,
    .categoria-resumen-card,
    .card-show-7h {
        border: 0;
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 1rem;
    }

    .imagen-box {
        background: linear-gradient(180deg, #fffaf3, #f8f1e8);
        min-height: 360px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1rem;
    }

    .imagen-box > img {
        width: 100%;
        max-height: 340px;
        object-fit: contain;
        border-radius: 10px;
    }

    .sin-imagen {
        text-align: center;
        color: var(--gris-7h);
        font-weight: 800;
    }

    .sin-imagen img {
        width: 110px;
        display: block;
        margin: 0 auto 1rem;
    }

    .categoria-nombre-box {
        background: linear-gradient(135deg, #8b0000, #dc2430);
        color: #fff;
        padding: 1rem;
    }

    .categoria-nombre-box span {
        display: block;
        text-transform: uppercase;
        letter-spacing: .08em;
        font-size: .76rem;
        font-weight: 800;
        opacity: .85;
    }

    .categoria-nombre-box strong {
        display: block;
        font-size: 1.35rem;
        font-weight: 900;
    }

    .categoria-resumen-card .card-body {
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

    .estado-ok {
        color: #16803a !important;
    }

    .estado-inactivo {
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

    .descripcion-box {
        background: #fffaf3;
        border-left: 4px solid var(--rojo-7h);
        border-radius: 12px;
        padding: 1rem;
    }

    .descripcion-box span,
    .info-box span {
        display: block;
        color: var(--gris-7h);
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .04em;
        font-size: .76rem;
        margin-bottom: .25rem;
    }

    .descripcion-box p {
        color: var(--carbon-7h);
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

    .info-box strong {
        color: var(--carbon-7h);
        font-weight: 900;
    }

    .video-box {
        background: var(--carbon-7h);
        border-radius: 12px;
        overflow: hidden;
    }

    .video-box video {
        width: 100%;
        max-height: 420px;
        display: block;
    }

    .empty-media {
        background: var(--marfil-7h);
        border: 1px solid rgba(33, 24, 21, .08);
        border-radius: 12px;
        text-align: center;
        padding: 2rem 1rem;
        color: var(--gris-7h);
        font-weight: 700;
    }

    .empty-media i {
        font-size: 2.5rem;
        color: var(--rojo-7h);
        margin-bottom: .75rem;
    }

    .empty-media h5 {
        color: var(--carbon-7h);
        font-weight: 900;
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

        .imagen-box {
            min-height: 260px;
        }
    }
</style>
<link rel="stylesheet" href="{{ asset('css/meatpoint-categorias-v55.css') }}?v=55">
@endsection