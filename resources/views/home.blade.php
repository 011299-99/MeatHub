
@extends('adminlte::page')

@section('title', 'Centro de operaciones | MeatPoint')

@section('plugins.Chartjs', true)

@section('content')

@php
    $totalVentas = $totalVentas ?? 0;
    $importeVentas = $importeVentas ?? 0;
    $totalProductos = $totalProductos ?? 0;
    $totalStockBajo = $totalStockBajo ?? 0;
    $anioActual = $anioActual ?? now()->year;

    $ventasMesLabels = collect(
        $ventasMesLabels ?? [
            'Enero','Febrero','Marzo','Abril',
            'Mayo','Junio','Julio','Agosto',
            'Septiembre','Octubre','Noviembre','Diciembre'
        ]
    )->values()->all();

    $ventasMesData = collect(
        $ventasMesData ?? array_fill(0, 12, 0)
    )->values()->all();

    $productosVendidosLabels = collect(
        $productosVendidosLabels ?? []
    )->values()->all();

    $productosVendidosData = collect(
        $productosVendidosData ?? []
    )->values()->all();

    $stockBajoLabels = collect(
        $stockBajoLabels ?? []
    )->values()->all();

    $stockBajoData = collect(
        $stockBajoData ?? []
    )->values()->all();
@endphp

