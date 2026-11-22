
@extends('adminlte::page')

@section('title', 'Pedidos app | MeatPoint')

@section('content')

@php
    $totalPedidos = $pedidos->count();

    $pedidosRecibidos = $pedidos
        ->where('estado_pedido', 'Recibido')
        ->count();

    $pedidosConfirmados = $pedidos
        ->whereIn('estado_pedido', [
            'Confirmado',
            'En preparacion',
            'En preparación',
            'Preparando',
            'Listo para entregar',
            'Listo para recoger',
            'Pedido enviado',
            'Enviado'
        ])
        ->count();

    $anticiposPendientes = $pedidos
        ->where('estado_pago', 'Pendiente')
        ->count();

    $importeTotal = $pedidos->sum('total');
@endphp

<div class="container-fluid pedidos-app-7h py-3">

    {{-- ENCABEZADO PREMIUM --}}

    <section class="pa-hero">

        <div class="pa-hero-content">

            <div class="pa-hero-left">

                <div class="pa-logo">
                    <img
                        src="{{ asset('img/logo-7h-bull.png') }}"
                        alt="Carnicería 7 Hermanos"
                    >
                </div>

                <div>
                    <span class="pa-eyebrow">
                        <i class="fas fa-mobile-alt mr-1"></i>
                        MEATPOINT · PEDIDOS MÓVILES
                    </span>

                    <h1>Pedidos de la aplicación</h1>

                    <p>
                        Consulta los pedidos enviados por los clientes,
                        revisa los anticipos y da seguimiento a su preparación.
                    </p>
                </div>

            </div>

            <div class="pa-hero-total">
                <span>
                    <i class="fas fa-wallet mr-1"></i>
                    IMPORTE SOLICITADO
                </span>

                <strong>
                    ${{ number_format((float) $importeTotal, 2) }}
                </strong>

                <small>Importe de los pedidos consultados</small>
            </div>

        </div>

    </section>

    {{-- MENSAJES --}}

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">

            <i class="fas fa-check-circle mr-2"></i>

            {{ session('success') }}

            <button
                type="button"
                class="close"
                data-dismiss="alert"
                aria-label="Cerrar"
            >
                <span aria-hidden="true">&times;</span>
            </button>

        </div>
    @endif

    {{-- ESTADÍSTICAS --}}

    <section class="pa-stats">

        <div class="pa-stat pa-stat-wine">
            <div>
                <span>Total de pedidos</span>

                <strong>
                    {{ number_format($totalPedidos) }}
                </strong>

                <small>Registros encontrados</small>
            </div>

            <div class="pa-stat-icon">
                <i class="fas fa-shopping-bag"></i>
            </div>
        </div>

        <div class="pa-stat pa-stat-gold">
            <div>
                <span>Recibidos</span>

                <strong>
                    {{ number_format($pedidosRecibidos) }}
                </strong>

                <small>Pendientes de revisar</small>
            </div>

            <div class="pa-stat-icon">
                <i class="fas fa-bell"></i>
            </div>
        </div>

        <div class="pa-stat pa-stat-dark">
            <div>
                <span>En proceso</span>

                <strong>
                    {{ number_format($pedidosConfirmados) }}
                </strong>

                <small>En preparación o seguimiento</small>
            </div>

            <div class="pa-stat-icon">
                <i class="fas fa-boxes"></i>
            </div>
        </div>

        <div class="pa-stat pa-stat-orange">
            <div>
                <span>Anticipos pendientes</span>

                <strong>
                    {{ number_format($anticiposPendientes) }}
                </strong>

                <small>Pedidos pendientes de pago</small>
            </div>

            <div class="pa-stat-icon">
                <i class="fas fa-credit-card"></i>
            </div>
        </div>

    </section>

    {{-- BANDEJA DE PEDIDOS --}}

    <section class="card pa-panel">

        <div class="card-header pa-panel-header">

            <div class="pa-panel-heading">

                <div class="pa-panel-icon">
                    <i class="fas fa-clipboard-list"></i>
                </div>

                <div class="pa-panel-copy">
                    <h2>Bandeja de pedidos</h2>

                    <p>
                        Pedidos registrados desde la aplicación móvil.
                    </p>
                </div>

            </div>

            <div class="pa-count">
                <i class="fas fa-database mr-1"></i>

                {{ $totalPedidos }}

                {{ $totalPedidos === 1 ? 'pedido' : 'pedidos' }}
            </div>

        </div>

        <div class="card-body p-0">

            <div class="pa-table-wrapper">

                <table class="table pa-table mb-0">

                    
