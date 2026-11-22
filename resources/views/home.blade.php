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

                        <button type="button"
                                id="btnGenerarPdfTablero"
                                class="btn btn-7h-pdf"
                                title="Descargar reporte PDF del tablero"
                                disabled>
                            <i class="fas fa-file-pdf mr-1"></i>
                            <span id="textoBtnPdf">Generar PDF</span>
                        </button>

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

    /* Botón para descargar las gráficas del tablero en PDF */
    .btn-7h-pdf {
        height: 48px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0 1.15rem;
        background: rgba(255, 255, 255, .15);
        color: #fff;
        border: 1px solid rgba(255, 255, 255, .4);
        border-radius: 10px;
        font-weight: 800;
        white-space: nowrap;
        transition: .18s ease;
    }

    .btn-7h-pdf:hover:not(:disabled) {
        background: rgba(255, 255, 255, .26);
        color: #fff;
        border-color: rgba(255, 255, 255, .75);
    }

    .btn-7h-pdf:disabled {
        opacity: .65;
        cursor: not-allowed;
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
        .hero-actions .btn-7h-pdf,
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
<!-- jsPDF: se intenta cargar desde dos proveedores. Si falla, se ofrece imprimir a PDF. -->
<script src="https://cdn.jsdelivr.net/npm/jspdf@2.5.2/dist/jspdf.umd.min.js"></script>
<script>
    // Segundo proveedor, por si el primero está bloqueado.
    if (!window.jspdf || !window.jspdf.jsPDF) {
        const respaldo = document.createElement('script');
        respaldo.src = 'https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.2/jspdf.umd.min.js';
        respaldo.async = true;
        document.head.appendChild(respaldo);
    }
</script>
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const botonPdf = document.getElementById('btnGenerarPdfTablero');
        const textoBotonPdf = document.getElementById('textoBtnPdf');
        const graficasTablero = {};
        let graficasListas = false;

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
                graficasTablero.ventas = new Chart(canvasVentasMes, {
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
                graficasTablero.vendidos = new Chart(canvasProductosVendidos, {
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
                graficasTablero.stock = new Chart(canvasStockBajo, {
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

            graficasListas = Boolean(
                graficasTablero.ventas &&
                graficasTablero.vendidos &&
                graficasTablero.stock
            );
            if (botonPdf) {
                botonPdf.disabled = !graficasListas;
            }
        }

        // ========================================
        // GENERAR PDF CON LAS TRES GRAFICAS
        // ========================================
        // ========================================
        // PLAN B SIN LIBRERÍAS: GUARDAR COMO PDF
        // ========================================
        // Usa el motor de impresión del navegador cuando jsPDF
        // esté bloqueado o no se pueda descargar. No necesita
        // crear rutas en Laravel ni instalar paquetes.
        function imprimirReportePdf() {
            const secciones = [
                {titulo: 'Ventas por mes - Año {{ $anioActual }}', id: 'graficaVentasMes'},
                {titulo: 'Productos más vendidos - Top 5', id: 'graficaProductosVendidos'},
                {titulo: 'Productos con stock bajo', id: 'graficaStockBajo'}
            ];
            const escapar = (valor) => String(valor).replace(/[&<>"']/g, (caracter) => ({
                '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;'
            }[caracter]));
            const dinero = (valor) => '$' + Number(valor || 0).toLocaleString(
                'es-MX', {minimumFractionDigits: 2, maximumFractionDigits: 2}
            );

            // La ventana se abre dentro del clic: evita el bloqueo
            // por ventanas emergentes que afecta a operaciones async.
            const ventana = window.open('', '_blank');
            if (!ventana) {
                alert('Permite las ventanas emergentes de esta página para generar el reporte.');
                return;
            }

            const resumen = [
                ['Ventas registradas', @json($totalVentas)],
                ['Importe vendido', dinero(@json($importeVentas))],
                ['Productos', @json($totalProductos)],
                ['Stock bajo', @json($totalStockBajo)]
            ];

            let paginas = '';
            secciones.forEach((seccion, indice) => {
                const original = document.getElementById(seccion.id);
                if (!original || !original.width || !original.height) {
                    throw new Error('No se encontró la gráfica ' + seccion.id);
                }

                const grafica = [graficasTablero.ventas, graficasTablero.vendidos, graficasTablero.stock][indice];
                if (grafica) {
                    grafica.stop();
                    grafica.update(0);
                }

                const copia = document.createElement('canvas');
                copia.width = original.width;
                copia.height = original.height;
                const ctx = copia.getContext('2d');
                ctx.fillStyle = '#ffffff';
                ctx.fillRect(0, 0, copia.width, copia.height);
                ctx.drawImage(original, 0, 0);
                const imagen = copia.toDataURL('image/png');

                let tarjetas = '';
                if (indice === 0) {
                    tarjetas = '<div class="indicadores">' + resumen.map(([nombre, valor]) =>
                        '<div class="indicador"><small>' + escapar(nombre) + '</small><strong>' + escapar(valor) + '</strong></div>'
                    ).join('') + '</div>';
                }

                paginas += '<section class="pagina">' +
                    '<header><div><strong>Carnicería 7 Hermanos</strong><small>Reporte de gráficas del tablero general</small></div>' +
                    '<span>' + escapar(new Date().toLocaleString('es-MX')) + '</span></header>' +
                    tarjetas +
                    '<h2>' + escapar(seccion.titulo) + '</h2>' +
                    '<div class="contenido-grafica"><img alt="' + escapar(seccion.titulo) + '" src="' + imagen + '"></div>' +
                    '<footer>Datos del tablero administrativo <span>Página ' + (indice + 1) + ' de ' + secciones.length + '</span></footer>' +
                    '</section>';
            });

            ventana.document.open();
            ventana.document.write(`<!DOCTYPE html><html lang="es"><head><meta charset="utf-8">
<title>Reporte - Carnicería 7 Hermanos</title><style>
@page { size: A4 landscape; margin: 0; }
* { box-sizing: border-box; }
html, body { margin: 0; padding: 0; background: #f5f0eb; font-family: Arial, sans-serif; color: #211815; }
.pagina { width: 297mm; height: 210mm; padding: 13mm 15mm; background: white; page-break-after: always; break-after: page; display: flex; flex-direction: column; overflow: hidden; }
.pagina:last-child { page-break-after: auto; break-after: auto; }
header { flex: 0 0 auto; display:flex; justify-content:space-between; align-items:center; background:#7a0b0b; color:white; padding: 9mm 10mm; margin: -13mm -15mm 7mm; }
header strong { display:block; font-size:17pt; } header small { display:block; font-size:9pt; margin-top:2mm; } header span {font-size:9pt; }
h2 { font-size:15pt; margin: 5mm 0; }
.indicadores { display:flex; gap:3mm; }
.indicador { flex:1; border-radius:3mm; background:#f8f1e8; padding:4mm; }
.indicador small { display:block; color:#6c625b; font-size:9pt; }
.indicador strong { display:block; font-size:15pt; padding-top:2mm; }
.contenido-grafica { flex: 1; min-height: 0; display:flex; justify-content:center; align-items:center; }
.contenido-grafica img { display:block; max-width:100%; max-height:100%; object-fit:contain; }
footer { flex: 0 0 auto; border-top:1px solid #ddd; margin-top:5mm; padding-top:3mm; font-size:8pt; color:#756e6b; display:flex; justify-content:space-between; }
@media screen { body { padding: 14px; } .pagina { margin:0 auto 18px; box-shadow:0 5px 20px #0002; } }
@media print { body { background:#fff; } }
</style></head><body>${paginas}<script>
window.addEventListener('load', function () { setTimeout(function () { window.print(); }, 350); });
<\/script></body></html>`);
            ventana.document.close();
        }

        function descargarReportePdf() {
            if (!graficasListas) {
                alert('Las gráficas todavía no están listas. Actualiza la página y vuelve a intentar.');
                return;
            }
            // La exportación sigue funcionando incluso sin conexión
            // a los servidores externos de jsPDF.
            if (!window.jspdf || !window.jspdf.jsPDF) {
                try {
                    imprimirReportePdf();
                } catch (error) {
                    console.error('No se pudo preparar la impresión del tablero:', error);
                    alert('No se pudo preparar el reporte. Revisa la consola del navegador (F12).');
                }
                return;
            }

            if (botonPdf) botonPdf.disabled = true;
            if (textoBotonPdf) textoBotonPdf.textContent = 'Generando...';

            try {
                const { jsPDF } = window.jspdf;
                const pdf = new jsPDF({
                    orientation: 'landscape',
                    unit: 'mm',
                    format: 'a4',
                    compress: true
                });

                const anchoPagina = pdf.internal.pageSize.getWidth();
                const altoPagina = pdf.internal.pageSize.getHeight();
                const margen = 14;
                const fecha = new Date();
                const fechaTexto = fecha.toLocaleString('es-MX');
                const formatoImporte = (valor) => '$' + Number(valor || 0).toLocaleString(
                    'es-MX', { minimumFractionDigits: 2, maximumFractionDigits: 2 }
                );

                const resumen = [
                    ['Ventas registradas', @json($totalVentas)],
                    ['Importe vendido', formatoImporte(@json($importeVentas))],
                    ['Productos', @json($totalProductos)],
                    ['Stock bajo', @json($totalStockBajo)]
                ];

                const secciones = [
                    { titulo: 'Ventas por mes - Año {{ $anioActual }}', id: 'graficaVentasMes', grafica: graficasTablero.ventas },
                    { titulo: 'Productos más vendidos - Top 5', id: 'graficaProductosVendidos', grafica: graficasTablero.vendidos },
                    { titulo: 'Productos con stock bajo', id: 'graficaStockBajo', grafica: graficasTablero.stock }
                ];

                function ponerCabecera(numeroPagina) {
                    pdf.setFillColor(122, 11, 11);
                    pdf.rect(0, 0, anchoPagina, 29, 'F');
                    pdf.setFont('helvetica', 'bold');
                    pdf.setFontSize(17);
                    pdf.setTextColor(255, 255, 255);
                    pdf.text('Carnicería 7 Hermanos', margen, 13);
                    pdf.setFont('helvetica', 'normal');
                    pdf.setFontSize(9);
                    pdf.text('Tablero general - Reporte de gráficas', margen, 21);
                    pdf.text(fechaTexto, anchoPagina - margen, 13, { align: 'right' });

                    pdf.setDrawColor(218, 218, 218);
                    pdf.line(margen, altoPagina - 14, anchoPagina - margen, altoPagina - 14);
                    pdf.setTextColor(115, 110, 107);
                    pdf.setFontSize(9);
                    pdf.text('Datos del tablero administrativo', margen, altoPagina - 8);
                    pdf.text(
                        'Página ' + numeroPagina + ' de ' + secciones.length,
                        anchoPagina - margen,
                        altoPagina - 8,
                        { align: 'right' }
                    );
                }

                function agregarImagenDeGrafica(canvasId, grafica, inicioY, espacioAlto) {
                    const canvasOriginal = document.getElementById(canvasId);
                    if (!canvasOriginal || !canvasOriginal.width || !canvasOriginal.height) {
                        throw new Error('No se encontró el contenido de ' + canvasId);
                    }

                    // Detener animaciones antes de capturar los datos renderizados.
                    if (grafica) {
                        grafica.stop();
                        grafica.update(0); // Compatible con Chart.js 2.9.4 del tablero.
                    }

                    // Poner un fondo blanco sin modificar el canvas visible.
                    const copia = document.createElement('canvas');
                    copia.width = canvasOriginal.width;
                    copia.height = canvasOriginal.height;
                    const contexto = copia.getContext('2d');
                    contexto.fillStyle = '#ffffff';
                    contexto.fillRect(0, 0, copia.width, copia.height);
                    contexto.drawImage(canvasOriginal, 0, 0);

                    const anchoDisponible = anchoPagina - margen * 2 - 8;
                    const proporcion = Math.min(
                        anchoDisponible / copia.width,
                        espacioAlto / copia.height
                    );
                    const anchoGrafica = copia.width * proporcion;
                    const altoGrafica = copia.height * proporcion;
                    const x = (anchoPagina - anchoGrafica) / 2;

                    pdf.addImage(
                        copia.toDataURL('image/png'),
                        'PNG', x, inicioY, anchoGrafica, altoGrafica
                    );
                }

                secciones.forEach((seccion, indice) => {
                    if (indice > 0) pdf.addPage();
                    ponerCabecera(indice + 1);

                    let inicioGrafica = 55;
                    let altoGrafica = 125;

                    if (indice === 0) {
                        // Los indicadores del tablero aparecen en la primera página.
                        const separacion = 3;
                        const anchoTarjeta = (
                            anchoPagina - margen * 2 - separacion * 3
                        ) / 4;

                        resumen.forEach((item, numero) => {
                            const x = margen + numero * (anchoTarjeta + separacion);
                            pdf.setFillColor(248, 241, 232);
                            pdf.roundedRect(x, 36, anchoTarjeta, 22, 2, 2, 'F');
                            pdf.setTextColor(105, 95, 88);
                            pdf.setFont('helvetica', 'normal');
                            pdf.setFontSize(9);
                            pdf.text(String(item[0]), x + 4, 43);
                            pdf.setFont('helvetica', 'bold');
                            pdf.setFontSize(14);
                            pdf.setTextColor(33, 24, 21);
                            pdf.text(String(item[1]), x + 4, 53);
                        });
                        inicioGrafica = 79;
                        altoGrafica = 101;
                    }

                    pdf.setTextColor(33, 24, 21);
                    pdf.setFont('helvetica', 'bold');
                    pdf.setFontSize(14);
                    pdf.text(seccion.titulo, margen, indice === 0 ? 70 : 45);

                    agregarImagenDeGrafica(
                        seccion.id,
                        seccion.grafica,
                        inicioGrafica,
                        altoGrafica
                    );
                });

                const nombreFecha = [
                    fecha.getFullYear(),
                    String(fecha.getMonth() + 1).padStart(2, '0'),
                    String(fecha.getDate()).padStart(2, '0')
                ].join('-');

                pdf.save('Reporte_Tablero_7H_' + nombreFecha + '.pdf');
            } catch (error) {
                console.error('No se pudo generar el PDF del tablero:', error);
                alert('No se pudo generar el PDF. Revisa la consola del navegador (F12).');
            } finally {
                if (botonPdf) botonPdf.disabled = !graficasListas;
                if (textoBotonPdf) textoBotonPdf.textContent = 'Generar PDF';
            }
        }

        if (botonPdf) {
            botonPdf.addEventListener('click', descargarReportePdf);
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