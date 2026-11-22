@extends('adminlte::page')

@section('title', 'Inventario')

@section('content')
@php
    $totalProductos = $productos->count();
    $productosDisponibles = $productos->where('estado', 'Disponible')->count();
    $productosInactivos = $productos->where('estado', 'Inactivo')->count();
    $productosStockBajo = $productos->filter(function ($producto) {
        return (float) $producto->stock_kg <= (float) $producto->stock_minimo;
    })->count();

    $valorInventario = $productos->sum(function ($producto) {
        return (float) $producto->stock_kg * (float) $producto->precio_kg;
    });
@endphp

<div class="container-fluid productos-7h py-3">

    <div class="productos-hero card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row align-items-center">

                <div class="col-lg-8 d-flex align-items-center">
                    <div class="productos-logo mr-3">
                        <img src="{{ asset('img/logo-7h-bull.png') }}" alt="Carnicería 7 Hermanos">
                    </div>

                    <div>
                        <span class="productos-label">Inventario</span>
                        <h1 class="productos-title mb-1">Productos registrados</h1>
                        <p class="productos-text mb-0">
                            Control de precios, stock, categorías y proveedores.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 mt-3 mt-lg-0">
                    <div class="productos-actions">
                        <a href="{{ route('pdf.inventario') }}" class="btn btn-pdf" target="iframeDescargaPDF">
                            <i class="fas fa-file-pdf mr-1"></i>
                            Inventario PDF
                        </a>

                        <a href="{{ route('productos.create') }}" class="btn btn-nuevo-producto">
                            <i class="fas fa-plus mr-1"></i>
                            Nuevo producto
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
                    <span>Total productos</span>
                    <strong>{{ $totalProductos }}</strong>
                    <small>Registros en inventario</small>
                </div>
                <i class="fas fa-boxes"></i>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="metric-card metric-green">
                <div>
                    <span>Disponibles</span>
                    <strong>{{ $productosDisponibles }}</strong>
                    <small>Listos para venta</small>
                </div>
                <i class="fas fa-check-circle"></i>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="metric-card metric-gold">
                <div>
                    <span>Stock bajo</span>
                    <strong>{{ $productosStockBajo }}</strong>
                    <small>Requieren revisión</small>
                </div>
                <i class="fas fa-exclamation-triangle"></i>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="metric-card metric-dark">
                <div>
                    <span>Valor inventario</span>
                    <strong>${{ number_format($valorInventario, 2) }}</strong>
                    <small>Stock por precio</small>
                </div>
                <i class="fas fa-dollar-sign"></i>
            </div>
        </div>

    </div>

    <div class="card card-productos shadow-sm">
        <div class="card-header">
            <div>
                <h3 class="card-title mb-0">
                    <i class="fas fa-clipboard-list mr-2"></i>
                    Lista de productos
                </h3>
                <small>Productos ordenados del más reciente al más antiguo.</small>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table tabla-productos mb-0">
                    <thead>
                        <tr>
                            <th>Producto</th>
                            <th>Categoría</th>
                            <th>Proveedor</th>
                            <th class="text-right">Precio</th>
                            <th class="text-center">Stock</th>
                            <th class="text-center">Mínimo</th>
                            <th class="text-center">Estado</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($productos as $producto)
                            @php
                                $stockBajo = (float) $producto->stock_kg <= (float) $producto->stock_minimo;
                                $estadoDisponible = $producto->estado == 'Disponible' || $producto->estado == 'Activo';
                            @endphp

                            <tr class="{{ $stockBajo ? 'fila-stock-bajo' : '' }}">
                                <td>
                                    <div class="producto-info">
                                        <div class="producto-img">
                                            @if($producto->imagen)
                                                <img
                                                    src="{{ asset('uploads/productos/' . $producto->imagen) }}"
                                                    alt="{{ $producto->nombre_producto }}"
                                                >
                                            @else
                                                <i class="fas fa-box-open"></i>
                                            @endif
                                        </div>

                                        <div>
                                            <strong>{{ $producto->nombre_producto }}</strong>
                                            <br>
                                            <small>
                                                {{ \Illuminate\Support\Str::limit($producto->descripcion ?: 'Sin descripción registrada', 55) }}
                                            </small>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <span class="categoria-badge">
                                        <i class="fas fa-tag mr-1"></i>
                                        {{ $producto->categoria->nombre_categoria ?? 'Sin categoría' }}
                                    </span>
                                </td>

                                <td>
                                    <div class="proveedor-cell">
                                        <i class="fas fa-truck"></i>
                                        <span>{{ $producto->proveedor->nombre_proveedor ?? 'Sin proveedor' }}</span>
                                    </div>
                                </td>

                                <td class="text-right precio-cell">
                                    ${{ number_format((float) $producto->precio_kg, 2) }}
                                    <br>
                                    <small>por {{ $producto->unidad_medida }}</small>
                                </td>

                                <td class="text-center">
                                    @if($stockBajo)
                                        <span class="stock-badge stock-bajo">
                                            {{ number_format((float) $producto->stock_kg, 2) }} {{ $producto->unidad_medida }}
                                        </span>
                                        <br>
                                        <small class="texto-stock-bajo">Stock bajo</small>
                                    @else
                                        <span class="stock-badge stock-ok">
                                            {{ number_format((float) $producto->stock_kg, 2) }} {{ $producto->unidad_medida }}
                                        </span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <span class="minimo-badge">
                                        {{ number_format((float) $producto->stock_minimo, 2) }} {{ $producto->unidad_medida }}
                                    </span>
                                </td>

                                <td class="text-center">
                                    @if($estadoDisponible)
                                        <span class="estado-badge estado-ok">
                                            <i class="fas fa-check mr-1"></i>
                                            {{ $producto->estado }}
                                        </span>
                                    @elseif($producto->estado == 'No disponible')
                                        <span class="estado-badge estado-warning">
                                            <i class="fas fa-clock mr-1"></i>
                                            {{ $producto->estado }}
                                        </span>
                                    @else
                                        <span class="estado-badge estado-inactivo">
                                            <i class="fas fa-ban mr-1"></i>
                                            {{ $producto->estado }}
                                        </span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <div class="acciones-producto">
                                        <a href="{{ route('productos.show', $producto->id_producto) }}" class="btn btn-ver btn-sm">
                                            <i class="fas fa-eye"></i>
                                        </a>

                                        <a href="{{ route('productos.edit', $producto->id_producto) }}" class="btn btn-editar btn-sm">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        @if($producto->estado != 'Inactivo')
                                            <button
                                                type="button"
                                                class="btn btn-eliminar btn-sm btnAbrirEliminar"
                                                data-id="{{ $producto->id_producto }}"
                                                data-nombre="{{ $producto->nombre_producto }}"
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
                                        <i class="fas fa-box-open"></i>
                                        <h5 class="mt-3 mb-1">No hay productos registrados</h5>
                                        <p class="text-muted mb-3">
                                            Agrega productos para comenzar a controlar el inventario.
                                        </p>

                                        <a href="{{ route('productos.create') }}" class="btn btn-nuevo-producto">
                                            <i class="fas fa-plus mr-1"></i>
                                            Registrar producto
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