<div class="mps-dashboard container-fluid py-3">

    {{-- ENCABEZADO --}}

    <div class="mps-page-title">

        <div>
            <span class="mps-eyebrow">
                <i class="fas fa-crown mr-1"></i>
                CARNICERÍA 7 HERMANOS · MEATPOINT
            </span>

            <h1>Centro de operaciones</h1>

            <p>
                Ventas, pedidos e inventario en un solo lugar.
            </p>
        </div>

        <span class="mps-date">
            <i class="far fa-calendar-alt"></i>
            {{ now()->translatedFormat('d M Y') }}
        </span>
    </div>

    {{-- BANNER PRINCIPAL --}}

    <section class="mps-feature">

        <div class="mps-feature-copy">

            <span class="mps-feature-kicker">
                CALIDAD PREMIUM · ADMINISTRACIÓN INTELIGENTE
            </span>

            <h2>
                La tradición de 7 Hermanos,
                ahora bajo tu control.
            </h2>

            <p>
                Consulta los movimientos del negocio,
                administra los pedidos y mantén actualizado
                el inventario desde MeatPoint.
            </p>

            <div class="mps-feature-actions">

                <a href="{{ url('ventas/create') }}">
                    <i class="fas fa-plus-circle"></i>
                    Nueva venta
                </a>

                <a
                    class="outline"
                    href="{{ url('pedidos-app') }}"
                >
                    <i class="fas fa-mobile-alt"></i>
                    Pedidos móviles
                </a>

            </div>
        </div>

        <div class="mps-feature-visual">

            <div class="mps-feature-seal">
                <img
                    src="{{ asset('img/logo-7h-bull.png') }}"
                    alt="Carnicería 7 Hermanos"
                >
            </div>

            <span class="mps-feature-caption">
                TRADICIÓN · CALIDAD · SERVICIO
            </span>

        </div>
    </section>

    {{-- ESTADÍSTICAS --}}

    <div class="mps-section">
        <div>
            <span class="mps-eyebrow">
                RESUMEN DEL NEGOCIO
            </span>

            <h3>Indicadores generales</h3>
        </div>

        <small>
            Información registrada en el sistema
        </small>
    </div>

    <div class="row">

        <div class="col-xl-3 col-md-6 mb-4">

            <a
                href="{{ url('ventas') }}"
                class="mps-metric"
            >
                <div class="mps-metric-top">
                    <span class="mps-metric-label">
                        Ventas realizadas
                    </span>

                    <span class="mps-metric-icon">
                        <i class="fas fa-receipt"></i>
                    </span>
                </div>

                <strong class="mps-metric-number">
                    {{ number_format((float)$totalVentas, 0) }}
                </strong>

                <span class="mps-metric-description">
                    Operaciones registradas
                </span>

                <span class="mps-metric-foot">
                    Ver ventas
                    <i class="fas fa-arrow-right"></i>
                </span>
            </a>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">

            <a
                href="{{ url('ventas') }}"
                class="mps-metric"
            >
                <div class="mps-metric-top">
                    <span class="mps-metric-label">
                        Importe vendido
                    </span>

                    <span class="mps-metric-icon gold">
                        <i class="fas fa-dollar-sign"></i>
                    </span>
                </div>

                <strong class="mps-metric-number">
                    ${{ number_format((float)$importeVentas, 2) }}
                </strong>

                <span class="mps-metric-description">
                    Importe total registrado
                </span>

                <span class="mps-metric-foot">
                    Consultar ventas
                    <i class="fas fa-arrow-right"></i>
                </span>
            </a>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">

            <a
                href="{{ url('productos') }}"
                class="mps-metric"
            >
                <div class="mps-metric-top">
                    <span class="mps-metric-label">
                        Productos
                    </span>

                    <span class="mps-metric-icon black">
                        <i class="fas fa-box-open"></i>
                    </span>
                </div>

                <strong class="mps-metric-number">
                    {{ number_format((float)$totalProductos, 0) }}
                </strong>

                <span class="mps-metric-description">
                    Artículos del catálogo
                </span>

                <span class="mps-metric-foot">
                    Ver inventario
                    <i class="fas fa-arrow-right"></i>
                </span>
            </a>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">

            <a
                href="{{ url('productos') }}"
                class="mps-metric"
            >
                <div class="mps-metric-top">
                    <span class="mps-metric-label">
                        Stock bajo
                    </span>

                    <span class="mps-metric-icon orange">
                        <i class="fas fa-exclamation-triangle"></i>
                    </span>
                </div>

                <strong class="mps-metric-number">
                    {{ number_format((float)$totalStockBajo, 0) }}
                </strong>

                <span class="mps-metric-description">
                    Productos por revisar
                </span>

                <span class="mps-metric-foot">
                    Revisar existencias
                    <i class="fas fa-arrow-right"></i>
                </span>
            </a>
        </div>

    </div>

    {{-- REPORTES --}}

    <div class="mps-section">
        <div>
            <span class="mps-eyebrow">
                ESTADÍSTICAS
            </span>

            <h3>Rendimiento del negocio</h3>
        </div>

        <small>Año {{ $anioActual }}</small>
    </div>

    <div class="row">

        <div class="col-xl-8 mb-4">

            <section class="mps-panel">

                <div class="mps-panel-head">

                    <span class="mps-panel-head-icon">
                        <i class="fas fa-chart-area"></i>
                    </span>

                    <div>
                        <h4>Ventas mensuales</h4>
                        <p>
                            Ingresos registrados durante
                            {{ $anioActual }}
                        </p>
                    </div>
                </div>

                <div class="mps-chart big">
                    <canvas
                        id="mpsSalesChart"
                        role="img"
                        aria-label="Ventas mensuales"
                    ></canvas>
                </div>

            </section>
        </div>

        <div class="col-xl-4 mb-4">

            <section class="mps-panel">

                <div class="mps-panel-head">

                    <span class="mps-panel-head-icon">
                        <i class="fas fa-medal"></i>
                    </span>

                    <div>
                        <h4>Productos más vendidos</h4>
                        <p>Comparativo de productos</p>
                    </div>
                </div>

                <div class="mps-chart">
                    <canvas
                        id="mpsBestChart"
                        role="img"
                        aria-label="Productos más vendidos"
                    ></canvas>
                </div>

                @if(count($productosVendidosLabels) === 0)
                    <p class="mps-empty">
                        Aún no hay ventas para comparar.
                    </p>
                @endif

            </section>
        </div>

        <div class="col-xl-7 mb-4">

            <section class="mps-panel">

                <div class="mps-panel-head">

                    <span class="mps-panel-head-icon">
                        <i class="fas fa-boxes"></i>
                    </span>

                    <div>
                        <h4>Inventario bajo mínimos</h4>
                        <p>Productos por reabastecer</p>
                    </div>
                </div>

                <div class="mps-chart">
                    <canvas
                        id="mpsStockChart"
                        role="img"
                        aria-label="Productos con stock bajo"
                    ></canvas>
                </div>

                @if(count($stockBajoLabels) === 0)
                    <p class="mps-empty">
                        No hay productos que mostrar.
                    </p>
                @endif

            </section>
        </div>

        {{-- ACCESOS RÁPIDOS --}}

        <div class="col-xl-5 mb-4">

            <section class="mps-panel">

                <div class="mps-panel-head">

                    <span class="mps-panel-head-icon">
                        <i class="fas fa-bolt"></i>
                    </span>

                    <div>
                        <h4>Accesos rápidos</h4>
                        <p>Herramientas del sistema</p>
                    </div>
                </div>

                <div class="mps-quick-grid">

                    <a
                        class="mps-quick-card"
                        href="{{ url('ventas/create') }}"
                    >
                        <i class="fas fa-cash-register"></i>
                        Nueva venta
                    </a>

                    <a
                        class="mps-quick-card"
                        href="{{ url('pedidos-app') }}"
                    >
                        <i class="fas fa-mobile-alt"></i>
                        Pedidos app
                    </a>

                    <a
                        class="mps-quick-card"
                        href="{{ url('productos') }}"
                    >
                        <i class="fas fa-box-open"></i>
                        Inventario
                    </a>

                    <a
                        class="mps-quick-card"
                        href="{{ url('categorias') }}"
                    >
                        <i class="fas fa-tags"></i>
                        Categorías
                    </a>

                    <a
                        class="mps-quick-card"
                        href="{{ url('proveedores') }}"
                    >
                        <i class="fas fa-truck"></i>
                        Proveedores
                    </a>

                    <a
                        class="mps-quick-card"
                        href="{{ url('carrusel') }}"
                    >
                        <i class="fas fa-images"></i>
                        Carrusel
                    </a>

                </div>
            </section>
        </div>

    </div>

    <div class="mps-dashboard-foot">
        <span>7 HERMANOS · MEATPOINT</span>
        <span>Desarrollado por WESOFTWARE</span>
    </div>

