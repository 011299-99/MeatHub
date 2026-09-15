@extends('adminlte::page')

@section('title', 'Subir Archivos')

@section('content')
<div class="container">
    <div class="row mb-3">
        <h2>Subir imagen y video</h2>
    </div>

    <div class="row">
        <form action="{{ route('asset.store') }}" method="post" enctype="multipart/form-data" class="col-lg-7">
            @csrf

            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Revisa los siguientes errores:</strong>
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="form-group">
                <label for="title">Título</label>
                <input 
                    type="text" 
                    class="form-control" 
                    id="title" 
                    name="title" 
                    value="{{ old('title') }}" 
                    placeholder="Ejemplo: Promoción de carne asada"
                    required
                >
            </div>

            <div class="form-group">
                <label for="image">Imagen o miniatura</label>
                <input 
                    type="file" 
                    class="form-control" 
                    id="image" 
                    name="image"
                    accept="image/*"
                    required
                >
            </div>

            <div class="form-group">
                <label for="video_path">Archivo de video</label>
                <input 
                    type="file" 
                    class="form-control" 
                    id="video_path" 
                    name="video_path"
                    accept="video/*"
                    required
                >
            </div>

            <a href="{{ route('asset.index') }}" class="btn btn-secondary">
                Cancelar
            </a>

            <button type="submit" class="btn btn-success">
                Subir archivo
            </button>
        </form>
    </div>
</div>
@endsection