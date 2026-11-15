@extends('adminlte::page')

@section('title', 'Pedidos app')

@section('content')
@php
    $totalPedidos = $pedidos->count();
    $pedidosRecibidos = $pedidos->where('estado_pedido', 'Recibido')->count();
    $pedidosConfirmados = $pedidos->whereIn('estado_pedido', ['Confirmado', 'En preparacion', 'Listo para entregar'])->count();
    $anticiposPendientes = $pedidos->where('estado_pago', 'Pendiente')->count();
    $importeTotal = $pedidos->sum('total');
@endphp

<div class="container-fluid pedidos-app-7h py-3">

    <div class="pedidos-hero card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-lg-8 d-flex align-items-center">
                    <div class="pedidos-logo mr-3">
                        <img src="{{ asset('img/logo-7h-bull.png') }}" alt="Carniceria 7 Hermanos">
                    </div>

                    <div>
                        <span class="pedidos-label">Pedidos desde la aplicacion movil</span>
                        <h1 class="pedidos-title mb-1">Pedidos app</h1>
                        <p class="pedidos-text mb-0">
                            Recibe, confirma y da seguimiento a los pedidos enviados por clientes.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 mt-3 mt-lg-0">
                    <div class="pedidos-total">
                        <span>Importe solicitado</span>
                        <strong>${{ number_format($importeTotal, 2) }}</strong>
                    </div>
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
                    <span>Total pedidos</span>
                    <strong>{{ $totalPedidos }}</strong>
                    <small>Pedidos recibidos</small>
                </div>
                <i class="fas fa-mobile-alt"></i>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="metric-card metric-gold">
                <div>
                    <span>Recibidos</span>
                    <strong>{{ $pedidosRecibidos }}</strong>
                    <small>Pendientes de revisar</small>
                </div>
                <i class="fas fa-bell"></i>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="metric-card metric-dark">
                <div>
                    <span>En proceso</span>
                    <strong>{{ $pedidosConfirmados }}</strong>
                    <small>Confirmados o preparando</small>
                </div>
                <i class="fas fa-clipboard-check"></i>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="metric-card metric-warning">
                <div>
                    <span>Anticipos</span>
                    <strong>{{ $anticiposPendientes }}</strong>
                    <small>Pendientes de pago</small>
                </div>
                <i class="fas fa-hand-holding-usd"></i>
            </div>
        </div>
    </div>

    <div class="card card-pedidos shadow-sm">
        <div class="card-header">
            <div>
                <h3 class="card-title mb-0">
                    <i class="fas fa-list mr-2"></i>
                    Bandeja de pedidos
                </h3>
                <small>Pedidos ordenados del mas reciente al mas antiguo.</small>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table tabla-pedidos mb-0">
                    <thead>
                        <tr>
                            <th>Folio</th>
                            <th>Cliente</th>
                            <th>Entrega</th>
                            <th class="text-center">Productos</th>
                            <th class="text-right">Total</th>
                            <th class="text-right">Anticipo</th>
                            <th class="text-center">Pago</th>
                            <th class="text-center">Pedido</th>
                            <th width="90" class="text-center">Accion</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($pedidos as $pedido)
                            <tr>
                                <td>
                                    <strong class="folio-text">{{ $pedido->folio }}</strong>
                                    <br>
                                    <small>{{ \Carbon\Carbon::parse($pedido->fecha_pedido)->format('d/m/Y h:i A') }}</small>
                                </td>

                                <td>
                                    <strong>{{ $pedido->nombre_cliente }}</strong>
                                    <br>
                                    <small>
                                        <i class="fas fa-phone-alt mr-1"></i>
                                        {{ $pedido->telefono_cliente }}
                                    </small>
                                </td>

                                <td>
                                    <span class="entrega-badge">
                                        <i class="fas fa-store mr-1"></i>
                                        {{ $pedido->tipo_entrega }}
                                    </span>
                                    <br>
                                    <small>{{ $pedido->fecha_entrega ?: 'Sin fecha solicitada' }}</small>
                                </td>

                                <td class="text-center">
                                    <span class="cantidad-badge">{{ $pedido->detalles_count }}</span>
                                </td>

                                <td class="text-right money-main">
                                    ${{ number_format((float) $pedido->total, 2) }}
                                </td>

                                <td class="text-right">
                                    <strong>${{ number_format((float) $pedido->anticipo, 2) }}</strong>
                                    <br>
                                    <small>{{ number_format((float) $pedido->porcentaje_anticipo, 0) }}%</small>
                                </td>

                                <td class="text-center">
                                    <span class="status-badge {{ $pedido->estado_pago == 'Anticipo pagado' ? 'status-ok' : 'status-pending' }}">
                                        {{ $pedido->estado_pago }}
                                    </span>
                                </td>

                                <td class="text-center">
                                    <span class="status-badge {{ $pedido->estado_pedido == 'Cancelado' ? 'status-cancel' : 'status-order' }}">
                                        {{ $pedido->estado_pedido }}
                                    </span>
                                </td>

                                <td class="text-center">
                                    <a href="{{ route('pedidos-app.show', $pedido->id_pedido_app) }}" class="btn btn-ver-pedido btn-sm">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9">
                                    <div class="empty-state text-center py-5">
                                        <i class="fas fa-mobile-alt"></i>
                                        <h5 class="mt-3 mb-1">Aun no hay pedidos desde la app</h5>
                                        <p class="text-muted mb-0">
                                            Cuando un cliente envie un pedido desde Android aparecera aqui.
                                        </p>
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
            radial-gradient(circle at top right, rgba(178, 13, 18, .08), transparent 34%),
            linear-gradient(180deg, #fffaf3 0%, #f3eee8 100%);
    }

    .pedidos-hero {
        background:
            linear-gradient(135deg, rgba(122, 11, 11, .96), rgba(33, 24, 21, .94)),
            url("{{ asset('img/logo-7h-full.jpg') }}");
        background-size: cover;
        background-position: center;
        color: #fff;
        border-radius: 12px;
        overflow: hidden;
    }

    .pedidos-hero .card-body {
        padding: 1.55rem 1.7rem;
    }

    .pedidos-logo {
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

    .pedidos-logo img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
    }

    .pedidos-label {
        display: inline-block;
        color: #f3c27c;
        font-weight: 900;
        letter-spacing: .08em;
        text-transform: uppercase;
        font-size: .78rem;
        margin-bottom: .25rem;
    }

    .pedidos-title {
        font-size: 1.9rem;
        font-weight: 900;
    }

    .pedidos-text {
        color: rgba(255, 255, 255, .88);
        font-weight: 600;
    }

    .pedidos-total {
        background: rgba(255, 255, 255, .1);
        border: 1px solid rgba(255, 255, 255, .2);
        border-radius: 14px;
        padding: 1rem;
        text-align: right;
    }

    .pedidos-total span {
        display: block;
        color: #f3c27c;
        text-transform: uppercase;
        letter-spacing: .06em;
        font-weight: 900;
        font-size: .76rem;
    }

    .pedidos-total strong {
        display: block;
        font-size: 1.7rem;
        font-weight: 900;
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
    }

    .metric-card span {
        display: block;
        font-size: .82rem;
        text-transform: uppercase;
        letter-spacing: .04em;
        opacity: .88;
        font-weight: 800;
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
        font-size: 3rem;
        opacity: .22;
    }

    .metric-red {
        background: linear-gradient(135deg, #8b0000, #dc2430);
    }

    .metric-gold {
        background: linear-gradient(135deg, #8a5b24, #c9964d);
    }

    .metric-dark {
        background: linear-gradient(135deg, #211815, #4b3932);
    }

    .metric-warning {
        background: linear-gradient(135deg, #a45b00, #ffba49);
    }

    .card-pedidos {
        border: 0;
        border-radius: 12px;
        overflow: hidden;
    }

    .card-pedidos .card-header {
        background: #fff;
        border-bottom: 1px solid rgba(33, 24, 21, .08);
        padding: 1rem 1.15rem;
    }

    .card-pedidos .card-title {
        font-weight: 900;
        color: var(--carbon-7h);
    }

    .card-pedidos .card-header small {
        color: var(--gris-7h);
        font-weight: 600;
    }

    .tabla-pedidos thead th {
        background: var(--carbon-7h);
        color: #fff;
        border-color: rgba(255, 255, 255, .08);
        font-size: .78rem;
        text-transform: uppercase;
        letter-spacing: .04em;
        vertical-align: middle;
        white-space: nowrap;
    }

    .tabla-pedidos td {
        vertical-align: middle;
        border-color: rgba(33, 24, 21, .08);
        white-space: nowrap;
    }

    .tabla-pedidos tbody tr:nth-child(even) {
        background: #fffaf3;
    }

    .folio-text {
        color: var(--rojo-7h);
        font-weight: 900;
    }

    .entrega-badge,
    .cantidad-badge,
    .status-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 999px;
        padding: .38rem .72rem;
        font-weight: 900;
        font-size: .82rem;
    }

    .entrega-badge {
        background: #eef4ff;
        color: #245bb8;
    }

    .cantidad-badge {
        min-width: 38px;
        background: var(--marfil-7h);
        color: var(--carbon-7h);
        border: 1px solid rgba(33, 24, 21, .08);
    }

    .status-ok {
        background: #eaf8ee;
        color: #16803a;
    }

    .status-pending {
        background: #fff3df;
        color: #a45b00;
    }

    .status-order {
        background: #eef4ff;
        color: #245bb8;
    }

    .status-cancel {
        background: #ffe8e8;
        color: var(--rojo-7h);
    }

    .money-main {
        color: var(--rojo-7h);
        font-size: 1rem;
        font-weight: 900;
    }

    .btn-ver-pedido {
        width: 36px;
        height: 36px;
        border-radius: 9px;
        background: var(--carbon-7h);
        border-color: var(--carbon-7h);
        color: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .btn-ver-pedido:hover {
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

    @media (max-width: 991px) {
        .pedidos-total {
            text-align: left;
        }
    }
</style>
@endsection
