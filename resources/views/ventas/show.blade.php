@extends('adminlte::page')

@section('title', 'Detalle de venta')

@section('content')
<div class="container-fluid venta-detalle-7h py-3">

    <div class="detalle-hero card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row align-items-center">

                <div class="col-lg-8 d-flex align-items-center">
                    <div class="detalle-logo mr-3">
                        <img src="{{ asset('img/logo-7h-bull.png') }}" alt="Carnicería 7 Hermanos">
                    </div>

                    <div>
                        <span class="detalle-label">Comprobante de venta</span>
                        <h1 class="detalle-title mb-1">
                            Venta #{{ str_pad($venta->id_venta, 4, '0', STR_PAD_LEFT) }}
                        </h1>
                        <p class="detalle-text mb-0">
                            Información completa de la venta registrada.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 mt-3 mt-lg-0">
                    <div class="detalle-actions">
                        <a href="{{ route('ventas.index') }}" class="btn btn-regresar">
                            <i class="fas fa-arrow-left mr-1"></i>
                            Regresar
                        </a>

                        <button type="button" class="btn btn-imprimir" onclick="window.print()">
                            <i class="fas fa-print mr-1"></i>
                            Imprimir
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm no-print">
            <i class="fas fa-check-circle mr-1"></i>
            {{ session('success') }}

            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    <div class="row">

        <div class="col-xl-8">

            <div class="card card-detalle shadow-sm">
                <div class="card-header">
                    <div>
                        <h3 class="card-title mb-0">
                            <i class="fas fa-list mr-2"></i>
                            Productos vendidos
                        </h3>
                        <small>Detalle de artículos incluidos en esta venta.</small>
                    </div>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table tabla-detalle mb-0">
                            <thead>
                                <tr>
                                    <th>Producto</th>
                                    <th class="text-center">Cantidad</th>
                                    <th class="text-right">Precio unitario</th>
                                    <th class="text-right">Subtotal</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($venta->detalles as $detalle)
                                    <tr>
                                        <td>
                                            <div class="producto-cell">
                                                <i class="fas fa-box-open"></i>
                                                <span>
                                                    {{ $detalle->producto->nombre_producto ?? 'Producto no encontrado' }}
                                                </span>
                                            </div>
                                        </td>

                                        <td class="text-center">
                                            <span class="cantidad-badge">
                                                {{ number_format($detalle->cantidad_kg, 2) }}
                                            </span>
                                        </td>

                                        <td class="text-right">
                                            ${{ number_format($detalle->precio_unitario, 2) }}
                                        </td>

                                        <td class="text-right subtotal-cell">
                                            ${{ number_format($detalle->subtotal, 2) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>

                            <tfoot>
                                <tr>
                                    <th colspan="3" class="text-right">Subtotal</th>
                                    <th class="text-right">${{ number_format($venta->subtotal, 2) }}</th>
                                </tr>

                                <tr>
                                    <th colspan="3" class="text-right">Descuento</th>
                                    <th class="text-right">${{ number_format($venta->descuento ?? 0, 2) }}</th>
                                </tr>

                                <tr class="total-row">
                                    <th colspan="3" class="text-right">Total</th>
                                    <th class="text-right">${{ number_format($venta->total, 2) }}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>

            @if($venta->observaciones)
                <div class="card card-detalle shadow-sm">
                    <div class="card-header">
                        <div>
                            <h3 class="card-title mb-0">
                                <i class="fas fa-clipboard-list mr-2"></i>
                                Observaciones
                            </h3>
                        </div>
                    </div>

                    <div class="card-body">
                        <p class="mb-0 observaciones-text">
                            {{ $venta->observaciones }}
                        </p>
                    </div>
                </div>
            @endif

        </div>

        <div class="col-xl-4">

            <div class="card ticket-venta shadow-sm">
                <div class="ticket-header">
                    <img src="{{ asset('img/logo-7h-full.jpg') }}" alt="Carnicería 7 Hermanos">
                    <span>Calidad y servicio en tus manos</span>
                </div>

                <div class="ticket-folio">
                    <small>Folio</small>
                    <strong>#{{ str_pad($venta->id_venta, 4, '0', STR_PAD_LEFT) }}</strong>
                </div>

                <div class="ticket-info">

                    <div class="info-item">
                        <i class="fas fa-calendar-day"></i>
                        <div>
                            <span>Fecha</span>
                            <strong>{{ \Carbon\Carbon::parse($venta->fecha_venta)->format('d/m/Y h:i A') }}</strong>
                        </div>
                    </div>

                    <div class="info-item">
                        <i class="fas fa-user-tie"></i>
                        <div>
                            <span>Empleado</span>
                            <strong>
                                {{ $venta->empleado->nombre ?? 'Sin empleado' }}
                                {{ $venta->empleado->apellido ?? '' }}
                            </strong>
                        </div>
                    </div>

                    <div class="info-item">
                        <i class="fas fa-user"></i>
                        <div>
                            <span>Cliente</span>
                            <strong>
                                @if($venta->cliente)
                                    {{ $venta->cliente->nombre }} {{ $venta->cliente->apellido }}
                                @else
                                    Público general
                                @endif
                            </strong>
                        </div>
                    </div>

                    <div class="info-item">
                        <i class="fas fa-credit-card"></i>
                        <div>
                            <span>Método de pago</span>
                            <strong>{{ $venta->metodo_pago }}</strong>
                        </div>
                    </div>

                    <div class="info-item">
                        <i class="fas fa-check-circle"></i>
                        <div>
                            <span>Estado</span>
                            @if($venta->estado == 'Completada')
                                <strong class="estado-ok">Completada</strong>
                            @else
                                <strong>{{ $venta->estado }}</strong>
                            @endif
                        </div>
                    </div>

                </div>

                <div class="ticket-total-box">
                    <div class="ticket-line">
                        <span>Subtotal</span>
                        <strong>${{ number_format($venta->subtotal, 2) }}</strong>
                    </div>

                    <div class="ticket-line">
                        <span>Descuento</span>
                        <strong>${{ number_format($venta->descuento ?? 0, 2) }}</strong>
                    </div>

                    <div class="ticket-total">
                        <span>Total pagado</span>
                        <strong>${{ number_format($venta->total, 2) }}</strong>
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

    .venta-detalle-7h {
        color: var(--carbon-7h);
    }

    .detalle-hero {
        background:
            linear-gradient(135deg, rgba(122, 11, 11, .96), rgba(33, 24, 21, .94)),
            url("{{ asset('img/logo-7h-full.jpg') }}");
        background-size: cover;
        background-position: center;
        color: #fff;
        border-radius: 12px;
        overflow: hidden;
    }

    .detalle-hero .card-body {
        padding: 1.55rem 1.7rem;
    }

    .detalle-logo {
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

    .detalle-logo img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
    }

    .detalle-label {
        display: inline-block;
        color: #f3c27c;
        font-weight: 800;
        letter-spacing: .08em;
        text-transform: uppercase;
        font-size: .78rem;
        margin-bottom: .25rem;
    }

    .detalle-title {
        font-size: 1.9rem;
        font-weight: 900;
    }

    .detalle-text {
        color: rgba(255, 255, 255, .88);
        font-weight: 500;
    }

    .detalle-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: .75rem;
        flex-wrap: wrap;
    }

    .btn-regresar,
    .btn-imprimir {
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

    .btn-imprimir {
        background: var(--rojo-vivo-7h);
        border-color: var(--rojo-vivo-7h);
        color: #fff;
        box-shadow: 0 12px 24px rgba(227, 52, 69, .25);
    }

    .btn-imprimir:hover {
        background: #c82031;
        border-color: #c82031;
        color: #fff;
    }

    .card-detalle {
        border: 0;
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 1rem;
    }

    .card-detalle .card-header {
        background: #fff;
        border-bottom: 1px solid rgba(33, 24, 21, .08);
        padding: 1rem 1.15rem;
    }

    .card-detalle .card-title {
        font-weight: 900;
        color: var(--carbon-7h);
    }

    .card-detalle .card-header small {
        color: var(--gris-7h);
        font-weight: 600;
    }

    .tabla-detalle thead th {
        background: var(--carbon-7h);
        color: #fff;
        border-color: rgba(255, 255, 255, .08);
        font-size: .78rem;
        text-transform: uppercase;
        letter-spacing: .04em;
        vertical-align: middle;
        white-space: nowrap;
    }

    .tabla-detalle td {
        vertical-align: middle;
        border-color: rgba(33, 24, 21, .08);
    }

    .tabla-detalle tbody tr:nth-child(even) {
        background: #fffaf3;
    }

    .tabla-detalle tfoot th {
        background: #fffaf3;
        border-color: rgba(33, 24, 21, .08);
    }

    .tabla-detalle .total-row th {
        background: var(--carbon-7h);
        color: #fff;
        font-size: 1.05rem;
    }

    .producto-cell {
        display: flex;
        align-items: center;
        gap: .65rem;
        font-weight: 800;
    }

    .producto-cell i {
        width: 34px;
        height: 34px;
        border-radius: 9px;
        background: var(--marfil-7h);
        color: var(--rojo-7h);
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .cantidad-badge {
        background: var(--marfil-7h);
        color: var(--carbon-7h);
        border: 1px solid rgba(33, 24, 21, .08);
        border-radius: 999px;
        padding: .35rem .75rem;
        font-weight: 900;
    }

    .subtotal-cell {
        color: var(--rojo-7h);
        font-weight: 900;
    }

    .observaciones-text {
        color: var(--gris-7h);
        font-weight: 600;
    }

    .ticket-venta {
        border: 0;
        border-radius: 14px;
        overflow: hidden;
        position: sticky;
        top: 1rem;
    }

    .ticket-header {
        background: #fff;
        text-align: center;
        padding: 1.4rem 1rem 1rem;
        border-bottom: 3px solid var(--rojo-7h);
    }

    .ticket-header img {
        width: 120px;
        max-width: 100%;
        display: block;
        margin: 0 auto .5rem;
    }

    .ticket-header span {
        color: var(--gris-7h);
        font-weight: 800;
        font-size: .85rem;
    }

    .ticket-folio {
        background: linear-gradient(135deg, #8b0000, #dc2430);
        color: #fff;
        padding: 1rem;
        text-align: center;
    }

    .ticket-folio small {
        display: block;
        text-transform: uppercase;
        letter-spacing: .08em;
        font-weight: 800;
        opacity: .85;
    }

    .ticket-folio strong {
        font-size: 2rem;
        font-weight: 900;
    }

    .ticket-info {
        background: #fff;
        padding: 1rem;
    }

    .info-item {
        display: flex;
        gap: .75rem;
        align-items: flex-start;
        padding: .75rem 0;
        border-bottom: 1px solid rgba(33, 24, 21, .08);
    }

    .info-item:last-child {
        border-bottom: 0;
    }

    .info-item i {
        width: 38px;
        height: 38px;
        background: var(--marfil-7h);
        color: var(--rojo-7h);
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex: 0 0 auto;
    }

    .info-item span {
        display: block;
        color: var(--gris-7h);
        font-size: .8rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .04em;
    }

    .info-item strong {
        color: var(--carbon-7h);
        font-weight: 900;
    }

    .estado-ok {
        color: #16803a !important;
    }

    .ticket-total-box {
        background: linear-gradient(180deg, #fffaf3, #f8f1e8);
        padding: 1rem;
    }

    .ticket-line,
    .ticket-total {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    .ticket-line {
        color: var(--gris-7h);
        font-weight: 800;
        padding: .35rem 0;
    }

    .ticket-total {
        border-top: 2px dashed rgba(33, 24, 21, .18);
        margin-top: .7rem;
        padding-top: .9rem;
    }

    .ticket-total span {
        font-weight: 900;
        color: var(--carbon-7h);
    }

    .ticket-total strong {
        color: var(--rojo-7h);
        font-size: 2rem;
        line-height: 1;
        font-weight: 900;
    }

    @media (max-width: 991px) {
        .detalle-actions {
            justify-content: flex-start;
        }

        .ticket-venta {
            position: static;
        }
    }

    @media (max-width: 767px) {
        .detalle-hero .card-body {
            padding: 1.2rem;
        }

        .detalle-logo {
            width: 64px;
            height: 64px;
        }

        .detalle-title {
            font-size: 1.45rem;
        }

        .btn-regresar,
        .btn-imprimir {
            width: 100%;
        }

        .ticket-total strong {
            font-size: 1.55rem;
        }
    }

    @media print {
        body {
            background: #fff !important;
        }

        .main-sidebar,
        .main-header,
        .content-header,
        .detalle-hero,
        .no-print {
            display: none !important;
        }

        .content-wrapper {
            margin-left: 0 !important;
            background: #fff !important;
        }

        .card {
            box-shadow: none !important;
            border: 1px solid #ddd !important;
        }

        .ticket-venta {
            position: static !important;
        }
    }
</style>
@endsection