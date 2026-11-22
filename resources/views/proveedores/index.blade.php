@extends('adminlte::page')

@section('title', 'Proveedores')

@section('content')
@php
    $totalProveedores = $proveedores->count();
    $proveedoresActivos = $proveedores->where('estado', 'Activo')->count();
    $proveedoresInactivos = $proveedores->where('estado', 'Inactivo')->count();
    $proveedoresConContacto = $proveedores->filter(function ($proveedor) {
        return $proveedor->telefono || $proveedor->correo || $proveedor->nombre_contacto;
    })->count();
@endphp

<div class="container-fluid proveedores-7h py-3">

    <div class="proveedores-hero card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row align-items-center">

                <div class="col-lg-8 d-flex align-items-center">
                    <div class="proveedores-logo mr-3">
                        <img src="{{ asset('img/logo-7h-bull.png') }}" alt="Carnicería 7 Hermanos">
                    </div>

                    <div>
                        <span class="proveedores-label">Catálogos</span>
                        <h1 class="proveedores-title mb-1">Proveedores</h1>
                        <p class="proveedores-text mb-0">
                            Administra contactos, productos suministrados y estado de proveedores.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 mt-3 mt-lg-0">
                    <div class="proveedores-actions">
                        <a href="{{ route('pdf.proveedores') }}" class="btn btn-pdf" target="iframeDescargaPDF">
                            <i class="fas fa-file-pdf mr-1"></i>
                            Proveedores PDF
                        </a>

                        <a href="{{ route('proveedores.create') }}" class="btn btn-nuevo-proveedor">
                            <i class="fas fa-plus mr-1"></i>
                            Nuevo proveedor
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
                    <span>Total proveedores</span>
                    <strong>{{ $totalProveedores }}</strong>
                    <small>Registros creados</small>
                </div>
                <i class="fas fa-truck"></i>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="metric-card metric-green">
                <div>
                    <span>Activos</span>
                    <strong>{{ $proveedoresActivos }}</strong>
                    <small>Disponibles para compra</small>
                </div>
                <i class="fas fa-check-circle"></i>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="metric-card metric-gold">
                <div>
                    <span>Con contacto</span>
                    <strong>{{ $proveedoresConContacto }}</strong>
                    <small>Teléfono, correo o encargado</small>
                </div>
                <i class="fas fa-address-book"></i>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="metric-card metric-dark">
                <div>
                    <span>Inactivos</span>
                    <strong>{{ $proveedoresInactivos }}</strong>
                    <small>Dadas de baja</small>
                </div>
                <i class="fas fa-ban"></i>
            </div>
        </div>

    </div>

    <div class="card card-proveedores shadow-sm">
        <div class="card-header">
            <div>
                <h3 class="card-title mb-0">
                    <i class="fas fa-clipboard-list mr-2"></i>
                    Lista de proveedores
                </h3>
                <small>Proveedores ordenados del más reciente al más antiguo.</small>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table tabla-proveedores mb-0">
                    <thead>
                        <tr>
                            <th>Proveedor</th>
                            <th>Contacto</th>
                            <th>Teléfono</th>
                            <th>Correo</th>
                            <th>Tipo de producto</th>
                            <th class="text-center">Estado</th>
                            <th>Registro</th>
                            <th>Baja</th>
                            <th class="text-center">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($proveedores as $proveedor)
                            <tr class="pv-supplier-row">
                                <td data-label="Proveedor">
                                    <div class="proveedor-info">
                                        <div class="proveedor-icon">
                                            <i class="fas fa-truck"></i>
                                        </div>

                                        <div>
                                            <strong>{{ $proveedor->nombre_proveedor }}</strong>
                                            <br>
                                            <small>Folio #{{ str_pad($proveedor->id_proveedor, 4, '0', STR_PAD_LEFT) }}</small>
                                        </div>
                                    </div>
                                </td>

                                <td data-label="Contacto">
                                    <div class="contacto-cell">
                                        <i class="fas fa-user"></i>
                                        <span>{{ $proveedor->nombre_contacto ?: 'Sin contacto' }}</span>
                                    </div>
                                </td>

                                <td data-label="Teléfono">
                                    @if($proveedor->telefono)
                                        <span class="dato-badge">
                                            <i class="fas fa-phone mr-1"></i>
                                            {{ $proveedor->telefono }}
                                        </span>
                                    @else
                                        <span class="sin-dato">Sin teléfono</span>
                                    @endif
                                </td>

                                <td data-label="Correo">
                                    @if($proveedor->correo)
                                        <span class="correo-cell">
                                            <i class="fas fa-envelope mr-1"></i>
                                            {{ $proveedor->correo }}
                                        </span>
                                    @else
                                        <span class="sin-dato">Sin correo</span>
                                    @endif
                                </td>

                                <td data-label="Tipo de producto">
                                    <span class="tipo-badge">
                                        <i class="fas fa-box-open mr-1"></i>
                                        {{ $proveedor->tipo_producto ?: 'No especificado' }}
                                    </span>
                                </td>

                                <td data-label="Estado" class="text-center">
                                    @if($proveedor->estado == 'Activo')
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

                                <td data-label="Registro">
                                    <strong>
                                        {{ $proveedor->fecha_registro ? \Carbon\Carbon::parse($proveedor->fecha_registro)->format('d/m/Y') : 'Sin fecha' }}
                                    </strong>
                                    <br>
                                    <small class="text-muted">
                                        {{ $proveedor->fecha_registro ? \Carbon\Carbon::parse($proveedor->fecha_registro)->format('h:i A') : '' }}
                                    </small>
                                </td>

                                <td data-label="Baja">
                                    @if($proveedor->fecha_borrado)
                                        <strong>{{ \Carbon\Carbon::parse($proveedor->fecha_borrado)->format('d/m/Y') }}</strong>
                                        <br>
                                        <small class="text-muted">{{ \Carbon\Carbon::parse($proveedor->fecha_borrado)->format('h:i A') }}</small>
                                    @else
                                        <span class="sin-baja">Sin baja</span>
                                    @endif
                                </td>

                                <td data-label="Acciones" class="text-center">
                                    <div class="acciones-proveedor">
                                        <a href="{{ route('proveedores.show', $proveedor->id_proveedor) }}" class="btn btn-ver btn-sm" title="Ver proveedor">
                                            <i class="fas fa-eye"></i>
                                        </a>

                                        <a href="{{ route('proveedores.edit', $proveedor->id_proveedor) }}" class="btn btn-editar btn-sm" title="Editar proveedor">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        @if($proveedor->estado == 'Activo')
                                            <button
                                                type="button"
                                                class="btn btn-eliminar btn-sm btnAbrirEliminar"
                                                data-id="{{ $proveedor->id_proveedor }}"
                                                data-nombre="{{ $proveedor->nombre_proveedor }}"
                                                title="Dar de baja proveedor"
                                            >
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        @else
                                            <button type="button" class="btn btn-inactivo btn-sm" disabled title="Proveedor inactivo">
                                                <i class="fas fa-ban"></i>
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr class="pv-empty-row">
                                <td colspan="9">
                                    <div class="empty-state text-center py-5">
                                        <i class="fas fa-truck"></i>
                                        <h5 class="mt-3 mb-1">No hay proveedores registrados</h5>
                                        <p class="text-muted mb-3">
                                            Agrega proveedores para controlar compras y suministro.
                                        </p>

                                        <a href="{{ route('proveedores.create') }}" class="btn btn-nuevo-proveedor">
                                            <i class="fas fa-plus mr-1"></i>
                                            Registrar proveedor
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

