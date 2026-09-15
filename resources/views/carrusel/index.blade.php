@extends('adminlte::page')

@section('title', 'Carrusel')

@section('content')
<div class="container-fluid carrusel-page py-4">

    @if($categorias->count() > 0)

        <div class="carrusel-wrapper shadow-lg">

            <div id="carouselCategorias" class="carousel slide carousel-fade" data-ride="carousel" data-interval="4000">

                <ol class="carousel-indicators indicadores-corporativos">
                    @foreach($categorias as $index => $categoria)
                        <li 
                            data-target="#carouselCategorias" 
                            data-slide-to="{{ $index }}" 
                            class="{{ $index == 0 ? 'active' : '' }}">
                        </li>
                    @endforeach
                </ol>

                <div class="carousel-inner">

                    @foreach($categorias as $index => $categoria)
                        <div class="carousel-item {{ $index == 0 ? 'active' : '' }}">

                            <div class="slide-corporativo">

                                @if($categoria->imagen)
                                    <img 
                                        src="{{ asset('uploads/categorias/' . $categoria->imagen) }}" 
                                        class="slide-img"
                                        alt="{{ $categoria->nombre_categoria }}"
                                    >
                                @else
                                    <div class="slide-img sin-imagen"></div>
                                @endif

                                <div class="slide-sombra"></div>

                                <div class="slide-contenido">

                                    <div class="brand-box">
                                        <img 
                                            src="{{ asset('img/logo-7h-bull.png') }}" 
                                            alt="Logo Carnicería 7 Hermanos"
                                        >

                                        <div>
                                            <span>Carnicería</span>
                                            <h4>7 Hermanos</h4>
                                        </div>
                                    </div>

                                    <div class="categoria-etiqueta">
                                        Categoría destacada
                                    </div>

                                    <h1>
                                        {{ $categoria->nombre_categoria }}
                                    </h1>

                                    <p>
                                        {{ $categoria->descripcion ?? 'Productos frescos, seleccionados y de la mejor calidad para tu familia.' }}
                                    </p>

                                    <div class="beneficios">
                                        <div>
                                            <i class="fas fa-medal"></i>
                                            <span>Calidad garantizada</span>
                                        </div>

                                        <div>
                                            <i class="fas fa-drumstick-bite"></i>
                                            <span>Productos frescos</span>
                                        </div>

                                        <div>
                                            <i class="fas fa-handshake"></i>
                                            <span>Servicio confiable</span>
                                        </div>
                                    </div>

                                    <div class="botones-slide">
                                        <a href="{{ route('categorias.show', $categoria->id_categoria) }}" class="btn btn-ver-slide">
                                            Ver detalles
                                        </a>

                                        <a href="{{ route('categorias.index') }}" class="btn btn-outline-slide">
                                            Ver categorías
                                        </a>
                                    </div>

                                </div>

                                <div class="fecha-slide">
                                    <i class="fas fa-clock"></i>
                                    {{ \Carbon\Carbon::now('America/Mexico_City')->format('d/m/Y h:i:s A') }}
                                </div>

                            </div>

                        </div>
                    @endforeach

                </div>

                <a class="carousel-control-prev control-corporativo" href="#carouselCategorias" role="button" data-slide="prev">
                    <span class="carousel-control-prev-icon icono-control" aria-hidden="true"></span>
                    <span class="sr-only">Anterior</span>
                </a>

                <a class="carousel-control-next control-corporativo" href="#carouselCategorias" role="button" data-slide="next">
                    <span class="carousel-control-next-icon icono-control" aria-hidden="true"></span>
                    <span class="sr-only">Siguiente</span>
                </a>

            </div>

        </div>

    @else

        <div class="empty-carrusel shadow-sm">
            <img src="{{ asset('img/logo-7h-bull.png') }}" alt="Logo Carnicería 7 Hermanos">

            <h3>No hay categorías disponibles</h3>

            <p>
                Para mostrar el carrusel necesitas tener categorías activas con imagen registrada.
            </p>

            <a href="{{ route('categorias.index') }}" class="btn btn-danger">
                Ir a categorías
            </a>
        </div>

    @endif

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
            radial-gradient(circle at top right, rgba(178, 13, 18, .10), transparent 35%),
            linear-gradient(180deg, #fffaf3 0%, #f3eee8 100%);
    }

    .carrusel-page {
        min-height: calc(100vh - 120px);
        display: flex;
        align-items: center;
    }

    .carrusel-wrapper {
        width: 100%;
        border-radius: 22px;
        overflow: hidden;
        background: var(--carbon-7h);
        border: 1px solid rgba(33, 24, 21, .10);
    }

    .slide-corporativo {
        position: relative;
        height: 650px;
        overflow: hidden;
        background: var(--carbon-7h);
    }

    .slide-img {
        width: 100%;
        height: 650px;
        object-fit: cover;
        display: block;
        transform: scale(1.02);
        filter: brightness(82%) contrast(108%) saturate(105%);
    }

    .sin-imagen {
        background:
            linear-gradient(135deg, rgba(122, 11, 11, .95), rgba(33, 24, 21, .95)),
            url("{{ asset('img/logo-7h-full.jpg') }}");
        background-size: cover;
        background-position: center;
    }

    .slide-sombra {
        position: absolute;
        inset: 0;
        background:
            linear-gradient(
                90deg,
                rgba(20, 12, 10, .96) 0%,
                rgba(35, 20, 18, .86) 36%,
                rgba(35, 20, 18, .34) 67%,
                rgba(35, 20, 18, .12) 100%
            ),
            radial-gradient(circle at 75% 45%, rgba(178, 13, 18, .10), transparent 38%);
    }

    .slide-contenido {
        position: absolute;
        top: 50%;
        left: 6%;
        transform: translateY(-50%);
        width: 620px;
        max-width: 88%;
        color: #ffffff;
        z-index: 5;
    }

    .brand-box {
        display: inline-flex;
        align-items: center;
        gap: 14px;
        background: rgba(248, 241, 232, .95);
        color: var(--carbon-7h);
        padding: 12px 18px 12px 12px;
        border-radius: 18px;
        box-shadow: 0 20px 45px rgba(0, 0, 0, .35);
        margin-bottom: 26px;
    }

    .brand-box img {
        width: 66px;
        height: 66px;
        object-fit: contain;
        border-radius: 50%;
        background: #fff;
        padding: 5px;
    }

    .brand-box span {
        display: block;
        color: var(--vino-7h);
        font-size: .78rem;
        text-transform: uppercase;
        letter-spacing: .18em;
        font-weight: 900;
        line-height: 1;
    }

    .brand-box h4 {
        margin: 4px 0 0;
        font-size: 1.35rem;
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: .04em;
    }

    .categoria-etiqueta {
        display: inline-block;
        background: var(--rojo-7h);
        color: #fff;
        padding: 8px 16px;
        border-radius: 999px;
        font-weight: 900;
        font-size: .82rem;
        text-transform: uppercase;
        letter-spacing: .08em;
        box-shadow: 0 12px 28px rgba(178, 13, 18, .35);
    }

    .slide-contenido h1 {
        margin: 18px 0 14px;
        font-size: 5rem;
        line-height: .92;
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: .01em;
        text-shadow: 4px 4px 18px rgba(0, 0, 0, .55);
    }

    .slide-contenido p {
        font-size: 1.2rem;
        line-height: 1.55;
        color: rgba(255, 255, 255, .92);
        font-weight: 600;
        text-shadow: 2px 2px 10px rgba(0,0,0,.55);
        margin-bottom: 22px;
    }

    .beneficios {
        display: flex;
        gap: 14px;
        flex-wrap: wrap;
        margin-bottom: 28px;
    }

    .beneficios div {
        display: flex;
        align-items: center;
        gap: 9px;
        color: #f3c27c;
        font-weight: 800;
        background: rgba(248, 241, 232, .08);
        border: 1px solid rgba(248, 241, 232, .18);
        padding: 9px 12px;
        border-radius: 12px;
        backdrop-filter: blur(3px);
    }

    .beneficios i {
        font-size: 1.05rem;
    }

    .botones-slide {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .btn-ver-slide,
    .btn-outline-slide {
        min-height: 48px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        padding: 0 22px;
        font-weight: 900;
        text-transform: uppercase;
        letter-spacing: .03em;
    }

    .btn-ver-slide {
        background: var(--rojo-vivo-7h);
        color: #fff;
        border: 1px solid var(--rojo-vivo-7h);
        box-shadow: 0 14px 30px rgba(227, 52, 69, .30);
    }

    .btn-ver-slide:hover {
        background: #c82031;
        color: #fff;
        border-color: #c82031;
    }

    .btn-outline-slide {
        background: rgba(255, 255, 255, .10);
        color: #fff;
        border: 1px solid rgba(255, 255, 255, .42);
    }

    .btn-outline-slide:hover {
        background: #fff;
        color: var(--rojo-7h);
        border-color: #fff;
    }

    .fecha-slide {
        position: absolute;
        top: 28px;
        right: 34px;
        z-index: 6;
        background: rgba(33, 24, 21, .68);
        color: #fff;
        border: 1px solid rgba(255, 255, 255, .22);
        border-radius: 999px;
        padding: 10px 18px;
        font-weight: 800;
        backdrop-filter: blur(4px);
    }

    .fecha-slide i {
        color: #f3c27c;
        margin-right: 6px;
    }

    .indicadores-corporativos {
        bottom: 24px;
        margin-bottom: 0;
        z-index: 7;
    }

    .indicadores-corporativos li {
        width: 44px;
        height: 6px;
        border-radius: 999px;
        background: rgba(255, 255, 255, .55);
        border: none;
        opacity: 1;
    }

    .indicadores-corporativos .active {
        background: var(--rojo-vivo-7h);
    }

    .control-corporativo {
        width: 7%;
        z-index: 8;
    }

    .icono-control {
        width: 52px;
        height: 52px;
        background-color: rgba(33, 24, 21, .70);
        border-radius: 50%;
        background-size: 45%;
        border: 1px solid rgba(255, 255, 255, .24);
        box-shadow: 0 12px 25px rgba(0,0,0,.30);
    }

    .empty-carrusel {
        width: 100%;
        background: #fff;
        border-radius: 20px;
        padding: 60px 30px;
        text-align: center;
    }

    .empty-carrusel img {
        width: 110px;
        height: 110px;
        object-fit: contain;
        margin-bottom: 18px;
    }

    .empty-carrusel h3 {
        color: var(--carbon-7h);
        font-weight: 900;
    }

    .empty-carrusel p {
        color: var(--gris-7h);
        font-weight: 600;
    }

    @media (max-width: 991px) {
        .slide-corporativo,
        .slide-img {
            height: 560px;
        }

        .slide-contenido h1 {
            font-size: 3.8rem;
        }

        .fecha-slide {
            right: 22px;
            top: 22px;
        }
    }

    @media (max-width: 767px) {
        .carrusel-page {
            align-items: flex-start;
        }

        .slide-corporativo,
        .slide-img {
            height: 560px;
        }

        .slide-contenido {
            left: 5%;
            right: 5%;
            top: 53%;
            max-width: 90%;
        }

        .brand-box {
            padding: 9px 13px 9px 9px;
            margin-bottom: 18px;
        }

        .brand-box img {
            width: 54px;
            height: 54px;
        }

        .brand-box h4 {
            font-size: 1.05rem;
        }

        .slide-contenido h1 {
            font-size: 2.6rem;
        }

        .slide-contenido p {
            font-size: 1rem;
        }

        .beneficios {
            display: none;
        }

        .botones-slide {
            display: block;
        }

        .btn-ver-slide,
        .btn-outline-slide {
            width: 100%;
            margin-bottom: 8px;
        }

        .fecha-slide {
            position: absolute;
            top: 16px;
            right: 16px;
            font-size: .78rem;
            padding: 8px 12px;
        }

        .control-corporativo {
            width: 12%;
        }
    }
</style>
@endsection

@section('js')
<script>
    $(document).ready(function () {
        $('#carouselCategorias').carousel({
            interval: 4000,
            ride: 'carousel',
            pause: false,
            wrap: true
        });
    });
</script>
@endsection