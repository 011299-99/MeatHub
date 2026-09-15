@extends('adminlte::page')

@section('title', 'Tablero')
@section('plugins.Chartjs', true)

@section('content')
@php
    $totalVentas = $totalVentas ?? 0;
    $importeVentas = $importeVentas ?? 0;
    $totalProductos = $totalProductos ?? 0;
    $totalStockBajo = $totalStockBajo ?? 0;
    $anioActual = $anioActual ?? now()->year;

    $ventasMesLabels = $ventasMesLabels ?? [
        'Enero', 'Febrero', 'Marzo', 'Abril', 'Mayo', 'Junio',
        'Julio', 'Agosto', 'Septiembre', 'Octubre', 'Noviembre', 'Diciembre'
    ];

    $ventasMesData = $ventasMesData ?? [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0];

    $productosVendidosLabels = $productosVendidosLabels ?? [];
    $productosVendidosData = $productosVendidosData ?? [];

    $stockBajoLabels = $stockBajoLabels ?? [];
    $stockBajoData = $stockBajoData ?? [];
@endphp

<div class="container-fluid tablero-7h py-3">

    <div class="card hero-7h border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row align-items-center">

                <div class="col-lg-8 d-flex align-items-center">
                    <div class="hero-logo mr-3">
                        <img src="{{ asset('img/logo-7h-bull.png') }}" alt="Carnicería 7 Hermanos">
                    </div>

                    <div>
                        <span class="hero-label">Panel administrativo</span>
                        <h1 class="hero-title mb-1">Tablero general</h1>
                        <p class="hero-text mb-0">
                            Resumen de ventas, inventario y operación diaria de Carnicería 7 Hermanos.
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 mt-3 mt-lg-0">
                    <div class="hero-actions">
                        <div class="hero-date">
                            <i class="fas fa-calendar-day mr-2"></i>
                            {{ now()->format('d/m/Y') }}
                        </div>

                        <a href="{{ route('ventas.create') }}" class="btn btn-7h">
                            <i class="fas fa-cash-register mr-1"></i>
                            Nueva venta
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="row">

        <div class="col-xl-3 col-md-6">
            <a href="{{ route('ventas.index') }}" class="metric-card metric-red">
                <div>
                    <span>Ventas registradas</span>
                    <strong>{{ $totalVentas }}</strong>
                    <small>Historial de ventas</small>
                </div>
                <i class="fas fa-receipt"></i>
            </a>
        </div>

        <div class="col-xl-3 col-md-6">
            <a href="{{ route('ventas.index') }}" class="metric-card metric-gold">
                <div>
                    <span>Importe vendido</span>
                    <strong>${{ number_format($importeVentas, 2) }}</strong>
                    <small>Total acumulado</small>
                </div>
                <i class="fas fa-dollar-sign"></i>
            </a>
        </div>

        <div class="col-xl-3 col-md-6">
            <a href="{{ route('productos.index') }}" class="metric-card metric-dark">
                <div>
                    <span>Productos</span>
                    <strong>{{ $totalProductos }}</strong>
                    <small>Inventario registrado</small>
                </div>
                <i class="fas fa-boxes"></i>
            </a>
        </div>

        <div class="col-xl-3 col-md-6">
            <a href="{{ route('productos.index') }}" class="metric-card metric-alert">
                <div>
                    <span>Stock bajo</span>
                    <strong>{{ $totalStockBajo }}</strong>
                    <small>Productos por revisar</small>
                </div>
                <i class="fas fa-exclamation-triangle"></i>
            </a>
        </div>

    </div>

    <div class="row mt-2">

        <div class="col-lg-8">
            <div class="card card-7h shadow-sm">
                <div class="card-header">
                    <div>
                        <h3 class="card-title mb-0">
                            <i class="fas fa-chart-line mr-2"></i>
                            Ventas por mes
                        </h3>
                        <small>Año {{ $anioActual }}</small>
                    </div>
                </div>

                <div class="card-body">
                    <div class="chart-box chart-box-line">
                        <canvas id="graficaVentasMes"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card card-7h shadow-sm">
                <div class="card-header">
                    <div>
                        <h3 class="card-title mb-0">
                            <i class="fas fa-medal mr-2"></i>
                            Más vendidos
                        </h3>
                        <small>Top 5 productos</small>
                    </div>
                </div>

                <div class="card-body">
                    <div class="chart-box chart-box-donut">
                        <canvas id="graficaProductosVendidos"></canvas>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="row">

        <div class="col-lg-8">
            <div class="card card-7h shadow-sm">
                <div class="card-header">
                    <div>
                        <h3 class="card-title mb-0">
                            <i class="fas fa-warehouse mr-2"></i>
                            Productos con stock bajo
                        </h3>
                        <small>Inventario que requiere atención</small>
                    </div>
                </div>

                <div class="card-body">
                    <div class="chart-box chart-box-bar">
                        <canvas id="graficaStockBajo"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card card-7h accesos-7h shadow-sm">
                <div class="card-header">
                    <div>
                        <h3 class="card-title mb-0">
                            <i class="fas fa-bolt mr-2"></i>
                            Accesos rápidos
                        </h3>
                        <small>Operación diaria</small>
                    </div>
                </div>

                <div class="card-body">
                    <a href="{{ route('ventas.create') }}" class="quick-link">
                        <i class="fas fa-cash-register"></i>
                        <span>Nueva venta</span>
                    </a>

                    <a href="{{ route('productos.index') }}" class="quick-link">
                        <i class="fas fa-box-open"></i>
                        <span>Revisar inventario</span>
                    </a>

                    <a href="{{ route('categorias.index') }}" class="quick-link">
                        <i class="fas fa-tags"></i>
                        <span>Administrar categorías</span>
                    </a>

                    <a href="{{ route('proveedores.index') }}" class="quick-link">
                        <i class="fas fa-truck"></i>
                        <span>Administrar proveedores</span>
                    </a>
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

    .tablero-7h {
        color: var(--carbon-7h);
    }

    .hero-7h {
        background:
            linear-gradient(135deg, rgba(122, 11, 11, .96), rgba(33, 24, 21, .94)),
            url("{{ asset('img/logo-7h-full.jpg') }}");
        background-size: cover;
        background-position: center;
        color: #fff;
        border-radius: 12px;
        overflow: hidden;
    }

    .hero-7h .card-body {
        padding: 1.7rem 1.85rem;
    }

    .hero-logo {
        width: 82px;
        height: 82px;
        background: #fff;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 14px 35px rgba(0, 0, 0, .25);
        flex: 0 0 auto;
        overflow: hidden;
        padding: 9px;
    }

    .hero-logo img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        object-position: center;
        display: block;
    }

    .hero-label {
        display: inline-block;
        color: #f3c27c;
        font-weight: 800;
        letter-spacing: .08em;
        text-transform: uppercase;
        font-size: .78rem;
        margin-bottom: .25rem;
    }

    .hero-title {
        font-size: 2rem;
        font-weight: 900;
    }

    .hero-text {
        color: rgba(255, 255, 255, .88);
        font-size: 1rem;
        font-weight: 500;
    }

    .hero-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: .75rem;
        flex-wrap: wrap;
    }

    .hero-date {
        height: 48px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: rgba(255, 255, 255, .14);
        border: 1px solid rgba(255, 255, 255, .22);
        color: #fff;
        padding: 0 1.05rem;
        border-radius: 999px;
        font-weight: 800;
        box-shadow: inset 0 1px 0 rgba(255, 255, 255, .08);
    }

    .btn-7h {
        height: 48px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: var(--rojo-vivo-7h);
        border-color: var(--rojo-vivo-7h);
        color: #fff;
        font-weight: 900;
        border-radius: 10px;
        padding: 0 1.2rem;
        box-shadow: 0 12px 24px rgba(227, 52, 69, .25);
    }

    .btn-7h:hover {
        background: #c82031;
        border-color: #c82031;
        color: #fff;
    }

    .metric-card {
        min-height: 128px;
        border-radius: 12px;
        padding: 1.15rem;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 1rem;
        text-decoration: none;
        box-shadow: 0 12px 26px rgba(33, 24, 21, .12);
        transition: .18s ease;
        overflow: hidden;
        position: relative;
    }

    .metric-card:hover {
        color: #fff;
        text-decoration: none;
        transform: translateY(-3px);
        box-shadow: 0 18px 34px rgba(33, 24, 21, .18);
    }

    .metric-card span {
        display: block;
        font-size: .85rem;
        text-transform: uppercase;
        letter-spacing: .04em;
        opacity: .86;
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

    .metric-alert {
        background: linear-gradient(135deg, #a45b00, #f0a11a);
    }

    .card-7h {
        border: 0;
        border-radius: 12px;
        overflow: hidden;
        margin-bottom: 1rem;
    }

    .card-7h .card-header {
        background: #fff;
        border-bottom: 1px solid rgba(33, 24, 21, .08);
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 1rem 1.15rem;
    }

    .card-7h .card-title {
        font-weight: 800;
        color: var(--carbon-7h);
    }

    .card-7h .card-header small {
        color: var(--gris-7h);
        font-weight: 600;
    }

    .chart-box {
        position: relative;
        width: 100%;
    }

    .chart-box-line {
        height: 260px;
    }

    .chart-box-donut {
        height: 305px;
    }

    .chart-box-bar {
        height: 230px;
    }

    .chart-box canvas {
        width: 100% !important;
        height: 100% !important;
    }

    .quick-link {
        display: flex;
        align-items: center;
        gap: .85rem;
        background: var(--marfil-7h);
        color: var(--carbon-7h);
        padding: .9rem 1rem;
        border-radius: 10px;
        margin-bottom: .75rem;
        font-weight: 800;
        text-decoration: none;
        border: 1px solid rgba(33, 24, 21, .08);
        transition: .16s ease;
    }

    .quick-link:hover {
        color: var(--rojo-7h);
        text-decoration: none;
        transform: translateX(4px);
        border-color: rgba(178, 13, 18, .25);
    }

    .quick-link i {
        width: 38px;
        height: 38px;
        border-radius: 9px;
        background: var(--rojo-7h);
        color: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    @media (max-width: 991px) {
        .hero-actions {
            justify-content: flex-start;
        }
    }

    @media (max-width: 767px) {
        .hero-7h .card-body {
            padding: 1.25rem;
        }

        .hero-title {
            font-size: 1.55rem;
        }

        .hero-logo {
            width: 66px;
            height: 66px;
            padding: 7px;
        }

        .hero-actions .btn-7h,
        .hero-date {
            width: 100%;
        }

        .metric-card strong {
            font-size: 1.7rem;
        }

        .chart-box-line,
        .chart-box-donut,
        .chart-box-bar {
            height: 260px;
        }
    }
</style>
@endsection

@section('js')
<script>
    document.addEventListener('DOMContentLoaded', function () {

        function iniciarGraficas() {
            if (typeof Chart === 'undefined') {
                console.error('Chart.js no está cargado.');
                return;
            }

            const ventasMesLabels = @json($ventasMesLabels);
            const ventasMesData = @json($ventasMesData);

            const productosVendidosLabelsOriginal = @json($productosVendidosLabels);
            const productosVendidosDataOriginal = @json($productosVendidosData);

            const stockBajoLabelsOriginal = @json($stockBajoLabels);
            const stockBajoDataOriginal = @json($stockBajoData);

            const productosVendidosLabels = productosVendidosLabelsOriginal.length
                ? productosVendidosLabelsOriginal
                : ['Sin ventas registradas'];

            const productosVendidosData = productosVendidosDataOriginal.length
                ? productosVendidosDataOriginal
                : [1];

            const stockBajoLabels = stockBajoLabelsOriginal.length
                ? stockBajoLabelsOriginal
                : ['Sin productos con stock bajo'];

            const stockBajoData = stockBajoDataOriginal.length
                ? stockBajoDataOriginal
                : [0];

            if (Chart.defaults.global) {
                Chart.defaults.global.defaultFontFamily = "'Source Sans Pro', 'Segoe UI', sans-serif";
                Chart.defaults.global.defaultFontColor = '#5f5550';
            }

            const canvasVentasMes = document.getElementById('graficaVentasMes');
            const canvasProductosVendidos = document.getElementById('graficaProductosVendidos');
            const canvasStockBajo = document.getElementById('graficaStockBajo');

            if (canvasVentasMes) {
                new Chart(canvasVentasMes, {
                    type: 'line',
                    data: {
                        labels: ventasMesLabels,
                        datasets: [{
                            label: 'Ventas',
                            data: ventasMesData,
                            borderColor: '#b20d12',
                            backgroundColor: 'rgba(178, 13, 18, .12)',
                            pointBackgroundColor: '#b20d12',
                            pointBorderColor: '#ffffff',
                            pointBorderWidth: 2,
                            pointRadius: 4,
                            borderWidth: 3,
                            lineTension: .32,
                            fill: true
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        legend: {
                            display: false
                        },
                        tooltips: {
                            callbacks: {
                                label: function (tooltipItem) {
                                    return '$' + Number(tooltipItem.yLabel).toFixed(2);
                                }
                            }
                        },
                        scales: {
                            yAxes: [{
                                ticks: {
                                    beginAtZero: true,
                                    callback: function (value) {
                                        return '$' + value;
                                    }
                                },
                                gridLines: {
                                    color: 'rgba(33, 24, 21, .07)'
                                }
                            }],
                            xAxes: [{
                                gridLines: {
                                    display: false
                                }
                            }]
                        }
                    }
                });
            }

            if (canvasProductosVendidos) {
                new Chart(canvasProductosVendidos, {
                    type: 'doughnut',
                    data: {
                        labels: productosVendidosLabels,
                        datasets: [{
                            data: productosVendidosData,
                            backgroundColor: [
                                '#b20d12',
                                '#b8894a',
                                '#211815',
                                '#e33445',
                                '#7a0b0b'
                            ],
                            borderWidth: 3,
                            borderColor: '#ffffff'
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        cutoutPercentage: 62,
                        legend: {
                            position: 'bottom',
                            labels: {
                                boxWidth: 12,
                                padding: 14
                            }
                        },
                        tooltips: {
                            callbacks: {
                                label: function (tooltipItem, data) {
                                    const label = data.labels[tooltipItem.index] || '';
                                    const value = data.datasets[0].data[tooltipItem.index] || 0;
                                    return label + ': ' + value;
                                }
                            }
                        }
                    }
                });
            }

            if (canvasStockBajo) {
                new Chart(canvasStockBajo, {
                    type: 'bar',
                    data: {
                        labels: stockBajoLabels,
                        datasets: [{
                            label: 'Stock disponible',
                            data: stockBajoData,
                            backgroundColor: '#b8894a',
                            borderColor: '#8a5b24',
                            borderWidth: 1
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        legend: {
                            display: false
                        },
                        scales: {
                            yAxes: [{
                                ticks: {
                                    beginAtZero: true
                                },
                                gridLines: {
                                    color: 'rgba(33, 24, 21, .07)'
                                }
                            }],
                            xAxes: [{
                                gridLines: {
                                    display: false
                                }
                            }]
                        }
                    }
                });
            }
        }

        if (typeof Chart === 'undefined') {
            const script = document.createElement('script');
            script.src = 'https://cdn.jsdelivr.net/npm/chart.js@2.9.4/dist/Chart.min.js';
            script.onload = iniciarGraficas;
            script.onerror = function () {
                console.error('No se pudo cargar Chart.js desde CDN.');
            };
            document.head.appendChild(script);
        } else {
            iniciarGraficas();
        }

    });
</script>
@endsection