<div class="modal fade" id="modalEliminarProducto" tabindex="-1" role="dialog" aria-labelledby="modalEliminarProductoLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <form id="formEliminarProducto" method="POST">
            @csrf
            @method('DELETE')

            <div class="modal-content modal-7h">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalEliminarProductoLabel">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        Dar de baja producto
                    </h5>

                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <p class="mb-2">
                        ¿Seguro que deseas dar de baja este producto?
                    </p>

                    <div class="producto-modal-nombre" id="nombreProducto"></div>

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

    .productos-hero {
        background:
            linear-gradient(135deg, rgba(122, 11, 11, .96), rgba(33, 24, 21, .94)),
            url("{{ asset('img/logo-7h-full.jpg') }}");
        background-size: cover;
        background-position: center;
        color: #fff;
        border-radius: 12px;
        overflow: hidden;
    }

    .productos-hero .card-body {
        padding: 1.55rem 1.7rem;
    }

    .productos-logo {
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

    .productos-logo img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
    }

    .productos-label {
        display: inline-block;
        color: #f3c27c;
        font-weight: 800;
        letter-spacing: .08em;
        text-transform: uppercase;
        font-size: .78rem;
        margin-bottom: .25rem;
    }

    .productos-title {
        font-size: 1.9rem;
        font-weight: 900;
    }

    .productos-text {
        color: rgba(255, 255, 255, .88);
        font-weight: 500;
    }

    .productos-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: .75rem;
        flex-wrap: wrap;
    }

    .btn-pdf,
    .btn-nuevo-producto {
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

    .btn-nuevo-producto {
        background: var(--rojo-vivo-7h);
        border-color: var(--rojo-vivo-7h);
        color: #fff;
        box-shadow: 0 12px 24px rgba(227, 52, 69, .25);
    }

    .btn-nuevo-producto:hover {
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

    .card-productos {
        border: 0;
        border-radius: 12px;
        overflow: hidden;
    }

    .card-productos .card-header {
        background: #fff;
        border-bottom: 1px solid rgba(33, 24, 21, .08);
        padding: 1rem 1.15rem;
    }

    .card-productos .card-title {
        font-weight: 900;
        color: var(--carbon-7h);
    }

    .card-productos .card-header small {
        color: var(--gris-7h);
        font-weight: 600;
    }

    .tabla-productos thead th {
        background: var(--carbon-7h);
        color: #fff;
        border-color: rgba(255, 255, 255, .08);
        font-size: .78rem;
        text-transform: uppercase;
        letter-spacing: .04em;
        vertical-align: middle;
        white-space: nowrap;
    }

    .tabla-productos td {
        vertical-align: middle;
        border-color: rgba(33, 24, 21, .08);
        white-space: nowrap;
    }

    .tabla-productos tbody tr:nth-child(even) {
        background: #fffaf3;
    }

    .tabla-productos tbody tr:hover {
        background: #fff2e4;
    }

    .fila-stock-bajo {
        background: #fff7df !important;
    }

    .producto-info {
        display: flex;
        align-items: center;
        gap: .85rem;
        min-width: 285px;
    }

    .producto-info strong {
        color: var(--carbon-7h);
        font-weight: 900;
    }

    .producto-info small {
        color: var(--gris-7h);
        font-weight: 600;
    }

    .producto-img {
        width: 62px;
        height: 58px;
        background: var(--marfil-7h);
        border: 1px solid rgba(33, 24, 21, .08);
        border-radius: 11px;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 auto;
        color: var(--rojo-7h);
        font-size: 1.4rem;
    }

    .producto-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .categoria-badge,
    .stock-badge,
    .minimo-badge,
    .estado-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 999px;
        padding: .38rem .7rem;
        font-weight: 800;
        font-size: .82rem;
    }

    .categoria-badge {
        background: #eef4ff;
        color: #245bb8;
    }

    .proveedor-cell {
        display: flex;
        align-items: center;
        gap: .5rem;
        font-weight: 700;
    }

    .proveedor-cell i {
        width: 28px;
        height: 28px;
        border-radius: 8px;
        background: var(--marfil-7h);
        color: var(--rojo-7h);
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .precio-cell {
        color: var(--rojo-7h);
        font-size: 1rem;
        font-weight: 900;
    }

    .precio-cell small {
        color: var(--gris-7h);
        font-weight: 700;
    }

    .stock-ok {
        background: #eaf8ee;
        color: #16803a;
    }

    .stock-bajo {
        background: #fff0d1;
        color: #a45b00;
    }

    .texto-stock-bajo {
        color: #a45b00;
        font-weight: 900;
    }

    .minimo-badge {
        background: var(--marfil-7h);
        color: var(--carbon-7h);
        border: 1px solid rgba(33, 24, 21, .08);
    }

    .estado-ok {
        background: #eaf8ee;
        color: #16803a;
    }

    .estado-warning {
        background: #fff3df;
        color: #a45b00;
    }

    .estado-inactivo {
        background: #ffe8e8;
        color: #b20d12;
    }

    .acciones-producto {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: .35rem;
    }

    .acciones-producto .btn {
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

    .producto-modal-nombre {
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
        .productos-actions {
            justify-content: flex-start;
        }
    }

    @media (max-width: 767px) {
        .productos-hero .card-body {
            padding: 1.2rem;
        }

        .productos-logo {
            width: 64px;
            height: 64px;
        }

        .productos-title {
            font-size: 1.45rem;
        }

        .btn-pdf,
        .btn-nuevo-producto {
            width: 100%;
        }

        .metric-card strong {
            font-size: 1.55rem;
        }
    }
</style>
<link rel="stylesheet" href="{{ asset('css/meatpoint-inventario-v53.css') }}?v=53">
@endsection

@section('js')
<script>
    document.querySelectorAll('.btnAbrirEliminar').forEach(function (boton) {
        boton.addEventListener('click', function () {
            const id = this.getAttribute('data-id');
            const nombre = this.getAttribute('data-nombre');

            document.getElementById('nombreProducto').innerText = nombre;
            document.getElementById('formEliminarProducto').action = '{{ url('/productos') }}/' + id;

            $('#modalEliminarProducto').modal('show');
        });
    });
</script>
@endsection