<colgroup>
    <col style="width:13%">
    <col style="width:15%">
    <col style="width:13%">
    <col style="width:8%">
    <col style="width:10%">
    <col style="width:10%">
    <col style="width:11%">
    <col style="width:11%">
    <col style="width:9%">
</colgroup>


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
                            <th class="text-center">Acción</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($pedidos as $pedido)

                            <tr class="pa-order-row">

                                {{-- FOLIO --}}

                                <td data-label="Folio">

                                    <div class="pa-folio">
                                        {{ $pedido->folio }}
                                    </div>

                                    <small class="pa-secondary">
                                        <i class="far fa-clock mr-1"></i>

                                        {{
                                            \Carbon\Carbon::parse(
                                                $pedido->fecha_pedido
                                            )->format('d/m/Y h:i A')
                                        }}
                                    </small>

                                </td>

                                {{-- CLIENTE --}}

                                <td data-label="Cliente">

                                    <div class="pa-customer">

                                        <div class="pa-customer-avatar">
                                            <i class="fas fa-user"></i>
                                        </div>

                                        <div class="pa-customer-data">

                                            <strong>
                                                {{ $pedido->nombre_cliente }}
                                            </strong>

                                            <small>
                                                {{ $pedido->telefono_cliente }}
                                            </small>

                                        </div>

                                    </div>

                                </td>

                                {{-- ENTREGA --}}

                                <td data-label="Entrega">

                                    <span class="pa-delivery">

                                        <i class="fas fa-shipping-fast"></i>

                                        {{ $pedido->tipo_entrega }}

                                    </span>

                                    <small class="pa-secondary">
                                        {{
                                            $pedido->fecha_entrega
                                            ?: 'Sin fecha solicitada'
                                        }}
                                    </small>

                                </td>

                                {{-- PRODUCTOS --}}

                                <td
                                    data-label="Productos"
                                    class="text-center"
                                >

                                    <span class="pa-quantity">
                                        {{ $pedido->detalles_count }}
                                    </span>

                                </td>

                                {{-- TOTAL --}}

                                <td
                                    data-label="Total"
                                    class="text-right pa-money"
                                >

                                    <strong>
                                        ${{
                                            number_format(
                                                (float) $pedido->total,
                                                2
                                            )
                                        }}
                                    </strong>

                                </td>

                                {{-- ANTICIPO --}}

                                <td
                                    data-label="Anticipo"
                                    class="text-right"
                                >

                                    <div class="pa-advance">

                                        <strong>
                                            ${{
                                                number_format(
                                                    (float) $pedido->anticipo,
                                                    2
                                                )
                                            }}
                                        </strong>

                                        <small>
                                            {{
                                                number_format(
                                                    (float) $pedido->porcentaje_anticipo,
                                                    0
                                                )
                                            }}%
                                        </small>

                                    </div>

                                </td>

                                {{-- PAGO --}}

                                <td
                                    data-label="Pago"
                                    class="text-center"
                                >

                                    <span class="pa-badge {{
                                        $pedido->estado_pago == 'Anticipo pagado'
                                        ? 'pa-badge-success'
                                        : 'pa-badge-warning'
                                    }}">

                                        <i class="fas {{
                                            $pedido->estado_pago == 'Anticipo pagado'
                                            ? 'fa-check-circle'
                                            : 'fa-clock'
                                        }}"></i>

                                        {{ $pedido->estado_pago }}

                                    </span>

                                </td>

                                {{-- ESTADO DEL PEDIDO --}}

                                <td
                                    data-label="Pedido"
                                    class="text-center"
                                >

                                    <span class="pa-badge {{
                                        $pedido->estado_pedido == 'Cancelado'
                                        ? 'pa-badge-danger'
                                        : (
                                            $pedido->estado_pedido == 'Entregado'
                                            ? 'pa-badge-success'
                                            : 'pa-badge-info'
                                        )
                                    }}">

                                        <i class="fas fa-circle"></i>

                                        {{ $pedido->estado_pedido }}

                                    </span>

                                </td>

                                {{-- VER DETALLE --}}

                                <td
                                    data-label="Acción"
                                    class="text-center"
                                >

                                    <a
                                        href="{{
                                            route(
                                                'pedidos-app.show',
                                                $pedido->id_pedido_app
                                            )
                                        }}"
                                        class="pa-view-button"
                                        aria-label="Ver detalle del pedido {{ $pedido->folio }}"
                                    >
                                        <i class="fas fa-eye"></i>
                                        <span>Ver</span>
                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr class="pa-empty-row">

                                <td colspan="9">

                                    <div class="pa-empty">

                                        <div class="pa-empty-icon">
                                            <i class="fas fa-shopping-basket"></i>
                                        </div>

                                        <h3>
                                            Todavía no hay pedidos
                                        </h3>

                                        <p>
                                            Cuando un cliente realice un pedido
                                            desde Android, aparecerá aquí.
                                        </p>

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </section>

