@extends('adminlte::page')

@section('title', 'Ventas')

@section('content')
<div class="container-fluid ventas-7h py-3">

    <div class="ventas-hero card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row align-items-center">

                <div class="col-lg-8 d-flex align-items-center">
                    <div class="ventas-logo mr-3">
                        <img src="{{ asset('img/logo-7h-bull.png') }}" alt="Carnicería 7 Hermanos">
                    </div>

                    <div>
                        <span class="ventas-label">Operación diaria</span>
                        <h1 class="ventas-title mb-1">Historial de ventas</h1>
                        <p class="ventas-text mb-0">
                            Consulta ventas registradas, importes, clientes y métodos de pago.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 mt-3 mt-lg-0">
                    <div class="ventas-actions">
                        <a href="{{ route('pdf.ventas') }}" class="btn btn-pdf" target="iframeDescargaPDF">
                            <i class="fas fa-file-pdf mr-1"></i>
                            Generar PDF
                        </a>

                        <a href="{{ route('ventas.create') }}" class="btn btn-nueva-venta">
                            <i class="fas fa-cash-register mr-1"></i>
                            Nueva venta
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

        <div class="col-xl-4 col-md-6">
            <div class="metric-card metric-red">
                <div>
                    <span>Total de ventas</span>
                    <strong>{{ $ventas->count() }}</strong>
                    <small>Registros encontrados</small>
                </div>
                <i class="fas fa-receipt"></i>
            </div>
        </div>

        <div class="col-xl-4 col-md-6">
            <div class="metric-card metric-gold">
                <div>
                    <span>Importe vendido</span>
                    <strong>${{ number_format($ventas->sum('total'), 2) }}</strong>
                    <small>Total acumulado</small>
                </div>
                <i class="fas fa-dollar-sign"></i>
            </div>
        </div>

        <div class="col-xl-4 col-md-12">
            <div class="metric-card metric-dark">
                <div>
                    <span>Ventas completadas</span>
                    <strong>{{ $ventas->where('estado', 'Completada')->count() }}</strong>
                    <small>Operación finalizada</small>
                </div>
                <i class="fas fa-check-circle"></i>
            </div>
        </div>

    </div>

    <div class="card card-ventas shadow-sm">
        <div class="card-header">
            <div>
                <h3 class="card-title mb-0">
                    <i class="fas fa-list mr-2"></i>
                    Lista de ventas registradas
                </h3>
                <small>Últimas ventas ordenadas de la más reciente a la más antigua.</small>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table tabla-ventas mb-0">
                    <thead>
                        <tr>
                            <th>Folio</th>
                            <th>Fecha</th>
                            <th>Empleado</th>
                            <th>Cliente</th>
                            <th>Método</th>
                            <th class="text-right">Subtotal</th>
                            <th class="text-right">Descuento</th>
                            <th class="text-right">Total</th>
                            <th class="text-center">Estado</th>
                            <th width="120" class="text-center">Acciones</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($ventas as $venta)
                            <tr>
                                <td>
                                    <span class="folio-badge">
                                        #{{ str_pad($venta->id_venta, 4, '0', STR_PAD_LEFT) }}
                                    </span>
                                </td>

                                <td>
                                    <strong>{{ \Carbon\Carbon::parse($venta->fecha_venta)->format('d/m/Y') }}</strong>
                                    <br>
                                    <small class="text-muted">
                                        {{ \Carbon\Carbon::parse($venta->fecha_venta)->format('h:i A') }}
                                    </small>
                                </td>

                                <td>
                                    <div class="persona-cell">
                                        <i class="fas fa-user-tie"></i>
                                        <span>
                                            {{ $venta->empleado->nombre ?? 'Sin empleado' }}
                                            {{ $venta->empleado->apellido ?? '' }}
                                        </span>
                                    </div>
                                </td>

                                <td>
                                    <div class="persona-cell">
                                        <i class="fas fa-user"></i>
                                        <span>
                                            @if($venta->cliente)
                                                {{ $venta->cliente->nombre }} {{ $venta->cliente->apellido }}
                                            @else
                                                Público general
                                            @endif
                                        </span>
                                    </div>
                                </td>

                                <td>
                                    @if($venta->metodo_pago == 'Efectivo')
                                        <span class="payment-badge payment-cash">
                                            <i class="fas fa-money-bill-wave mr-1"></i>
                                            Efectivo
                                        </span>
                                    @elseif($venta->metodo_pago == 'Tarjeta')
                                        <span class="payment-badge payment-card">
                                            <i class="fas fa-credit-card mr-1"></i>
                                            Tarjeta
                                        </span>
                                    @else
                                        <span class="payment-badge payment-transfer">
                                            <i class="fas fa-university mr-1"></i>
                                            {{ $venta->metodo_pago }}
                                        </span>
                                    @endif
                                </td>

                                <td class="text-right">
                                    ${{ number_format($venta->subtotal, 2) }}
                                </td>

                                <td class="text-right">
                                    ${{ number_format($venta->descuento ?? 0, 2) }}
                                </td>

                                <td class="text-right total-cell">
                                    ${{ number_format($venta->total, 2) }}
                                </td>

                                <td class="text-center">
                                    @if($venta->estado == 'Completada')
                                        <span class="estado-badge estado-completada">
                                            <i class="fas fa-check mr-1"></i>
                                            Completada
                                        </span>
                                    @else
                                        <span class="estado-badge estado-otro">
                                            {{ $venta->estado }}
                                        </span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <a href="{{ route('ventas.show', $venta->id_venta) }}" class="btn btn-ver btn-sm">
                                        <i class="fas fa-eye mr-1"></i>
                                        Ver
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10">
                                    <div class="empty-state text-center py-5">
                                        <i class="fas fa-receipt"></i>
                                        <h5 class="mt-3 mb-1">No hay ventas registradas</h5>
                                        <p class="text-muted mb-3">
                                            Cuando registres una venta aparecerá en esta lista.
                                        </p>

                                        <a href="{{ route('ventas.create') }}" class="btn btn-nueva-venta">
                                            <i class="fas fa-cash-register mr-1"></i>
                                            Registrar primera venta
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

    .ventas-7h {
        color: var(--carbon-7h);
    }

    .ventas-hero {
        background:
            linear-gradient(135deg, rgba(122, 11, 11, .96), rgba(33, 24, 21, .94)),
            url("{{ asset('img/logo-7h-full.jpg') }}");
        background-size: cover;
        background-position: center;
        color: #fff;
        border-radius: 12px;
        overflow: hidden;
    }

    .ventas-hero .card-body {
        padding: 1.55rem 1.7rem;
    }

    .ventas-logo {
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

    .ventas-logo img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
    }

    .ventas-label {
        display: inline-block;
        color: #f3c27c;
        font-weight: 800;
        letter-spacing: .08em;
        text-transform: uppercase;
        font-size: .78rem;
        margin-bottom: .25rem;
    }

    .ventas-title {
        font-size: 1.9rem;
        font-weight: 900;
    }

    .ventas-text {
        color: rgba(255, 255, 255, .88);
        font-weight: 500;
    }

    .ventas-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: .75rem;
        flex-wrap: wrap;
    }

    .btn-pdf,
    .btn-nueva-venta {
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

    .btn-nueva-venta {
        background: var(--rojo-vivo-7h);
        border-color: var(--rojo-vivo-7h);
        color: #fff;
        box-shadow: 0 12px 24px rgba(227, 52, 69, .25);
    }

    .btn-nueva-venta:hover {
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
        font-size: 2rem;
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

    .metric-gold {
        background: linear-gradient(135deg, #8a5b24, #c9964d);
    }

    .metric-dark {
        background: linear-gradient(135deg, #211815, #4b3932);
    }

    .card-ventas {
        border: 0;
        border-radius: 12px;
        overflow: hidden;
    }

    .card-ventas .card-header {
        background: #fff;
        border-bottom: 1px solid rgba(33, 24, 21, .08);
        padding: 1rem 1.15rem;
    }

    .card-ventas .card-title {
        font-weight: 900;
        color: var(--carbon-7h);
    }

    .card-ventas .card-header small {
        color: var(--gris-7h);
        font-weight: 600;
    }

    .tabla-ventas thead th {
        background: var(--carbon-7h);
        color: #fff;
        border-color: rgba(255, 255, 255, .08);
        font-size: .78rem;
        text-transform: uppercase;
        letter-spacing: .04em;
        vertical-align: middle;
        white-space: nowrap;
    }

    .tabla-ventas td {
        vertical-align: middle;
        border-color: rgba(33, 24, 21, .08);
        white-space: nowrap;
    }

    .tabla-ventas tbody tr:nth-child(even) {
        background: #fffaf3;
    }

    .tabla-ventas tbody tr:hover {
        background: #fff2e4;
    }

    .folio-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: var(--marfil-7h);
        color: var(--rojo-7h);
        border: 1px solid rgba(178, 13, 18, .16);
        border-radius: 999px;
        padding: .35rem .7rem;
        font-weight: 900;
    }

    .persona-cell {
        display: flex;
        align-items: center;
        gap: .5rem;
        font-weight: 700;
    }

    .persona-cell i {
        width: 28px;
        height: 28px;
        border-radius: 8px;
        background: var(--marfil-7h);
        color: var(--rojo-7h);
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .payment-badge,
    .estado-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 999px;
        padding: .38rem .7rem;
        font-weight: 800;
        font-size: .82rem;
    }

    .payment-cash {
        background: #eaf8ee;
        color: #16803a;
    }

    .payment-card {
        background: #eef4ff;
        color: #245bb8;
    }

    .payment-transfer {
        background: #fff3df;
        color: #a45b00;
    }

    .estado-completada {
        background: #eaf8ee;
        color: #16803a;
    }

    .estado-otro {
        background: #eeeeee;
        color: #555;
    }

    .total-cell {
        color: var(--rojo-7h);
        font-size: 1rem;
        font-weight: 900;
    }

    .btn-ver {
        background: var(--carbon-7h);
        border-color: var(--carbon-7h);
        color: #fff;
        border-radius: 8px;
        font-weight: 800;
    }

    .btn-ver:hover {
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
        .ventas-actions {
            justify-content: flex-start;
        }
    }

    @media (max-width: 767px) {
        .ventas-hero .card-body {
            padding: 1.2rem;
        }

        .ventas-logo {
            width: 64px;
            height: 64px;
        }

        .ventas-title {
            font-size: 1.45rem;
        }

        .btn-pdf,
        .btn-nueva-venta {
            width: 100%;
        }

        .metric-card strong {
            font-size: 1.65rem;
        }
    }
</style>
@endsection