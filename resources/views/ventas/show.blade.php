@extends('adminlte::page')

@section('title', 'Detalle de venta')

@section('content')
<div class="container-fluid venta-detalle-7h mp51-screen py-3">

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


/* ============================================================
   MEATPOINT / 7 HERMANOS — EDICIÓN BOUTIQUE V51
   Capa visual local. Conserva los elementos y lógica originales.
   ============================================================ */
:root {
    --mp51-wine: #661125;
    --mp51-dark: #34101d;
    --mp51-red: #ac263d;
    --mp51-gold: #dfb577;
    --mp51-paper: #fffdf9;
    --mp51-bg: #fbf7f1;
    --mp51-ink: #36212a;
    --mp51-muted: #82727a;
    --mp51-stroke: rgba(102,17,37,.10);
    --mp51-ease: cubic-bezier(.22,1,.36,1);
}
.content-wrapper:has(.mp51-screen) {
    background: radial-gradient(ellipse 48rem 34rem at 95% 0%, rgba(190,91,90,.07),transparent 70%),radial-gradient(ellipse 34rem 34rem at 0% 96%,rgba(218,170,108,.10),transparent 70%),#faf6f1 !important;
}
.mp51-screen {
    font-family: 'DM Sans',sans-serif;
    color:var(--mp51-ink);
    max-width:1660px;
    margin-inline:auto;
    padding-left:clamp(12px,2vw,34px) !important;
    padding-right:clamp(12px,2vw,34px) !important;
}
.mp51-screen .card,
.mp51-screen .metric-card {
    border-radius:22px !important;
    border:1px solid var(--mp51-stroke) !important;
    box-shadow:0 10px 36px rgba(72,29,38,.07) !important;
    transition:transform .3s var(--mp51-ease),box-shadow .3s ease,border-color .3s ease;
}
.mp51-screen .card:hover,
.mp51-screen .metric-card:hover {
    box-shadow:0 20px 52px rgba(72,29,38,.115) !important;
}
.mp51-screen .card-venta,
.mp51-screen .card-ventas,
.mp51-screen .card-detalle,
.mp51-screen .ticket-venta { background:#fffdf9 !important; overflow:hidden; }
.mp51-screen .card-header {
    padding:22px 26px !important;
    background:linear-gradient(110deg,#fffdfb,#fcf4ef) !important;
    border-bottom:1px solid var(--mp51-stroke) !important;
}
.mp51-screen .card-header h3,
.mp51-screen .card-title {
    font-family:'Manrope',sans-serif;
    font-weight:800 !important;
    letter-spacing:-.035em;
    color:var(--mp51-ink) !important;
}
.mp51-screen .card-header h3 i { color:var(--mp51-red); }
.mp51-screen .card-header small { color:var(--mp51-muted) !important; line-height:1.6; }
.mp51-screen .form-control,
.mp51-screen .custom-select,
.mp51-screen textarea {
    background-color:#fffefa;
    border:1px solid #e8dcda;
    border-radius:11px;
    color:#3e2630;
    min-height:40px;
    transition:border-color .2s,box-shadow .2s;
}
.mp51-screen .form-control:focus,
.mp51-screen .custom-select:focus,
.mp51-screen textarea:focus {
    background-color:#fff;
    border-color:#b85e71;
    box-shadow:0 0 0 4px rgba(172,38,61,.08);
}
.mp51-screen label {font-size:.83rem;font-weight:800;color:#56434a;letter-spacing:.01em;}
.mp51-screen .btn {
    border-radius:11px;
    font-weight:800;
    transition:transform .25s var(--mp51-ease),box-shadow .25s ease,background .2s ease;
}
.mp51-screen .btn:hover:not(:disabled) {transform:translateY(-2px);}
.mp51-screen .btn:focus-visible,
.mp51-screen a:focus-visible {outline:3px solid var(--mp51-gold);outline-offset:3px;}
.mp51-screen .alert {border:0;border-radius:14px;box-shadow:0 8px 20px rgba(38,16,24,.06);}
.mp51-screen .table-responsive { scrollbar-color:#bfa8a4 transparent; }
.mp51-screen .table { margin-bottom:0; }
.mp51-screen .table thead th {
    background:#411321 !important;
    color:#fff8f0 !important;
    border-color:transparent !important;
    font-family:'DM Sans',sans-serif;
    font-size:.72rem;
    letter-spacing:.075em;
    font-weight:800;
    padding:17px 15px !important;
    vertical-align:middle;
}
.mp51-screen .table tbody td {
    color:#4f3c43;
    border-color:#f1e9e4;
    padding:16px 15px;
    vertical-align:middle;
}
.mp51-screen .table tbody tr { transition:background .2s ease; }
.mp51-screen .table tbody tr:hover { background:#fff5ec !important; }
.mp51-screen .input-group-text {background:#f9ece7;border-color:#e8dcda;color:#8d3049;font-weight:800;}
.mp51-screen .empty-state,
.mp51-screen .empty-products {color:var(--mp51-muted);}
/* Cabeceras de las tres pantallas */
.mp51-screen .venta-hero,
.mp51-screen .ventas-hero,
.mp51-screen .detalle-hero {
    position:relative;
    isolation:isolate;
    border:1px solid rgba(249,225,199,.18) !important;
    border-radius:25px !important;
    overflow:hidden;
    background:linear-gradient(115deg,#390b19 0%,#69152c 60%,#9f2340 100%) !important;
    box-shadow:0 20px 50px rgba(76,12,34,.18) !important;
    animation:mp51-enter .65s var(--mp51-ease) both;
}
.mp51-screen .venta-hero::before,
.mp51-screen .ventas-hero::before,
.mp51-screen .detalle-hero::before {
    content:"";
    position:absolute;
    z-index:0;
    inset:-80px -90px -90px auto;
    width:min(50%,550px);
    border:1px solid rgba(251,222,184,.25);
    border-radius:50%;
    box-shadow:0 0 0 50px rgba(252,210,161,.055),0 0 0 110px rgba(252,210,161,.028);
    pointer-events:none;
    animation:mp51-orbit 8s ease-in-out infinite;
}
.mp51-screen .venta-hero::after,
.mp51-screen .ventas-hero::after,
.mp51-screen .detalle-hero::after {
    content:"";
    position:absolute;
    width:290px;height:290px;
    left:25%;top:-180px;
    background:radial-gradient(circle,rgba(245,194,128,.18),transparent 68%);
    pointer-events:none;
}
.mp51-screen .venta-hero .card-body,
.mp51-screen .ventas-hero .card-body,
.mp51-screen .detalle-hero .card-body {
    position:relative;z-index:1;
    padding:clamp(24px,3vw,42px) !important;
    background:transparent !important;
}
.mp51-screen .venta-label,
.mp51-screen .ventas-label,
.mp51-screen .detalle-label {
    color:#f1cf9b !important;
    font-size:.70rem !important;
    letter-spacing:.20em !important;
    font-weight:800;
    margin-bottom:9px;
}
.mp51-screen .venta-title,
.mp51-screen .ventas-title,
.mp51-screen .detalle-title {
    color:#fff !important;
    font-family:'Manrope',sans-serif;
    font-size:clamp(1.65rem,2.45vw,2.65rem) !important;
    font-weight:800 !important;
    letter-spacing:-.055em;
    line-height:1.15;
}
.mp51-screen .venta-text,
.mp51-screen .ventas-text,
.mp51-screen .detalle-text {color:#f0d5d8 !important;font-size:.91rem;line-height:1.7;}
.mp51-screen .venta-logo,
.mp51-screen .ventas-logo,
.mp51-screen .detalle-logo {
    border-radius:20px !important;
    width:78px;height:78px;flex:0 0 78px;
    background:#fff9ef !important;
    border:1px solid rgba(255,255,255,.4);
    padding:11px;
    box-shadow:0 15px 35px rgba(26,0,9,.18);
    transition:transform .35s var(--mp51-ease);
}
.mp51-screen .venta-logo:hover,
.mp51-screen .ventas-logo:hover,
.mp51-screen .detalle-logo:hover {transform:translateY(-5px) rotate(-5deg);}
.mp51-screen .venta-hero .btn,
.mp51-screen .ventas-hero .btn,
.mp51-screen .detalle-hero .btn {
    border-radius:12px;
    min-height:46px;
    padding:10px 18px;
    border:1px solid rgba(255,255,255,.3);
    backdrop-filter:blur(8px);
}
.mp51-screen .btn-regresar,
.mp51-screen .btn-pdf {
    color:white !important;
    background:rgba(255,255,255,.11) !important;
    border-color:rgba(255,255,255,.28) !important;
}
.mp51-screen .btn-regresar:hover,
.mp51-screen .btn-pdf:hover {background:rgba(255,255,255,.22) !important;color:white !important;}
.mp51-screen .btn-nueva-venta,
.mp51-screen .btn-imprimir,
.mp51-screen .btn-agregar,
.mp51-screen .btn-guardar {
    background:linear-gradient(110deg,#8b1630,#bc2f48) !important;
    color:#fff !important;
    border-color:transparent !important;
    box-shadow:0 9px 24px rgba(106,17,37,.19);
}
.mp51-screen .btn-nueva-venta:hover,
.mp51-screen .btn-imprimir:hover,
.mp51-screen .btn-agregar:hover,
.mp51-screen .btn-guardar:hover {background:linear-gradient(110deg,#711126,#a9233d) !important;box-shadow:0 15px 28px rgba(106,17,37,.25);}
@keyframes mp51-enter {from{opacity:0;transform:translateY(18px)}to{opacity:1;transform:none}}
@keyframes mp51-orbit {50%{transform:translate(-12px,12px) scale(1.05)}}
@media (max-width:767px) {
    .mp51-screen .venta-hero .card-body,
    .mp51-screen .ventas-hero .card-body,
    .mp51-screen .detalle-hero .card-body {padding:23px !important;}
    .mp51-screen .venta-logo,
    .mp51-screen .ventas-logo,
    .mp51-screen .detalle-logo {width:61px;height:61px;flex-basis:61px;padding:8px;}
    .mp51-screen .card-header {padding:18px !important;}
    .mp51-screen .table tbody td {padding:12px;}
}
@media (prefers-reduced-motion:reduce) {
    .mp51-screen *, .mp51-screen *::before, .mp51-screen *::after {animation:none !important;transition:none !important;scroll-behavior:auto !important;}
}


/* COMPROBANTE / DETALLE */
.venta-detalle-7h.mp51-screen .card-detalle .card-body {background:#fffdf9 !important;}
.venta-detalle-7h.mp51-screen .producto-cell i {border-radius:12px;background:#f9e9e4;color:#981d38;}
.venta-detalle-7h.mp51-screen .cantidad-badge {background:#fff2e8;color:#6b2839;border-color:#eddacf;}
.venta-detalle-7h.mp51-screen .subtotal-cell {color:#92203c;font-family:Manrope,sans-serif;}
.venta-detalle-7h.mp51-screen .tabla-detalle tfoot th {background:#fff9f0;color:#422734;padding:15px;}
.venta-detalle-7h.mp51-screen .tabla-detalle .total-row th {background:#401424 !important;color:white !important;}
.venta-detalle-7h.mp51-screen .ticket-venta {top:92px;border-radius:22px;}
.venta-detalle-7h.mp51-screen .ticket-header {padding:29px 22px 20px;background:linear-gradient(145deg,#fffbf6,#f9ebdf);border-bottom:2px solid #d2a467;}
.venta-detalle-7h.mp51-screen .ticket-header img {max-height:95px;width:auto;}
.venta-detalle-7h.mp51-screen .ticket-folio {padding:19px;background:linear-gradient(110deg,#451225,#8d1e3d);}
.venta-detalle-7h.mp51-screen .ticket-folio strong {font-family:Manrope,sans-serif;letter-spacing:-.04em;}
.venta-detalle-7h.mp51-screen .ticket-info {padding:13px 23px;background:#fffdf9;}
.venta-detalle-7h.mp51-screen .info-item {padding:13px 0;}
.venta-detalle-7h.mp51-screen .info-item i {border-radius:12px;background:#f9eae6;color:#981d38;}
.venta-detalle-7h.mp51-screen .ticket-total-box {padding:25px;background:linear-gradient(145deg,#fff8ee,#f7e8d8);}
.venta-detalle-7h.mp51-screen .ticket-total strong {font-family:Manrope,sans-serif;font-size:2.15rem;color:#8e1730;}
@media print {
    .venta-detalle-7h.mp51-screen .ticket-venta {position:static;box-shadow:none !important;}
    .venta-detalle-7h.mp51-screen .card {box-shadow:none !important;}
    .venta-detalle-7h.mp51-screen .detalle-hero {display:none !important;}
}

</style>
@endsection