</div>

@endsection


@section('css')

<style>

/* ==========================================
   PEDIDOS APP — MEATPOINT PREMIUM
========================================== */

.pedidos-app-7h {
    --pa-wine: #651429;
    --pa-wine-dark: #3a0e1e;
    --pa-red: #a82340;
    --pa-gold: #d9ac70;
    --pa-cream: #fff8f1;
    --pa-ink: #35222b;
    --pa-muted: #887881;
    --pa-border: #eee2dc;
    --pa-shadow: 0 14px 36px rgba(70, 25, 40, .08);

    max-width: 1780px;
    margin: 0 auto;
    color: var(--pa-ink);
    padding-left: 16px !important;
    padding-right: 16px !important;
}

.pedidos-app-7h *,
.pedidos-app-7h *::before,
.pedidos-app-7h *::after {
    box-sizing: border-box;
}

/* ENCABEZADO */

.pedidos-app-7h .pa-hero {
    position: relative;
    overflow: hidden;
    margin-bottom: 25px;
    border-radius: 24px;
    color: white;
    background: linear-gradient(
        115deg,
        #3d0b1b 0%,
        #74162d 60%,
        #ac2846 100%
    );
    box-shadow: 0 18px 38px rgba(86, 19, 41, .18);
    animation: pa-appear .65s ease both;
}

.pa-hero::before {
    content: '';
    position: absolute;
    width: 400px;
    height: 400px;
    right: -160px;
    top: -260px;
    border: 1px solid rgba(255,255,255,.17);
    border-radius: 50%;
    box-shadow:
        0 0 0 60px rgba(255,255,255,.04),
        0 0 0 130px rgba(255,255,255,.025);
    pointer-events: none;
}

.pa-hero-content {
    position: relative;
    z-index: 1;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
    flex-wrap: wrap;
    padding: 30px 32px;
}

.pa-hero-left {
    display: flex;
    align-items: center;
    gap: 19px;
    min-width: 0;
    flex: 1;
}

.pa-logo {
    width: 76px;
    height: 76px;
    flex: 0 0 76px;
    display: grid;
    place-items: center;
    padding: 9px;
    background: #fffaf3;
    border-radius: 19px;
    box-shadow: 0 12px 25px rgba(0,0,0,.2);
}

.pa-logo img {
    width: 100%;
    height: 100%;
    object-fit: contain;
}

.pa-eyebrow {
    display: block;
    color: #f2c993;
    font-size: .73rem;
    font-weight: 800;
    letter-spacing: .12em;
    margin-bottom: 9px;
}

.pa-hero h1 {
    color: white !important;
    font-size: clamp(1.6rem, 2.8vw, 2.35rem);
    font-weight: 900;
    letter-spacing: -.035em;
    margin: 0 0 9px;
}

.pa-hero p {
    max-width: 650px;
    margin: 0;
    color: #f0dade;
    font-size: .9rem;
    line-height: 1.65;
}