</div>

@endsection

@section('js')
<script>
document.addEventListener('DOMContentLoaded', function () {

    const salesLabels = @json($ventasMesLabels);
    const salesValues = @json($ventasMesData);

    const bestLabels = @json($productosVendidosLabels);
    const bestValues = @json($productosVendidosData);

    const stockLabels = @json($stockBajoLabels);
    const stockValues = @json($stockBajoData);

    function iniciarGraficas() {

        if (typeof Chart === 'undefined') {
            console.warn('Chart.js no disponible');
            return;
        }

        const version = parseInt(Chart.version, 10) || 2;
        const moderna = version >= 3;

        const opcionesBase = {
            responsive: true,
            maintainAspectRatio: false,
            animation: {
                duration: 900
            }
        };

        function moneda(valor) {
            return '$' + Number(valor || 0).toLocaleString(
                'es-MX',
                {
                    maximumFractionDigits: 2
                }
            );
        }

        /* VENTAS MENSUALES */

        const ventas = document.getElementById(
            'mpsSalesChart'
        );

        if (ventas) {

            const ctx = ventas.getContext('2d');
            const gradient = ctx.createLinearGradient(
                0, 0, 0, 320
            );

            gradient.addColorStop(
                0,
                'rgba(137,17,39,.22)'
            );

            gradient.addColorStop(
                1,
                'rgba(137,17,39,0)'
            );

            new Chart(ventas, {

                type: 'line',

                data: {
                    labels: salesLabels,

                    datasets: [{
                        label: 'Ingresos',
                        data: salesValues,

                        borderColor: '#8c1028',
                        backgroundColor: gradient,

                        borderWidth: 3,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#b12d41',
                        pointBorderWidth: 2,

                        pointRadius: 4,
                        pointHoverRadius: 6,

                        tension: .3,
                        lineTension: .3,
                        fill: true
                    }]
                },

                options: moderna ? {
                    ...opcionesBase,

                    plugins: {
                        legend: {
                            display: false
                        },

                        tooltip: {
                            callbacks: {
                                label: context =>
                                    moneda(context.parsed.y)
                            }
                        }
                    },

                    scales: {
                        x: {
                            grid: {
                                display: false
                            }
                        },

                        y: {
                            beginAtZero: true,

                            ticks: {
                                callback: value => moneda(value)
                            }
                        }
                    }
                } : {
                    ...opcionesBase,

                    legend: {
                        display: false
                    },

                    tooltips: {
                        callbacks: {
                            label: item => moneda(item.yLabel)
                        }
                    },

                    scales: {
                        xAxes: [{
                            gridLines: {
                                display: false
                            }
                        }],

                        yAxes: [{
                            ticks: {
                                beginAtZero: true,
                                callback: value => moneda(value)
                            }
                        }]
                    }
                }
            });
        }

        /* PRODUCTOS VENDIDOS */

        const productos = document.getElementById(
            'mpsBestChart'
        );

        if (productos) {

            const hayDatos =
                bestLabels.length > 0 &&
                bestValues.some(
                    valor => Number(valor) > 0
                );

            new Chart(productos, {

                type: 'doughnut',

                data: {
                    labels: hayDatos
                        ? bestLabels
                        : ['Sin ventas'],

                    datasets: [{
                        data: hayDatos
                            ? bestValues
                            : [1],

                        backgroundColor: hayDatos
                            ? [
                                '#7b1228',
                                '#d6a36a',
                                '#4d2330',
                                '#db6470',
                                '#a87f7b'
                            ]
                            : ['#f1e6df'],

                        borderColor: '#fffdfb',
                        borderWidth: 3
                    }]
                },

                options: moderna ? {
                    ...opcionesBase,

                    cutout: '67%',

                    plugins: {
                        legend: {
                            display: hayDatos,
                            position: 'bottom'
                        }
                    }
                } : {
                    ...opcionesBase,

                    cutoutPercentage: 67,

                    legend: {
                        display: hayDatos,
                        position: 'bottom'
                    }
                }
            });
        }

        /* INVENTARIO */

        const inventario = document.getElementById(
            'mpsStockChart'
        );

        if (inventario) {

            new Chart(inventario, {

                type: moderna ? 'bar' : 'horizontalBar',

                data: {
                    labels: stockLabels.length
                        ? stockLabels
                        : ['Sin productos'],

                    datasets: [{
                        label: 'Existencias (kg)',

                        data: stockLabels.length
                            ? stockValues
                            : [0],

                        backgroundColor: '#d6a36a',
                        borderColor: '#ac7144',
                        borderWidth: 1
                    }]
                },

                options: moderna ? {
                    ...opcionesBase,

                    indexAxis: 'y',

                    plugins: {
                        legend: {
                            display: false
                        }
                    },

                    scales: {
                        x: {
                            beginAtZero: true
                        },

                        y: {
                            grid: {
                                display: false
                            }
                        }
                    }
                } : {
                    ...opcionesBase,

                    legend: {
                        display: false
                    },

                    scales: {
                        xAxes: [{
                            ticks: {
                                beginAtZero: true
                            }
                        }],

                        yAxes: [{
                            gridLines: {
                                display: false
                            }
                        }]
                    }
                }
            });
        }
    }

    if (typeof Chart !== 'undefined') {
        iniciarGraficas();
    } else {

        const script = document.createElement('script');

        script.src =
            'https://cdn.jsdelivr.net/npm/chart.js@2.9.4/dist/Chart.min.js';

        script.onload = iniciarGraficas;

        script.onerror = () => {
            console.warn('No fue posible cargar Chart.js');
        };

        document.head.appendChild(script);
    }

});
</script>

@endsection
