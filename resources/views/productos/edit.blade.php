@extends('adminlte::page')

@section('title', 'Editar producto')

@section('content')
<div class="container-fluid producto-form-7h py-3">

    <div class="form-hero card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row align-items-center">

                <div class="col-lg-8 d-flex align-items-center">
                    <div class="form-logo mr-3">
                        <img src="{{ asset('img/logo-7h-bull.png') }}" alt="Carnicería 7 Hermanos">
                    </div>

                    <div>
                        <span class="form-label-hero">Inventario</span>
                        <h1 class="form-title mb-1">Editar producto</h1>
                        <p class="form-text mb-0">
                            Actualiza la información, precio, stock e imagen del producto.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 mt-3 mt-lg-0">
                    <div class="form-actions">
                        <a href="{{ route('productos.index') }}" class="btn btn-regresar">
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
                Revisa los datos del producto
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

    <form action="{{ route('productos.update', $producto->id_producto) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row">

            <div class="col-xl-8">

                <div class="card card-form-7h shadow-sm">
                    <div class="card-header">
                        <div>
                            <h3 class="card-title mb-0">
                                <i class="fas fa-box-open mr-2"></i>
                                Información del producto
                            </h3>
                            <small>Nombre, descripción, categoría y proveedor.</small>
                        </div>
                    </div>

                    <div class="card-body">

                        <div class="form-group">
                            <label for="nombre_producto">
                                <i class="fas fa-drumstick-bite mr-1"></i>
                                Nombre del producto
                            </label>
                            <input
                                type="text"
                                class="form-control @error('nombre_producto') is-invalid @enderror"
                                id="nombre_producto"
                                name="nombre_producto"
                                value="{{ old('nombre_producto', $producto->nombre_producto) }}"
                                required
                            >

                            @error('nombre_producto')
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
                                rows="4"
                            >{{ old('descripcion', $producto->descripcion) }}</textarea>

                            @error('descripcion')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="row">

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="id_categoria">
                                        <i class="fas fa-tag mr-1"></i>
                                        Categoría
                                    </label>
                                    <select
                                        class="form-control @error('id_categoria') is-invalid @enderror"
                                        id="id_categoria"
                                        name="id_categoria"
                                        required
                                    >
                                        <option value="">Selecciona una categoría</option>
                                        @foreach($categorias as $categoria)
                                            <option value="{{ $categoria->id_categoria }}" @selected(old('id_categoria', $producto->id_categoria) == $categoria->id_categoria)>
                                                {{ $categoria->nombre_categoria }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('id_categoria')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="id_proveedor">
                                        <i class="fas fa-truck mr-1"></i>
                                        Proveedor
                                    </label>
                                    <select
                                        class="form-control @error('id_proveedor') is-invalid @enderror"
                                        id="id_proveedor"
                                        name="id_proveedor"
                                        required
                                    >
                                        <option value="">Selecciona un proveedor</option>
                                        @foreach($proveedores as $proveedor)
                                            <option value="{{ $proveedor->id_proveedor }}" @selected(old('id_proveedor', $producto->id_proveedor) == $proveedor->id_proveedor)>
                                                {{ $proveedor->nombre_proveedor }}
                                            </option>
                                        @endforeach
                                    </select>

                                    @error('id_proveedor')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                        </div>

                    </div>
                </div>

                <div class="card card-form-7h shadow-sm">
                    <div class="card-header">
                        <div>
                            <h3 class="card-title mb-0">
                                <i class="fas fa-warehouse mr-2"></i>
                                Inventario y precio
                            </h3>
                            <small>Precio de venta, stock disponible y punto mínimo.</small>
                        </div>
                    </div>

                    <div class="card-body">

                        <div class="row">

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="precio_kg">
                                        <i class="fas fa-dollar-sign mr-1"></i>
                                        Precio
                                    </label>

                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">$</span>
                                        </div>

                                        <input
                                            type="number"
                                            step="0.01"
                                            min="0"
                                            class="form-control @error('precio_kg') is-invalid @enderror"
                                            id="precio_kg"
                                            name="precio_kg"
                                            value="{{ old('precio_kg', $producto->precio_kg) }}"
                                            required
                                        >
                                    </div>

                                    @error('precio_kg')
                                        <span class="invalid-feedback d-block">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="stock_kg">
                                        <i class="fas fa-boxes mr-1"></i>
                                        Stock disponible
                                    </label>
                                    <input
                                        type="number"
                                        step="0.01"
                                        min="0"
                                        class="form-control @error('stock_kg') is-invalid @enderror"
                                        id="stock_kg"
                                        name="stock_kg"
                                        value="{{ old('stock_kg', $producto->stock_kg) }}"
                                        required
                                    >

                                    @error('stock_kg')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="stock_minimo">
                                        <i class="fas fa-exclamation-triangle mr-1"></i>
                                        Stock mínimo
                                    </label>
                                    <input
                                        type="number"
                                        step="0.01"
                                        min="0"
                                        class="form-control @error('stock_minimo') is-invalid @enderror"
                                        id="stock_minimo"
                                        name="stock_minimo"
                                        value="{{ old('stock_minimo', $producto->stock_minimo) }}"
                                        required
                                    >

                                    @error('stock_minimo')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>

                        </div>

                        <div class="form-group mb-0">
                            <label for="unidad_medida">
                                <i class="fas fa-balance-scale mr-1"></i>
                                Unidad de medida
                            </label>
                            <select
                                class="form-control @error('unidad_medida') is-invalid @enderror"
                                id="unidad_medida"
                                name="unidad_medida"
                                required
                            >
                                <option value="kg" @selected(old('unidad_medida', $producto->unidad_medida) == 'kg')>Kilogramo</option>
                                <option value="pieza" @selected(old('unidad_medida', $producto->unidad_medida) == 'pieza')>Pieza</option>
                                <option value="paquete" @selected(old('unidad_medida', $producto->unidad_medida) == 'paquete')>Paquete</option>
                            </select>

                            @error('unidad_medida')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                    </div>
                </div>

            </div>

            <div class="col-xl-4">

                <div class="card card-form-7h media-card shadow-sm">
                    <div class="card-header">
                        <div>
                            <h3 class="card-title mb-0">
                                <i class="fas fa-image mr-2"></i>
                                Imagen y estado
                            </h3>
                            <small>Fotografía y disponibilidad del producto.</small>
                        </div>
                    </div>

                    <div class="card-body">

                        <div class="preview-box mb-3">
                            @if($producto->imagen)
                                <img id="preview" src="{{ asset('uploads/productos/' . $producto->imagen) }}" alt="Vista previa">
                            @else
                                <img id="preview" src="{{ asset('img/logo-7h-bull.png') }}" alt="Vista previa">
                            @endif

                            <div class="preview-text">
                                Imagen actual
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="imagen">
                                <i class="fas fa-camera mr-1"></i>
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
                                Si no seleccionas una imagen nueva, se conserva la actual.
                            </small>

                            @error('imagen')
                                <span class="invalid-feedback d-block">{{ $message }}</span>
                            @enderror
                        </div>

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
                                <option value="Disponible" @selected(old('estado', $producto->estado) == 'Disponible')>Disponible</option>
                                <option value="No disponible" @selected(old('estado', $producto->estado) == 'No disponible')>No disponible</option>
                                <option value="Inactivo" @selected(old('estado', $producto->estado) == 'Inactivo')>Inactivo</option>
                            </select>

                            @error('estado')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-summary">
                            <div>
                                <span>Producto</span>
                                <strong id="resumenNombre">Sin nombre</strong>
                            </div>

                            <div>
                                <span>Precio</span>
                                <strong>$<span id="resumenPrecio">0.00</span></strong>
                            </div>

                            <div>
                                <span>Stock</span>
                                <strong><span id="resumenStock">0.00</span> <span id="resumenUnidad">unidad</span></strong>
                            </div>

                            <div>
                                <span>Estado</span>
                                <strong id="resumenEstado">Disponible</strong>
                            </div>
                        </div>

                        <button type="submit" class="btn btn-guardar btn-block mt-3">
                            <i class="fas fa-save mr-1"></i>
                            Actualizar producto
                        </button>

                        <a href="{{ route('productos.index') }}" class="btn btn-cancelar btn-block">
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

    .producto-form-7h {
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
        min-height: 250px;
        padding: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }

    .preview-box img {
        max-width: 100%;
        max-height: 220px;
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
            min-height: 210px;
        }
    }
