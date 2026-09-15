@extends('adminlte::page')

@section('title', 'Mostrar Archivo')

@section('content')
<div class="container">
    <div class="row mb-3">
        <h2>{{ $asset->title }}</h2>
    </div>

    <div class="row">
        <div class="col-md-6">
            <h4>Imagen</h4>

            <img 
                src="{{ route('imageVideo', $asset->image) }}" 
                class="img-fluid rounded"
                style="max-height: 350px; object-fit: cover;"
            >
        </div>

        <div class="col-md-6">
            <h4>Video</h4>

            <video width="100%" height="350" controls>
                <source src="{{ route('fileVideo', $asset->video_path) }}" type="video/mp4">
                Tu navegador no soporta video HTML5.
            </video>
        </div>
    </div>

    <div class="row mt-3">
        <a href="{{ route('asset.index') }}" class="btn btn-secondary">
            Regresar
        </a>
    </div>
</div>
@endsection