@extends('adminlte::page')

@section('title', 'Archivos')

@section('content')
<div class="container">
    <div class="row mb-3">
        <div class="col-md-8">
            <h2>Archivos subidos - Carnicería 7 Hermanos</h2>
        </div>

        <div class="col-md-4 text-right">
            <a href="{{ route('asset.create') }}" class="btn btn-success">
                Subir archivo
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="row">
        @forelse($assets as $asset)
            <div class="col-md-4">
                <div class="card mb-3">
                    <img 
                        src="{{ route('imageVideo', $asset->image) }}" 
                        class="card-img-top" 
                        style="height: 200px; object-fit: cover;"
                    >

                    <div class="card-body">
                        <h5 class="card-title">{{ $asset->title }}</h5>

                        <a href="{{ route('asset.show', $asset->id) }}" class="btn btn-primary btn-sm">
                            Ver imagen y video
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-md-12">
                <div class="alert alert-info">
                    No hay archivos subidos.
                </div>
            </div>
        @endforelse
    </div>
</div>
@endsection