<div class="modal fade" id="modalEliminarProveedor" tabindex="-1" role="dialog" aria-labelledby="modalEliminarProveedorLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <form id="formEliminarProveedor" method="POST">
            @csrf
            @method('DELETE')

            <div class="modal-content modal-7h">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalEliminarProveedorLabel">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        Dar de baja proveedor
                    </h5>

                    <button type="button" class="close text-white" data-dismiss="modal">
                        <span>&times;</span>
                    </button>
                </div>

                <div class="modal-body">
                    <p class="mb-2">
                        ¿Seguro que deseas dar de baja este proveedor?
                    </p>

                    <div class="proveedor-modal-nombre" id="nombreProveedor"></div>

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

    .proveedores-7h {
        color: var(--carbon-7h);
    }

    .proveedores-hero {
        background:
            linear-gradient(135deg, rgba(122, 11, 11, .96), rgba(33, 24, 21, .94)),
            url("{{ asset('img/logo-7h-full.jpg') }}");
        background-size: cover;
        background-position: center;
        color: #fff;
        border-radius: 12px;
        overflow: hidden;
    }

    .proveedores-hero .card-body {
        padding: 1.55rem 1.7rem;
    }

    .proveedores-logo {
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

    .proveedores-logo img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
    }

    .proveedores-label {
        display: inline-block;
        color: #f3c27c;
        font-weight: 800;
        letter-spacing: .08em;
        text-transform: uppercase;
        font-size: .78rem;
        margin-bottom: .25rem;
    }

    .proveedores-title {
        font-size: 1.9rem;
        font-weight: 900;
    }

    .proveedores-text {
        color: rgba(255, 255, 255, .88);
        font-weight: 500;
    }

    .proveedores-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: .75rem;
        flex-wrap: wrap;
    }

    .btn-pdf,
    .btn-nuevo-proveedor {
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

    .btn-nuevo-proveedor {
        background: var(--rojo-vivo-7h);
        border-color: var(--rojo-vivo-7h);
        color: #fff;
        box-shadow: 0 12px 24px rgba(227, 52, 69, .25);
    }

    .btn-nuevo-proveedor:hover {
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

    .card-proveedores {
        border: 0;
        border-radius: 12px;
        overflow: hidden;
    }

    .card-proveedores .card-header {
        background: #fff;
        border-bottom: 1px solid rgba(33, 24, 21, .08);
        padding: 1rem 1.15rem;
    }

    .card-proveedores .card-title {
        font-weight: 900;
        color: var(--carbon-7h);
    }

    .card-proveedores .card-header small {
        color: var(--gris-7h);
        font-weight: 600;
    }

    .tabla-proveedores thead th {
        background: var(--carbon-7h);
        color: #fff;
        border-color: rgba(255, 255, 255, .08);
        font-size: .78rem;
        text-transform: uppercase;
        letter-spacing: .04em;
        vertical-align: middle;
        white-space: nowrap;
    }

    .tabla-proveedores td {
        vertical-align: middle;
        border-color: rgba(33, 24, 21, .08);
        white-space: nowrap;
    }

    .tabla-proveedores tbody tr:nth-child(even) {
        background: #fffaf3;
    }

    .tabla-proveedores tbody tr:hover {
        background: #fff2e4;
    }

    .proveedor-info {
        display: flex;
        align-items: center;
        gap: .85rem;
        min-width: 240px;
    }

    .proveedor-info strong {
        color: var(--carbon-7h);
        font-weight: 900;
    }

    .proveedor-info small {
        color: var(--gris-7h);
        font-weight: 700;
    }

    .proveedor-icon {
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

    .contacto-cell {
        display: flex;
        align-items: center;
        gap: .5rem;
        font-weight: 700;
    }

    .contacto-cell i {
        width: 28px;
        height: 28px;
        border-radius: 8px;
        background: var(--marfil-7h);
        color: var(--rojo-7h);
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .dato-badge,
    .tipo-badge,
    .sin-dato,
    .sin-baja,
    .estado-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 999px;
        padding: .38rem .7rem;
        font-weight: 800;
        font-size: .82rem;
    }

    .dato-badge {
        background: #eaf8ee;
        color: #16803a;
    }

    .tipo-badge {
        background: #eef4ff;
        color: #245bb8;
    }

    .sin-dato,
    .sin-baja {
        background: var(--marfil-7h);
        color: var(--gris-7h);
        border: 1px solid rgba(33, 24, 21, .08);
    }

    .correo-cell {
        color: var(--rojo-7h);
        font-weight: 800;
    }

    .estado-ok {
        background: #eaf8ee;
        color: #16803a;
    }

    .estado-inactivo {
        background: #ffe8e8;
        color: var(--rojo-7h);
    }

    .acciones-proveedor {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: .35rem;
    }

    .acciones-proveedor .btn {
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

    .proveedor-modal-nombre {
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
        .proveedores-actions {
            justify-content: flex-start;
        }
    }

    @media (max-width: 767px) {
        .proveedores-hero .card-body {
            padding: 1.2rem;
        }

        .proveedores-logo {
            width: 64px;
            height: 64px;
        }

        .proveedores-title {
            font-size: 1.45rem;
        }

        .btn-pdf,
        .btn-nuevo-proveedor {
            width: 100%;
        }

        .metric-card strong {
            font-size: 1.55rem;
        }
    }
</style>
<link rel="stylesheet" href="{{ asset('css/meatpoint-proveedores-v56.css') }}?v=56">
@endsection

@section('js')
<script>
    document.querySelectorAll('.btnAbrirEliminar').forEach(function (boton) {
        boton.addEventListener('click', function () {
            const id = this.getAttribute('data-id');
            const nombre = this.getAttribute('data-nombre');

            document.getElementById('nombreProveedor').innerText = nombre;
            document.getElementById('formEliminarProveedor').action = '{{ url('/proveedores') }}/' + id;

            $('#modalEliminarProveedor').modal('show');
        });
    });
</script>
@endsection