.pa-hero-total {
    min-width: 235px;
    padding: 18px 21px;
    border-radius: 16px;
    border: 1px solid rgba(255,255,255,.22);
    background: rgba(255,255,255,.105);
    backdrop-filter: blur(10px);
}

.pa-hero-total span,
.pa-hero-total small {
    display: block;
    color: #f2d1ad;
    font-size: .71rem;
    font-weight: 750;
}

.pa-hero-total span {
    letter-spacing: .07em;
}

.pa-hero-total strong {
    display: block;
    margin: 8px 0 3px;
    color: white;
    font-size: clamp(1.35rem, 2vw, 1.85rem);
    font-weight: 900;
    white-space: nowrap;
}

/* INDICADORES */

.pa-stats {
    display: grid;
    grid-template-columns: repeat(4, minmax(0,1fr));
    gap: 15px;
    margin-bottom: 25px;
}

.pa-stat {
    min-height: 147px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    min-width: 0;
    padding: 22px;
    border-radius: 18px;
    color: white;
    box-shadow: var(--pa-shadow);
    transition: transform .3s, box-shadow .3s;
    animation: pa-appear .6s ease both;
}

.pa-stat:hover {
    transform: translateY(-6px);
    box-shadow: 0 22px 42px rgba(70,25,40,.15);
}