</style>
<link rel="stylesheet" href="{{ asset('css/meatpoint-inventario-v53.css') }}?v=53">
@endsection

@section('js')
<script>
    const imagenInput = document.getElementById('imagen');
    const preview = document.getElementById('preview');

    const nombreInput = document.getElementById('nombre_producto');
    const precioInput = document.getElementById('precio_kg');
    const stockInput = document.getElementById('stock_kg');
    const unidadInput = document.getElementById('unidad_medida');
    const estadoInput = document.getElementById('estado');

    const resumenNombre = document.getElementById('resumenNombre');
    const resumenPrecio = document.getElementById('resumenPrecio');
    const resumenStock = document.getElementById('resumenStock');
    const resumenUnidad = document.getElementById('resumenUnidad');
    const resumenEstado = document.getElementById('resumenEstado');

    imagenInput.addEventListener('change', function () {
        if (this.files && this.files[0]) {
            const reader = new FileReader();

            reader.onload = function (event) {
                preview.src = event.target.result;
            };

            reader.readAsDataURL(this.files[0]);
        }
    });

    function actualizarResumen() {
        const nombre = nombreInput.value.trim();
        const precio = parseFloat(precioInput.value) || 0;
        const stock = parseFloat(stockInput.value) || 0;
        const unidad = unidadInput.value || 'unidad';
        const estado = estadoInput.value || 'Sin estado';

        resumenNombre.innerText = nombre || 'Sin nombre';
        resumenPrecio.innerText = precio.toFixed(2);
        resumenStock.innerText = stock.toFixed(2);
        resumenUnidad.innerText = unidad;
        resumenEstado.innerText = estado;
    }

    nombreInput.addEventListener('input', actualizarResumen);
    precioInput.addEventListener('input', actualizarResumen);
    stockInput.addEventListener('input', actualizarResumen);
    unidadInput.addEventListener('change', actualizarResumen);
    estadoInput.addEventListener('change', actualizarResumen);

    actualizarResumen();
</script>
@endsection