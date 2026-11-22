@extends('adminlte::page')

@section('title', 'Categorías')

@section('content')
@php
    $totalCategorias = $categorias->count();
    $categoriasActivas = $categorias->where('estado', 'Activo')->count();
    $categoriasInactivas = $categorias->where('estado', 'Inactivo')->count();
    $categoriasConContenido = $categorias->filter(function ($categoria) {
        return $categoria->imagen || $categoria->video;
    })->count();
@endphp

<div class="container-fluid categorias-7h py-3">

    <div class="categorias-hero card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row align-items-center">

                <div class="col-lg-8 d-flex align-items-center">
                    <div class="categorias-logo mr-3">
                        <img src="{{ asset('img/logo-7h-bull.png') }}" alt="Carnicería 7 Hermanos">
                    </div>

                    <div>
                        <span class="categorias-label">Catálogos</span>
                        <h1 class="categorias-title mb-1">Categorías</h1>
                        <p class="categorias-text mb-0">
                            Organiza los productos por líneas, cortes y secciones del inventario.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 mt-3 mt-lg-0">
                    <div class="categorias-actions">
                        <a href="{{ route('pdf.categorias') }}" class="btn btn-pdf" target="iframeDescargaPDF">
                            <i class="fas fa-file-pdf mr-1"></i>
                            Categorías PDF
                        </a>

                        <a href="{{ route('categorias.create') }}" class="btn btn-nueva-categoria">
                            <i class="fas fa-plus mr-1"></i>
                            Nueva categoría
                        </a>
                    </div>

                    <iframe name="iframeDescargaPDF" style="display:none;"></iframe>
                </div>

            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm">
            <i class="fas fa-check-circle mr-1"></i>
            {{ session('success') }}

            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    <div class="row">

        <div class="col-xl-3 col-md-6">
            <div class="metric-card metric-red">
                <div>
                    <span>Total categorías</span>
                    <strong>{{ $totalCategorias }}</strong>
                    <small>Registros creados</small>
                </div>
                <i class="fas fa-tags"></i>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="metric-card metric-green">
                <div>
                    <span>Activas</span>
                    <strong>{{ $categoriasActivas }}</strong>
                    <small>Disponibles en sistema</small>
                </div>
                <i class="fas fa-check-circle"></i>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="metric-card metric-gold">
                <div>
                    <span>Con contenido</span>
                    <strong>{{ $categoriasConContenido }}</strong>
                    <small>Imagen o video</small>
                </div>
                <i class="fas fa-photo-video"></i>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="metric-card metric-dark">
                <div>
                    <span>Inactivas</span>
                    <strong>{{ $categoriasInactivas }}</strong>
                    <small>Dadas de baja</small>
                </div>
                <i class="fas fa-ban"></i>
            </div>
        </div>

    </div>

    <div class="card card-categorias shadow-sm">
        <div class="card-header">
            <div>
                <h3 class="card-title mb-0">
                    <i class="fas fa-clipboard-list mr-2"></i>
                    Lista de categorías
                </h3>
                <small>Categorías ordenadas de la más reciente a la más antigua.</small>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table tabla-categorias mb-0">
                    <thead>
                        <tr>
                            <th>Categoría</th>
                            <th class="text-center">Imagen</th>
                            <th class="text-center">Video</th>
                            <th>Descripción</th>
                            <th class="text-center">Estado</th>
                            <th>Creación</th>
                            <th>Baja</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($categorias as $categoria)
                            <tr>
                                <td>
                                    <div class="categoria-info">
                                        <div class="categoria-icon">
                                            <i class="fas fa-tag"></i>
                                        </div>

                                        <div>
                                            <strong>{{ $categoria->nombre_categoria }}</strong>
                                            <br>
                                            <small>Folio #{{ str_pad($categoria->id_categoria, 4, '0', STR_PAD_LEFT) }}</small>
                                        </div>
                                    </div>
                                </td>

                                <td class="text-center">
                                    @if($categoria->imagen)
                                        <div class="media-thumb">
                                            <img src="{{ asset('uploads/categorias/' . $categoria->imagen) }}" alt="{{ $categoria->nombre_categoria }}">
                                        </div>
                                    @else
                                        <span class="sin-contenido">
                                            <i class="fas fa-image mr-1"></i>
                                            Sin imagen
                                        </span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    @if($categoria->video)
                                        <div class="video-thumb">
                                            <video controls>
                                                <source src="{{ asset('uploads/categorias/videos/' . $categoria->video) }}" type="video/mp4">
                                            </video>
                                        </div>
                                    @else
                                        <span class="sin-contenido">
                                            <i class="fas fa-video mr-1"></i>
                                            Sin video
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <span class="descripcion-cell">
                                        {{ \Illuminate\Support\Str::limit($categoria->descripcion ?: 'Sin descripción registrada', 70) }}
                                    </span>
                                </td>

                                <td class="text-center">
                                    @if($categoria->estado == 'Activo')
                                        <span class="estado-badge estado-ok">
                                            <i class="fas fa-check mr-1"></i>
                                            Activo
                                        </span>
                                    @else
                                        <span class="estado-badge estado-inactivo">
                                            <i class="fas fa-ban mr-1"></i>
                                            Inactivo
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <strong>
                                        {{ $categoria->fecha_creacion ? \Carbon\Carbon::parse($categoria->fecha_creacion)->format('d/m/Y') : 'Sin fecha' }}
                                    </strong>
                                    <br>
                                    <small class="text-muted">
                                        {{ $categoria->fecha_creacion ? \Carbon\Carbon::parse($categoria->fecha_creacion)->format('h:i A') : '' }}
                                    </small>
                                </td>

                                <td>
                                    @if($categoria->fecha_borrado)
                                        <strong>{{ \Carbon\Carbon::parse($categoria->fecha_borrado)->format('d/m/Y') }}</strong>
                                        <br>
                                        <small class="text-muted">{{ \Carbon\Carbon::parse($categoria->fecha_borrado)->format('h:i A') }}</small>
                                    @else
                                        <span class="sin-baja">Sin baja</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <div class="acciones-categoria">
                                        <a href="{{ route('categorias.show', $categoria->id_categoria) }}" class="btn btn-ver btn-sm">
                                            <i class="fas fa-eye"></i>
                                        </a>

                                        <a href="{{ route('categorias.edit', $categoria->id_categoria) }}" class="btn btn-editar btn-sm">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        @if($categoria->estado == 'Activo')
                                            <button
                                                type="button"
                                                class="btn btn-eliminar btn-sm btnAbrirEliminar"
                                                data-id="{{ $categoria->id_categoria }}"
                                                data-nombre="{{ $categoria->nombre_categoria }}"
                                            >
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        @else
                                            <button type="button" class="btn btn-inactivo btn-sm" disabled>
                                                <i class="fas fa-ban"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8">
                                    <div class="empty-state text-center py-5">
                                        <i class="fas fa-tags"></i>
                                        <h5 class="mt-3 mb-1">No hay categorías registradas</h5>
                                        <p class="text-muted mb-3">
                                            Agrega categorías para organizar mejor el inventario.
                                        </p>

                                        <a href="{{ route('categorias.create') }}" class="btn btn-nueva-categoria">
                                            <i class="fas fa-plus mr-1"></i>
                                            Registrar categoría
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<div class="modal fade" id="modalEliminarCategoria" tabindex="-1" role="dialog" aria-labelledby="modalEliminarCategoriaLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <form id="formEliminarCategoria" method="POST">
            @csrf
            @method('DELETE')

            <div class="modal-content modal-7h">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalEliminarCategoriaLabel">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        Dar de baja categoría
                    </h5>

                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <p class="mb-2">
                        ¿Seguro que deseas dar de baja esta categoría?
                    </p>

                    <div class="categoria-modal-nombre" id="nombreCategoria"></div>

                    <p class="text-muted mb-0 mt-3">
                        El registro no se eliminará físicamente. Solo cambiará su estado a
                        <strong>Inactivo</strong> y se guardará la fecha de baja.
                    </p>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-cancelar" data-dismiss="modal">
                        Cancelar
                    </button>

                    <button type="submit" class="btn btn-confirmar-baja">
                        <i class="fas fa-ban mr-1"></i>
                        Dar de baja
                    </button>
                </div>
            </div>
        </form>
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

    .categorias-7h {
        color: var(--carbon-7h);
    }

    .categorias-hero {
        background:
            linear-gradient(135deg, rgba(122, 11, 11, .96), rgba(33, 24, 21, .94)),
            url("{{ asset('img/logo-7h-full.jpg') }}");
        background-size: cover;
        background-position: center;
        color: #fff;
        border-radius: 12px;
        overflow: hidden;
    }

    .categorias-hero .card-body {
        padding: 1.55rem 1.7rem;
    }

    .categorias-logo {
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

    .categorias-logo img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
    }

    .categorias-label {
        display: inline-block;
        color: #f3c27c;
        font-weight: 800;
        letter-spacing: .08em;
        text-transform: uppercase;
        font-size: .78rem;
        margin-bottom: .25rem;
    }

    .categorias-title {
        font-size: 1.9rem;
        font-weight: 900;
    }

    .categorias-text {
        color: rgba(255, 255, 255, .88);
        font-weight: 500;
    }

    .categorias-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: .75rem;
        flex-wrap: wrap;
    }

    .btn-pdf,
    .btn-nueva-categoria {
        height: 46px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        font-weight: 900;
        padding: 0 1rem;
    }

    .btn-pdf {
        background: rgba(255, 255, 255, .12);
        color: #fff;
        border: 1px solid rgba(255, 255, 255, .24);
    }

    .btn-pdf:hover {
        background: #fff;
        color: var(--rojo-7h);
    }

    .btn-nueva-categoria {
        background: var(--rojo-vivo-7h);
        border-color: var(--rojo-vivo-7h);
        color: #fff;
        box-shadow: 0 12px 24px rgba(227, 52, 69, .25);
    }

    .btn-nueva-categoria:hover {
        background: #c82031;
        border-color: #c82031;
        color: #fff;
    }

    .metric-card {
        min-height: 125px;
        border-radius: 12px;
        padding: 1.15rem;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1rem;
        box-shadow: 0 12px 26px rgba(33, 24, 21, .12);
        overflow: hidden;
    }

    .metric-card span {
        display: block;
        font-size: .85rem;
        text-transform: uppercase;
        letter-spacing: .04em;
        opacity: .88;
        font-weight: 700;
    }

    .metric-card strong {
        display: block;
        font-size: 1.85rem;
        line-height: 1.1;
        margin: .35rem 0;
        font-weight: 900;
    }

    .metric-card small {
        opacity: .86;
        font-weight: 600;
    }

    .metric-card > i {
        font-size: 3.2rem;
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

    .card-categorias {
        border: 0;
        border-radius: 12px;
        overflow: hidden;
    }

    .card-categorias .card-header {
        background: #fff;
        border-bottom: 1px solid rgba(33, 24, 21, .08);
        padding: 1rem 1.15rem;
    }

    .card-categorias .card-title {
        font-weight: 900;
        color: var(--carbon-7h);
    }

    .card-categorias .card-header small {
        color: var(--gris-7h);
        font-weight: 600;
    }

    .tabla-categorias thead th {
        background: var(--carbon-7h);
        color: #fff;
        border-color: rgba(255, 255, 255, .08);
        font-size: .78rem;
        text-transform: uppercase;
        letter-spacing: .04em;
        vertical-align: middle;
        white-space: nowrap;
    }

    .tabla-categorias td {
        vertical-align: middle;
        border-color: rgba(33, 24, 21, .08);
        white-space: nowrap;
    }

    .tabla-categorias tbody tr:nth-child(even) {
        background: #fffaf3;
    }

    .tabla-categorias tbody tr:hover {
        background: #fff2e4;
    }

    .categoria-info {
        display: flex;
        align-items: center;
        gap: .85rem;
        min-width: 230px;
    }

    .categoria-info strong {
        color: var(--carbon-7h);
        font-weight: 900;
    }

    .categoria-info small {
        color: var(--gris-7h);
        font-weight: 700;
    }

    .categoria-icon {
        width: 44px;
        height: 44px;
        border-radius: 11px;
        background: var(--marfil-7h);
        color: var(--rojo-7h);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 auto;
        font-size: 1.15rem;
    }

    .media-thumb {
        width: 84px;
        height: 62px;
        border-radius: 10px;
        overflow: hidden;
        border: 1px solid rgba(33, 24, 21, .08);
        background: var(--marfil-7h);
        margin: 0 auto;
    }

    .media-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .video-thumb {
        width: 122px;
        height: 70px;
        border-radius: 10px;
        overflow: hidden;
        border: 1px solid rgba(33, 24, 21, .08);
        background: #111;
        margin: 0 auto;
    }

    .video-thumb video {
        width: 100%;
        height: 100%;
        display: block;
        object-fit: cover;
    }

    .sin-contenido,
    .sin-baja {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: var(--marfil-7h);
        color: var(--gris-7h);
        border: 1px solid rgba(33, 24, 21, .08);
        border-radius: 999px;
        padding: .35rem .7rem;
        font-weight: 800;
        font-size: .8rem;
    }

    .descripcion-cell {
        display: inline-block;
        max-width: 280px;
        color: var(--gris-7h);
        font-weight: 600;
        white-space: normal;
    }

    .estado-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 999px;
        padding: .38rem .7rem;
        font-weight: 800;
        font-size: .82rem;
    }

    .estado-ok {
        background: #eaf8ee;
        color: #16803a;
    }

    .estado-inactivo {
        background: #ffe8e8;
        color: var(--rojo-7h);
    }

    .acciones-categoria {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: .35rem;
    }

    .acciones-categoria .btn {
        width: 35px;
        height: 35px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 900;
    }

    .btn-ver {
        background: var(--carbon-7h);
        border-color: var(--carbon-7h);
        color: #fff;
    }

    .btn-editar {
        background: var(--dorado-7h);
        border-color: var(--dorado-7h);
        color: #fff;
    }

    .btn-eliminar {
        background: #fff0f0;
        border: 1px solid rgba(178, 13, 18, .18);
        color: var(--rojo-7h);
    }

    .btn-inactivo {
        background: #e5e5e5;
        border-color: #e5e5e5;
        color: #777;
    }

    .btn-ver:hover,
    .btn-editar:hover,
    .btn-eliminar:hover {
        background: var(--rojo-7h);
        border-color: var(--rojo-7h);
        color: #fff;
    }

    .empty-state i {
        font-size: 3rem;
        color: var(--rojo-7h);
    }

    .empty-state h5 {
        font-weight: 900;
        color: var(--carbon-7h);
    }

    .modal-7h {
        border: 0;
        border-radius: 14px;
        overflow: hidden;
    }

    .modal-7h .modal-header {
        background: linear-gradient(135deg, #8b0000, #dc2430);
        color: #fff;
        border-bottom: 0;
    }

    .modal-7h .modal-title {
        font-weight: 900;
    }

    .categoria-modal-nombre {
        background: var(--marfil-7h);
        border: 1px solid rgba(33, 24, 21, .08);
        border-radius: 10px;
        padding: .85rem 1rem;
        color: var(--rojo-7h);
        font-weight: 900;
    }

    .btn-cancelar {
        background: #fff;
        border: 1px solid rgba(33, 24, 21, .12);
        color: var(--carbon-7h);
        border-radius: 9px;
        font-weight: 800;
    }

    .btn-confirmar-baja {
        background: var(--rojo-7h);
        border-color: var(--rojo-7h);
        color: #fff;
        border-radius: 9px;
        font-weight: 900;
    }

    .btn-confirmar-baja:hover {
        background: #90090d;
        border-color: #90090d;
        color: #fff;
    }

    @media (max-width: 991px) {
        .categorias-actions {
            justify-content: flex-start;
        }
    }

    @media (max-width: 767px) {
        .categorias-hero .card-body {
            padding: 1.2rem;
        }

        .categorias-logo {
            width: 64px;
            height: 64px;
        }

        .categorias-title {
            font-size: 1.45rem;
        }

        .btn-pdf,
        .btn-nueva-categoria {
            width: 100%;
        }

        .metric-card strong {
            font-size: 1.55rem;
        }
    }
</style>
<link rel="stylesheet" href="{{ asset('css/meatpoint-categorias-v55.css') }}?v=55">
@endsection

@section('js')
<script>
    document.querySelectorAll('.btnAbrirEliminar').forEach(function (boton) {
        boton.addEventListener('click', function () {
            const id = this.getAttribute('data-id');
            const nombre = this.getAttribute('data-nombre');

            document.getElementById('nombreCategoria').innerText = nombre;
            document.getElementById('formEliminarCategoria').action = '{{ url('/categorias') }}/' + id;

            $('#modalEliminarCategoria').modal('show');
        });
    });
</script>
@endsection