@extends('adminlte::page')

@section('title', 'Editar categoría')

@section('content')
<div class="container-fluid categoria-form-7h py-3">

    <div class="form-hero card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row align-items-center">

                <div class="col-lg-8 d-flex align-items-center">
                    <div class="form-logo mr-3">
                        <img src="{{ asset('img/logo-7h-bull.png') }}" alt="Carnicería 7 Hermanos">
                    </div>

                    <div>
                        <span class="form-label-hero">Catálogos</span>
                        <h1 class="form-title mb-1">Editar categoría</h1>
                        <p class="form-text mb-0">
                            Actualiza la información, contenido visual y estado de la categoría.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 mt-3 mt-lg-0">
                    <div class="form-actions">
                        <a href="{{ route('categorias.index') }}" class="btn btn-regresar">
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
                Revisa los datos de la categoría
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

    <form action="{{ route('categorias.update', $categoria->id_categoria) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row">

            <div class="col-xl-8">

                <div class="card card-form-7h shadow-sm">
                    <div class="card-header">
                        <div>
                            <h3 class="card-title mb-0">
                                <i class="fas fa-tag mr-2"></i>
                                Información de la categoría
                            </h3>
                            <small>Nombre, descripción y estado dentro del sistema.</small>
                        </div>
                    </div>

                    <div class="card-body">

                        <div class="form-group">
                            <label for="nombre_categoria">
                                <i class="fas fa-tags mr-1"></i>
                                Nombre de la categoría
                            </label>
                            <input
                                type="text"
                                class="form-control @error('nombre_categoria') is-invalid @enderror"
                                id="nombre_categoria"
                                name="nombre_categoria"
                                value="{{ old('nombre_categoria', $categoria->nombre_categoria) }}"
                                required
                            >

                            @error('nombre_categoria')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="descripcion">
                                <i class="fas fa-align-left mr-1"></i>
                                Descripción
                            </label>
                            <textarea
                                class="form-control @error('descripcion') is-invalid @enderror"
                                id="descripcion"
                                name="descripcion"
                                rows="5"
                            >{{ old('descripcion', $categoria->descripcion) }}</textarea>

                            @error('descripcion')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mb-0">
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
                                <option value="Activo" @selected(old('estado', $categoria->estado) == 'Activo')>Activo</option>
                                <option value="Inactivo" @selected(old('estado', $categoria->estado) == 'Inactivo')>Inactivo</option>
                            </select>

                            @error('estado')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>
                </div>

                <div class="card card-form-7h shadow-sm">
                    <div class="card-header">
                        <div>
                            <h3 class="card-title mb-0">
                                <i class="fas fa-photo-video mr-2"></i>
                                Contenido visual
                            </h3>
                            <small>Imagen y video opcionales para mostrar la categoría.</small>
                        </div>
                    </div>

                    <div class="card-body">

                        <div class="row">

                            <div class="col-md-6">
                                <div class="form-group mb-md-0">
                                    <label for="imagen">
                                        <i class="fas fa-image mr-1"></i>
                                        Cambiar imagen
                                    </label>
                                    <input
                                        type="file"
                                        class="form-control-file @error('imagen') is-invalid @enderror"
                                        id="imagen"
                                        name="imagen"
                                        accept="image/*"
                                    >

                                    <small class="form-text text-muted">
                                        Si no seleccionas imagen nueva, se conserva la actual.
                                    </small>

                                    @error('imagen')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-0">
                                    <label for="video">
                                        <i class="fas fa-video mr-1"></i>
                                        Cambiar video
                                    </label>
                                    <input
                                        type="file"
                                        class="form-control-file @error('video') is-invalid @enderror"
                                        id="video"
                                        name="video"
                                        accept="video/*"
                                    >

                                    <small class="form-text text-muted">
                                        Si no seleccionas video nuevo, se conserva el actual.
                                    </small>

                                    @error('video')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                        </div>

                    </div>
                </div>

            </div>

            <div class="col-xl-4">

                <div class="card card-form-7h media-card shadow-sm">
                    <div class="card-header">
                        <div>
                            <h3 class="card-title mb-0">
                                <i class="fas fa-eye mr-2"></i>
                                Vista previa
                            </h3>
                            <small>Contenido actual o nuevo seleccionado.</small>
                        </div>
                    </div>

                    <div class="card-body">

                        <div class="preview-box mb-3">
                            @if($categoria->imagen)
                                <img id="previewImagen" src="{{ asset('uploads/categorias/' . $categoria->imagen) }}" alt="Imagen actual">
                            @else
                                <img id="previewImagen" src="{{ asset('img/logo-7h-bull.png') }}" alt="Sin imagen">
                            @endif

                            <div class="preview-text">
                                {{ $categoria->imagen ? 'Imagen actual' : 'Sin imagen' }}
                            </div>
                        </div>

                        <div class="video-preview-box mb-3" id="videoPreviewBox">
                            @if($categoria->video)
                                <video id="previewVideo" controls>
                                    <source src="{{ asset('uploads/categorias/videos/' . $categoria->video) }}" type="video/mp4">
                                </video>

                                <div id="videoEmpty" class="video-empty d-none">
                                    <i class="fas fa-video"></i>
                                    <span>Sin video seleccionado</span>
                                </div>
                            @else
                                <video id="previewVideo" class="d-none" controls></video>

                                <div id="videoEmpty" class="video-empty">
                                    <i class="fas fa-video"></i>
                                    <span>Sin video registrado</span>
                                </div>
                            @endif
                        </div>

                        <div class="form-summary">
                            <div>
                                <span>Categoría</span>
                                <strong id="resumenNombre">Sin nombre</strong>
                            </div>

                            <div>
                                <span>Estado</span>
                                <strong id="resumenEstado">Activo</strong>
                            </div>

                            <div>
                                <span>Imagen</span>
                                <strong id="resumenImagen">{{ $categoria->imagen ? 'Actual' : 'No registrada' }}</strong>
                            </div>

                            <div>
                                <span>Video</span>
                                <strong id="resumenVideo">{{ $categoria->video ? 'Actual' : 'No registrado' }}</strong>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-guardar btn-block mt-3">
                            <i class="fas fa-save mr-1"></i>
                            Actualizar categoría
                        </button>

                        <a href="{{ route('categorias.index') }}" class="btn btn-cancelar btn-block">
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

    .categoria-form-7h {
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

    .media-card {
        position: sticky;
        top: 1rem;
    }

    .preview-box {
        background: linear-gradient(180deg, #fffaf3, #f8f1e8);
        border: 1px solid rgba(33, 24, 21, .08);
        border-radius: 14px;
        min-height: 220px;
        padding: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }

    .preview-box img {
        max-width: 100%;
        max-height: 190px;
        object-fit: contain;
        display: block;
    }

    .preview-text {
        position: absolute;
        left: 1rem;
        bottom: 1rem;
        background: rgba(33, 24, 21, .82);
        color: #fff;
        border-radius: 999px;
        padding: .35rem .75rem;
        font-weight: 800;
        font-size: .78rem;
    }

    .video-preview-box {
        background: var(--carbon-7h);
        border-radius: 14px;
        min-height: 170px;
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
        border: 1px solid rgba(33, 24, 21, .08);
    }

    .video-preview-box video {
        width: 100%;
        max-height: 220px;
        display: block;
    }

    .video-empty {
        color: rgba(255, 255, 255, .78);
        text-align: center;
        font-weight: 800;
    }

    .video-empty i {
        display: block;
        font-size: 2rem;
        margin-bottom: .5rem;
        color: #f3c27c;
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

        .media-card {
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

        .preview-box {
            min-height: 190px;
        }
    }
</style>
<link rel="stylesheet" href="{{ asset('css/meatpoint-categorias-v55.css') }}?v=55">
@endsection

@section('js')
<script>
    const nombreInput = document.getElementById('nombre_categoria');
    const estadoInput = document.getElementById('estado');
    const imagenInput = document.getElementById('imagen');
    const videoInput = document.getElementById('video');

    const previewImagen = document.getElementById('previewImagen');
    const previewVideo = document.getElementById('previewVideo');
    const videoEmpty = document.getElementById('videoEmpty');

    const resumenNombre = document.getElementById('resumenNombre');
    const resumenEstado = document.getElementById('resumenEstado');
    const resumenImagen = document.getElementById('resumenImagen');
    const resumenVideo = document.getElementById('resumenVideo');

    imagenInput.addEventListener('change', function () {
        if (this.files && this.files[0]) {
            const reader = new FileReader();

            reader.onload = function (event) {
                previewImagen.src = event.target.result;
            };

            reader.readAsDataURL(this.files[0]);
            resumenImagen.innerText = this.files[0].name;
        } else {
            resumenImagen.innerText = '{{ $categoria->imagen ? 'Actual' : 'No registrada' }}';
        }
    });

    videoInput.addEventListener('change', function () {
        if (this.files && this.files[0]) {
            const videoUrl = URL.createObjectURL(this.files[0]);

            previewVideo.src = videoUrl;
            previewVideo.classList.remove('d-none');
            videoEmpty.classList.add('d-none');
            resumenVideo.innerText = this.files[0].name;
        } else {
            resumenVideo.innerText = '{{ $categoria->video ? 'Actual' : 'No registrado' }}';
        }
    });

    function actualizarResumen() {
        resumenNombre.innerText = nombreInput.value.trim() || 'Sin nombre';
        resumenEstado.innerText = estadoInput.value || 'Activo';
    }

    nombreInput.addEventListener('input', actualizarResumen);
    estadoInput.addEventListener('change', actualizarResumen);

    actualizarResumen();
</script>
@endsection