.pa-stat-wine {
    background: linear-gradient(120deg,#60142a,#ac2546);
}

.pa-stat-gold {
    background: linear-gradient(120deg,#99662d,#d2a763);
}

.pa-stat-dark {
    background: linear-gradient(120deg,#30202a,#69434e);
}

.pa-stat-orange {
    background: linear-gradient(120deg,#a35724,#d98a3e);
}

.pa-stat > div:first-child {
    min-width: 0;
}

.pa-stat span,
.pa-stat small {
    display: block;
    color: rgba(255,255,255,.85);
}

.pa-stat span {
    font-size: .71rem;
    letter-spacing: .055em;
    text-transform: uppercase;
    font-weight: 800;
}

.pa-stat strong {
    display: block;
    margin: 9px 0 4px;
    color: white;
    font-size: 2.1rem;
    line-height: 1.15;
    font-weight: 900;
}

.pa-stat small {
    font-size: .72rem;
}

.pa-stat-icon {
    width: 49px;
    height: 49px;
    flex: 0 0 49px;
    display: grid;
    place-items: center;
    border-radius: 14px;
    border: 1px solid rgba(255,255,255,.14);
    background: rgba(255,255,255,.14);
    color: white;
    font-size: 1.18rem;
    transition: transform .3s;
}

.pa-stat:hover .pa-stat-icon {
    transform: rotate(-8deg) scale(1.08);
}

/* TARJETA DE TABLA */

.pedidos-app-7h .pa-panel {
    overflow: hidden;
    border: 1px solid var(--pa-border) !important;
    border-radius: 22px !important;
    background: white;
    box-shadow: var(--pa-shadow) !important;
    animation: pa-appear .7s ease both;
}

.pedidos-app-7h .pa-panel-header {
    display: flex !important;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 15px;
    padding: 23px 26px !important;
    background: #fffaf7 !important;
    border-bottom: 1px solid var(--pa-border) !important;
}

.pa-panel-heading {
    display: flex;
    align-items: center;
    gap: 14px;
    min-width: 0;
}

.pa-panel-icon {
    width: 45px;
    height: 45px;
    flex: 0 0 45px;
    display: grid;
    place-items: center;
    border-radius: 13px;
    color: #a32843;
    background: #f9e6eb;
    font-size: 1.1rem;
}

.pa-panel-copy {
    display: flex;
    flex-direction: column;
    gap: 5px;
    min-width: 0;
}

.pa-panel-copy h2 {
    margin: 0;
    font-size: 1.13rem;
    color: var(--pa-ink);
    font-weight: 900;
}

.pa-panel-copy p {
    margin: 0;
    color: var(--pa-muted);
    font-size: .8rem;
    line-height: 1.5;
}

.pa-count {
    white-space: nowrap;
    border-radius: 999px;
    padding: 10px 14px;
    color: var(--pa-wine);
    border: 1px solid #eadbd7;
    background: #f9f0ed;
    font-size: .76rem;
    font-weight: 800;
}

/* TABLA */

.pa-table-wrapper {
    width: 100%;
    overflow-x: auto;
}

.pedidos-app-7h .pa-table {
    width: 100%;
    table-layout: fixed;
    border-collapse: collapse;
    margin: 0 !important;
}

.pedidos-app-7h .pa-table thead th {
    padding: 16px 10px !important;
    border: 0 !important;
    background: #421424 !important;
    color: white !important;
    font-size: .67rem;
    font-weight: 800;
    letter-spacing: .045em;
    text-transform: uppercase;
    white-space: normal;
    vertical-align: middle;
}

.pedidos-app-7h .pa-table tbody td {
    min-width: 0;
    padding: 17px 10px !important;
    border-top: 1px solid #f1e7e3 !important;
    vertical-align: middle;
    color: #53444a;
    font-size: .78rem;
    overflow-wrap: anywhere;
    white-space: normal;
}

.pa-table tbody tr:nth-child(even) {
    background: #fffaf6;
}

.pa-table tbody tr:hover {
    background: #fff1eb;
}

.pa-folio {
    display: inline-block;
    max-width: 100%;
    color: #8b1c38;
    font-size: .79rem;
    font-weight: 900;
    overflow-wrap: anywhere;
}

.pa-secondary {
    display: block;
    color: #95858a;
    font-size: .68rem;
    margin-top: 5px;
    line-height: 1.45;
}

.pa-customer {
    display: flex;
    align-items: center;
    gap: 8px;
    min-width: 0;
}

.pa-customer-avatar {
    width: 31px;
    height: 31px;
    flex: 0 0 31px;
    display: grid;
    place-items: center;
    border-radius: 10px;
    background: #f9e8e8;
    color: #a92240;
}

.pa-customer-data {
    display: flex;
    flex-direction: column;
    gap: 5px;
    min-width: 0;
}

.pa-customer-data strong {
    color: #483741;
    font-weight: 800;
    line-height: 1.35;
}

.pa-customer-data small {
    color: #91848a;
    overflow-wrap: anywhere;
}

.pa-delivery {
    display: inline-flex;
    align-items: flex-start;
    gap: 6px;
    color: #5c4050;
    font-size: .74rem;
    font-weight: 800;
    line-height: 1.4;
}

.pa-delivery i {
    color: #b2824f;
    margin-top: 2px;
}

.pa-quantity {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 33px;
    padding: 7px;
    border-radius: 10px;
    background: #f6ede5;
    color: #65402f;
    font-weight: 900;
}

.pa-money strong {
    color: #9e2540;
    font-size: .88rem;
    white-space: nowrap;
    font-weight: 900;
    font-variant-numeric: tabular-nums;
}

.pa-advance strong,
.pa-advance small {
    display: block;
}

.pa-advance strong {
    color: #483741;
    font-weight: 850;
    white-space: nowrap;
    font-variant-numeric: tabular-nums;
}

.pa-advance small {
    margin-top: 5px;
    color: #97848b;
}

.pa-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    max-width: 100%;
    padding: 8px 9px;
    border-radius: 9px;
    line-height: 1.35;
    font-size: .69rem;
    font-weight: 850;
    text-align: center;
    white-space: normal;
}

.pa-badge i {
    font-size: .55rem;
}

.pa-badge-success {
    color: #18743d;
    background: #e6f5eb;
}

.pa-badge-warning {
    color: #98600f;
    background: #fff1db;
}

.pa-badge-danger {
    color: #ae2840;
    background: #fce8eb;
}

.pa-badge-info {
    color: #365c9a;
    background: #eaf1fd;
}

.pa-view-button {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 9px 12px;
    border-radius: 10px;
    color: white !important;
    background: #50182b;
    text-decoration: none !important;
    font-weight: 850;
    font-size: .73rem;
    transition: transform .2s, background .2s;
}

.pa-view-button:hover {
    color: white !important;
    background: #ab2844;
    transform: translateY(-2px);
}

.pa-empty {
    display: flex;
    flex-direction: column;
    align-items: center;
    padding: 45px 15px;
    text-align: center;
}

.pa-empty-icon {
    width: 70px;
    height: 70px;
    display: grid;
    place-items: center;
    border-radius: 20px;
    background: #fae8ea;
    color: #aa2844;
    font-size: 1.8rem;
    margin-bottom: 17px;
}

.pa-empty h3 {
    color: var(--pa-ink);
    font-size: 1.1rem;
    font-weight: 900;
}

.pa-empty p {
    color: var(--pa-muted);
    font-size: .84rem;
}

/* CONVERTIR TABLA EN TARJETAS
   EN PANTALLAS INTERMEDIAS */

@media (max-width: 1450px) {

    .pedidos-app-7h .pa-table {
        display: block;
        table-layout: auto;
    }

    .pedidos-app-7h .pa-table colgroup,
    .pedidos-app-7h .pa-table thead {
        display: none;
    }

    .pedidos-app-7h .pa-table tbody {
        display: grid;
        grid-template-columns: repeat(2,minmax(0,1fr));
        gap: 16px;
        padding: 17px;
    }

    .pedidos-app-7h .pa-table tbody tr.pa-order-row {
        display: grid;
        grid-template-columns: repeat(2,minmax(0,1fr));
        align-content: start;
        gap: 0;
        border-radius: 16px;
        border: 1px solid var(--pa-border);
        background: #fff !important;
        box-shadow: 0 8px 22px rgba(50,20,35,.05);
        padding: 12px;
    }

    .pedidos-app-7h .pa-table tbody td {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        justify-content: center;
        gap: 7px;
        min-width: 0;
        padding: 12px !important;
        border: 0 !important;
        border-bottom: 1px solid #f3e9e5 !important;
        text-align: left !important;
    }

    .pedidos-app-7h .pa-table tbody td::before {
        content: attr(data-label);
        display: block;
        color: #a18b92;
        font-size: .65rem;
        font-weight: 850;
        letter-spacing: .07em;
        text-transform: uppercase;
    }

    .pedidos-app-7h .pa-table tbody td:first-child,
    .pedidos-app-7h .pa-table tbody td:nth-child(2),
    .pedidos-app-7h .pa-table tbody td:nth-child(3) {
        grid-column: 1 / -1;
    }

    .pedidos-app-7h .pa-table tbody td:last-child {
        border-bottom: 0 !important;
    }

    .pedidos-app-7h .pa-table tbody tr.pa-empty-row {
        display: block;
        grid-column: 1 / -1;
    }

    .pedidos-app-7h .pa-table .pa-empty-row td {
        display: block;
        width: 100%;
    }
}

@media (max-width: 1100px) {
    .pa-stats {
        grid-template-columns: repeat(2,minmax(0,1fr));
    }
}

@media (max-width: 800px) {
    .pedidos-app-7h .pa-table tbody {
        grid-template-columns: 1fr;
    }

    .pa-hero-left {
        align-items: flex-start;
    }

    .pa-hero-total {
        width: 100%;
    }
}

@media (max-width: 520px) {
    .pa-hero-content {
        padding: 23px;
    }

    .pa-hero-left {
        flex-direction: column;
    }

    .pa-logo {
        width: 58px;
        height: 58px;
        flex-basis: 58px;
    }

    .pa-stats {
        grid-template-columns: 1fr;
    }

    .pedidos-app-7h .pa-table tbody tr.pa-order-row {
        grid-template-columns: 1fr;
    }

    .pedidos-app-7h .pa-table tbody td:first-child,
    .pedidos-app-7h .pa-table tbody td:nth-child(2),
    .pedidos-app-7h .pa-table tbody td:nth-child(3) {
        grid-column: auto;
    }

    .pa-panel-header {
        padding: 19px !important;
    }
}

/* ANIMACIONES */

@keyframes pa-appear {
    from {
        opacity: 0;
        transform: translateY(16px);
    }
    to {
        opacity: 1;
        transform: none;
    }
}

@media (prefers-reduced-motion: reduce) {
    .pedidos-app-7h *,
    .pedidos-app-7h *::before,
    .pedidos-app-7h *::after {
        animation: none !important;
        transition: none !important;
    }
}

</style>

@endsection
