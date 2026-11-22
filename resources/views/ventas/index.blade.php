
@extends('adminlte::page')

@section('title', 'Historial de ventas | MeatPoint')

@section('content')

<div class="container-fluid ventas-7h py-3">

    {{-- =========================================
         ENCABEZADO PRINCIPAL
    ========================================= --}}

    <section class="ventas-hero">

        <div class="ventas-hero-content">

            <div class="ventas-hero-info">

                <div class="ventas-logo">
                    <img
                        src="{{ asset('img/logo-7h-bull.png') }}"
                        alt="Carnicería 7 Hermanos"
                    >
                </div>

                <div class="ventas-hero-texto">

                    <span class="ventas-label">
                        <i class="fas fa-chart-line"></i>
                        MEATPOINT · OPERACIÓN DIARIA
                    </span>

                    <h1 class="ventas-title">
                        Historial de ventas
                    </h1>

                    <p class="ventas-text">
                        Consulta los movimientos, importes,
                        clientes y métodos de pago registrados.
                    </p>

                </div>
            </div>

            <div class="ventas-actions">

                <a
                    href="{{ route('pdf.ventas') }}"
                    target="iframeDescargaPDF"
                    class="btn btn-pdf"
                >
                    <i class="fas fa-file-pdf"></i>
                    Generar PDF
                </a>

                <a
                    href="{{ route('ventas.create') }}"
                    class="btn btn-nueva-venta"
                >
                    <i class="fas fa-plus"></i>
                    Nueva venta
                </a>

            </div>
        </div>

        <iframe
            name="iframeDescargaPDF"
            title="Descarga de reporte PDF"
            style="display:none;"
        ></iframe>

    </section>

    {{-- =========================================
         MENSAJES
    ========================================= --}}

    @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show">

            <i class="fas fa-check-circle mr-2"></i>

            {{ session('success') }}

            <button
                type="button"
                class="close"
                data-dismiss="alert"
                aria-label="Cerrar mensaje"
            >
                <span aria-hidden="true">&times;</span>
            </button>

        </div>

    @endif

    {{-- =========================================
         INDICADORES GENERALES
    ========================================= --}}

    <div class="ventas-indicadores">

        {{-- TOTAL DE VENTAS --}}

        <div class="metric-card metric-red">

            <div class="metric-info">

                <span class="metric-label">
                    TOTAL DE VENTAS
                </span>

                <strong class="metric-number">
                    {{ number_format($ventas->count()) }}
                </strong>

                <small>
                    Registros encontrados
                </small>

            </div>

            <div class="metric-icon">
                <i class="fas fa-receipt"></i>
            </div>

        </div>

        {{-- IMPORTE VENDIDO --}}

        <div class="metric-card metric-gold">

            <div class="metric-info">

                <span class="metric-label">
                    IMPORTE VENDIDO
                </span>

                <strong class="metric-number">
                    ${{ number_format($ventas->sum('total'), 2) }}
                </strong>

                <small>
                    Total acumulado
                </small>

            </div>

            <div class="metric-icon">
                <i class="fas fa-dollar-sign"></i>
            </div>

        </div>

        {{-- VENTAS COMPLETADAS --}}

        <div class="metric-card metric-dark">

            <div class="metric-info">

                <span class="metric-label">
                    VENTAS COMPLETADAS
                </span>

                <strong class="metric-number">
                    {{
                        number_format(
                            $ventas->where(
                                'estado',
                                'Completada'
                            )->count()
                        )
                    }}
                </strong>

                <small>
                    Operaciones finalizadas
                </small>

            </div>

            <div class="metric-icon">
                <i class="fas fa-check-circle"></i>
            </div>

        </div>

    </div>

    {{-- =========================================
         TABLA DE VENTAS
    ========================================= --}}

    <section class="card card-ventas">

        {{-- ENCABEZADO DE TABLA --}}

        <div class="card-header ventas-table-header">

            <div class="ventas-table-heading">

                <div class="ventas-table-icon">
                    <i class="fas fa-list-ul"></i>
                </div>

                <div class="ventas-table-titles">

                    <h2 class="ventas-table-title">
                        Lista de ventas registradas
                    </h2>

                    <p class="ventas-table-description">
                        Últimas ventas ordenadas de la más
                        reciente a la más antigua.
                    </p>

                </div>

            </div>

            <span class="ventas-count">
                <i class="fas fa-database"></i>

                {{ $ventas->count() }}

                {{ $ventas->count() == 1 ? 'registro' : 'registros' }}
            </span>

        </div>

        {{-- TABLA --}}

        <div class="card-body p-0">

            <div class="tabla-ventas-contenedor">

                <table class="table tabla-ventas mb-0">

                    {{-- ANCHOS DE COLUMNAS --}}

                    <colgroup>
                        <col class="col-folio">
                        <col class="col-fecha">
                        <col class="col-empleado">
                        <col class="col-cliente">
                        <col class="col-metodo">
                        <col class="col-subtotal">
                        <col class="col-descuento">
                        <col class="col-total">
                        <col class="col-estado">
                        <col class="col-acciones">
                    </colgroup>

                    <thead>

                        <tr>

                            <th scope="col">
                                Folio
                            </th>

                            <th scope="col">
                                Fecha
                            </th>

                            <th scope="col">
                                Empleado
                            </th>

                            <th scope="col">
                                Cliente
                            </th>

                            <th scope="col">
                                Método
                            </th>

                            <th scope="col" class="text-right">
                                Subtotal
                            </th>

                            <th scope="col" class="text-right">
                                Descuento
                            </th>

                            <th scope="col" class="text-right">
                                Total
                            </th>

                            <th scope="col" class="text-center">
                                Estado
                            </th>

                            <th scope="col" class="text-center">
                                Acciones
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($ventas as $venta)

                            <tr class="venta-fila">

                                {{-- FOLIO --}}

                                <td data-label="Folio">

                                    <span class="folio-badge">
                                        #{{
                                            str_pad(
                                                $venta->id_venta,
                                                4,
                                                '0',
                                                STR_PAD_LEFT
                                            )
                                        }}
                                    </span>

                                </td>

                                {{-- FECHA --}}

                                <td data-label="Fecha">

                                    <div class="venta-fecha">

                                        <strong>
                                            {{
                                                \Carbon\Carbon::parse(
                                                    $venta->fecha_venta
                                                )->format('d/m/Y')
                                            }}
                                        </strong>

                                        <small>
                                            <i class="far fa-clock"></i>

                                            {{
                                                \Carbon\Carbon::parse(
                                                    $venta->fecha_venta
                                                )->format('h:i A')
                                            }}
                                        </small>

                                    </div>

                                </td>

                                {{-- EMPLEADO --}}

                                <td data-label="Empleado">

                                    <div class="persona-cell">

                                        <span class="persona-icon empleado-icon">
                                            <i class="fas fa-user-tie"></i>
                                        </span>

                                        <span class="persona-nombre">

                                            {{
                                                $venta->empleado->nombre
                                                ?? 'Sin empleado'
                                            }}

                                            {{
                                                $venta->empleado->apellido
                                                ?? ''
                                            }}

                                        </span>

                                    </div>

                                </td>

                                {{-- CLIENTE --}}

                                <td data-label="Cliente">

                                    <div class="persona-cell">

                                        <span class="persona-icon cliente-icon">
                                            <i class="fas fa-user"></i>
                                        </span>

                                        <span class="persona-nombre">

                                            @if($venta->cliente)

                                                {{
                                                    $venta->cliente->nombre
                                                }}

                                                {{
                                                    $venta->cliente->apellido
                                                }}

                                            @else

                                                Público general

                                            @endif

                                        </span>

                                    </div>

                                </td>

                                {{-- MÉTODO DE PAGO --}}

                                <td data-label="Método">

                                    @if($venta->metodo_pago == 'Efectivo')

                                        <span class="payment-badge payment-cash">

                                            <i class="fas fa-money-bill-wave"></i>

                                            Efectivo

                                        </span>

                                    @elseif($venta->metodo_pago == 'Tarjeta')

                                        <span class="payment-badge payment-card">

                                            <i class="fas fa-credit-card"></i>

                                            Tarjeta

                                        </span>

                                    @else

                                        <span class="payment-badge payment-transfer">

                                            <i class="fas fa-university"></i>

                                            {{ $venta->metodo_pago }}

                                        </span>

                                    @endif

                                </td>

                                {{-- SUBTOTAL --}}

                                <td data-label="Subtotal" class="monto-cell">

                                    <span class="monto-texto">

                                        ${{
                                            number_format(
                                                $venta->subtotal,
                                                2
                                            )
                                        }}

                                    </span>

                                </td>

                                {{-- DESCUENTO --}}

                                <td data-label="Descuento" class="monto-cell">

                                    <span class="monto-texto">

                                        ${{
                                            number_format(
                                                $venta->descuento ?? 0,
                                                2
                                            )
                                        }}

                                    </span>

                                </td>

                                {{-- TOTAL --}}

                                <td data-label="Total" class="monto-cell total-cell">

                                    <strong>

                                        ${{
                                            number_format(
                                                $venta->total,
                                                2
                                            )
                                        }}

                                    </strong>

                                </td>

                                {{-- ESTADO --}}

                                <td data-label="Estado" class="estado-cell">

                                    @if($venta->estado == 'Completada')

                                        <span class="estado-badge estado-completada">

                                            <i class="fas fa-check-circle"></i>

                                            Completada

                                        </span>

                                    @else

                                        <span class="estado-badge estado-otro">

                                            <i class="far fa-clock"></i>

                                            {{ $venta->estado }}

                                        </span>

                                    @endif

                                </td>

                                {{-- ACCIONES --}}

                                <td data-label="Acciones" class="acciones-cell">

                                    <a
                                        href="{{
                                            route(
                                                'ventas.show',
                                                $venta->id_venta
                                            )
                                        }}"
                                        class="btn btn-ver"
                                    >

                                        <i class="fas fa-eye"></i>

                                        Ver

                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr class="empty-row">

                                <td colspan="10">

                                    <div class="empty-state">

                                        <div class="empty-icon">
                                            <i class="fas fa-receipt"></i>
                                        </div>

                                        <h3>
                                            No hay ventas registradas
                                        </h3>

                                        <p>
                                            Cuando registres una venta,
                                            aparecerá en esta lista.
                                        </p>

                                        <a
                                            href="{{ route('ventas.create') }}"
                                            class="btn btn-nueva-venta"
                                        >

                                            <i class="fas fa-plus"></i>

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

    </section>

</div>

@endsection


{{-- =========================================
     ESTILOS COMPLETOS
========================================= --}}

@section('css')

<style>

    /* =========================================
       COLORES
    ========================================= */

    .ventas-7h {

        --vino: #641126;
        --vino-oscuro: #390b1b;
        --vino-claro: #981b37;

        --rojo: #b82643;

        --dorado: #deb477;

        --crema: #fff9f2;
        --blanco: #ffffff;

        --texto: #302029;
        --gris: #897980;

        --borde: #eee2dd;

        --sombra:
            0 12px 35px rgba(73, 24, 37, .07);

        --sombra-hover:
            0 20px 45px rgba(73, 24, 37, .13);

        color: var(--texto);

        max-width: 1800px;

        margin: 0 auto;

        padding-left: 16px !important;
        padding-right: 16px !important;

    }

    .ventas-7h *,
    .ventas-7h *::before,
    .ventas-7h *::after {
        box-sizing: border-box;
    }

    /* =========================================
       ENCABEZADO
    ========================================= */

    .ventas-7h .ventas-hero {

        position: relative;

        overflow: hidden;

        border-radius: 24px;

        margin-bottom: 26px;

        background: linear-gradient(
            115deg,
            #380b19,
            #74142b 65%,
            #a72340
        );

        color: white;

        box-shadow:
            0 16px 38px rgba(74, 16, 33, .18);

        animation: ventaAparecer .65s ease both;

    }

    .ventas-hero::before {

        content: '';

        position: absolute;

        width: 420px;
        height: 420px;

        right: -180px;
        top: -240px;

        border: 1px solid rgba(255,255,255,.18);
        border-radius: 50%;

        box-shadow:
            0 0 0 65px rgba(255,255,255,.035),
            0 0 0 135px rgba(255,255,255,.02);

        pointer-events: none;

    }

    .ventas-hero-content {

        position: relative;

        z-index: 1;

        display: flex;

        align-items: center;

        justify-content: space-between;

        flex-wrap: wrap;

        gap: 24px;

        padding: 29px 32px;

    }

    .ventas-hero-info {

        display: flex;

        align-items: center;

        gap: 20px;

        min-width: 0;

    }

    .ventas-logo {

        width: 74px;
        height: 74px;

        flex: 0 0 74px;

        padding: 9px;

        border-radius: 20px;

        background: #fffaf2;

        display: flex;

        align-items: center;

        justify-content: center;

        box-shadow:
            0 10px 28px rgba(0,0,0,.2);

    }

    .ventas-logo img {

        width: 100%;
        height: 100%;

        object-fit: contain;

    }

    .ventas-label {

        display: block;

        color: #eac18e;

        font-size: .72rem;

        font-weight: 800;

        letter-spacing: .12em;

        margin-bottom: 8px;

    }

    .ventas-label i {
        margin-right: 6px;
    }

    .ventas-title {

        color: white !important;

        font-size: clamp(1.65rem, 2.5vw, 2.25rem);

        font-weight: 900;

        letter-spacing: -.035em;

        line-height: 1.2;

        margin: 0 0 9px;

    }

    .ventas-text {

        color: #edd9dc;

        font-size: .9rem;

        line-height: 1.55;

        margin: 0;

    }

    .ventas-actions {

        display: flex;

        flex-wrap: wrap;

        gap: 11px;

    }

    .ventas-actions .btn {

        display: inline-flex;

        align-items: center;

        justify-content: center;

        gap: 9px;

        min-height: 46px;

        padding: 11px 17px;

        border-radius: 11px;

        font-size: .84rem;

        font-weight: 800;

        white-space: nowrap;

        transition:
            transform .2s,
            box-shadow .2s,
            background .2s;

    }

    .ventas-actions .btn:hover {

        transform: translateY(-3px);

    }

    .ventas-7h .btn-pdf {

        background: rgba(255,255,255,.11);

        border: 1px solid rgba(255,255,255,.28);

        color: white;

    }

    .ventas-7h .btn-pdf:hover {

        background: white;

        border-color: white;

        color: var(--vino);

    }

    .ventas-7h .btn-nueva-venta {

        background: #fff3e0;

        border: 1px solid #fff3e0;

        color: var(--vino);

        font-weight: 800;

    }

    .ventas-7h .btn-nueva-venta:hover {

        background: white;

        color: var(--vino-oscuro);

        box-shadow:
            0 10px 23px rgba(0,0,0,.13);

    }

    /* =========================================
       INDICADORES
    ========================================= */

    .ventas-indicadores {

        display: grid;

        grid-template-columns:
            repeat(3, minmax(0, 1fr));

        gap: 16px;

        margin-bottom: 26px;

    }

    .ventas-7h .metric-card {

        display: flex;

        align-items: center;

        justify-content: space-between;

        gap: 18px;

        min-width: 0;

        min-height: 144px;

        padding: 23px;

        border-radius: 18px;

        color: white;

        overflow: hidden;

        box-shadow: var(--sombra);

        transition:
            transform .3s,
            box-shadow .3s;

        animation: ventaAparecer .6s ease both;

    }

    .ventas-7h .metric-card:hover {

        transform: translateY(-5px);

        box-shadow: var(--sombra-hover);

    }

    .ventas-7h .metric-red {

        background: linear-gradient(
            120deg,
            #621229,
            #aa2544
        );

    }

    .ventas-7h .metric-gold {

        background: linear-gradient(
            120deg,
            #976130,
            #c69b5c
        );

    }

    .ventas-7h .metric-dark {

        background: linear-gradient(
            120deg,
            #2e1d24,
            #65424b
        );

    }

    .metric-info {

        position: relative;

        z-index: 1;

        min-width: 0;

    }

    .ventas-7h .metric-label {

        display: block;

        font-size: .7rem;

        letter-spacing: .09em;

        font-weight: 800;

        color: rgba(255,255,255,.84);

    }

    .ventas-7h .metric-number {

        display: block;

        font-size: clamp(1.6rem, 2.6vw, 2.45rem);

        line-height: 1.2;

        font-weight: 900;

        margin: 9px 0 5px;

        overflow-wrap: anywhere;

        color: white;

    }

    .metric-info small {

        display: block;

        color: rgba(255,255,255,.8);

        font-size: .76rem;

    }

    .ventas-7h .metric-icon {

        width: 54px;
        height: 54px;

        flex: 0 0 54px;

        display: flex;

        align-items: center;

        justify-content: center;

        background: rgba(255,255,255,.12);

        border: 1px solid rgba(255,255,255,.15);

        border-radius: 16px;

        font-size: 1.25rem;

        color: white;

        transition: transform .3s;

    }

    .metric-card:hover .metric-icon {

        transform: rotate(-7deg) scale(1.1);

    }

    /* =========================================
       TARJETA PRINCIPAL DE TABLA
    ========================================= */

    .ventas-7h .card-ventas {

        border: 1px solid var(--borde) !important;

        border-radius: 22px !important;

        background: white !important;

        box-shadow: var(--sombra) !important;

        overflow: hidden;

        margin-bottom: 25px;

        animation: ventaAparecer .7s ease both;

    }

    .ventas-7h .ventas-table-header {

        display: flex !important;

        align-items: center;

        justify-content: space-between;

        flex-wrap: wrap;

        gap: 15px;

        padding: 22px 25px !important;

        background: #fffaf7 !important;

        border-bottom:
            1px solid var(--borde) !important;

    }

    .ventas-table-heading {

        display: flex;

        align-items: center;

        gap: 14px;

        min-width: 0;

    }

    .ventas-table-icon {

        display: flex;

        align-items: center;

        justify-content: center;

        flex: 0 0 43px;

        width: 43px;
        height: 43px;

        border-radius: 12px;

        background: #f8e7ea;

        color: var(--rojo);

        font-size: 1.1rem;

    }

    .ventas-table-titles {

        display: flex;

        flex-direction: column;

        align-items: flex-start;

        min-width: 0;

    }

    .ventas-7h .ventas-table-title {

        display: block !important;

        float: none !important;

        width: auto !important;

        margin: 0 0 5px !important;

        font-size: 1.13rem;

        line-height: 1.4;

        font-weight: 900;

        color: var(--texto);

    }

    .ventas-7h .ventas-table-description {

        display: block !important;

        clear: both !important;

        float: none !important;

        margin: 0 !important;

        color: var(--gris);

        font-size: .81rem;

        line-height: 1.5;

    }

    .ventas-count {

        display: inline-flex;

        align-items: center;

        gap: 8px;

        padding: 9px 13px;

        background: #f8eeeb;

        border: 1px solid #eedfd8;

        border-radius: 999px;

        color: var(--vino);

        font-size: .73rem;

        font-weight: 800;

        white-space: nowrap;

    }

    /* =========================================
       TABLA AJUSTADA
    ========================================= */

    .ventas-7h .tabla-ventas-contenedor {

        width: 100%;

        overflow-x: auto;

        overflow-y: hidden;

    }

    .ventas-7h .tabla-ventas {

        width: 100% !important;

        table-layout: fixed;

        border-collapse: collapse;

        margin: 0 !important;

    }

    /* DISTRIBUCIÓN DE LAS 10 COLUMNAS */

    .col-folio {
        width: 7%;
    }

    .col-fecha {
        width: 10%;
    }

    .col-empleado {
        width: 14%;
    }

    .col-cliente {
        width: 13%;
    }

    .col-metodo {
        width: 11%;
    }

    .col-subtotal {
        width: 9%;
    }

    .col-descuento {
        width: 9%;
    }

    .col-total {
        width: 10%;
    }

    .col-estado {
        width: 10%;
    }

    .col-acciones {
        width: 7%;
    }

    /* CABECERA */

    .ventas-7h .tabla-ventas thead th {

        background: #421222 !important;

        color: white !important;

        border: 0 !important;

        padding: 15px 9px !important;

        font-size: .67rem !important;

        font-weight: 800;

        letter-spacing: .035em;

        text-transform: uppercase;

        line-height: 1.35;

        white-space: normal !important;

        overflow-wrap: anywhere;

        vertical-align: middle;

    }

    .ventas-7h .tabla-ventas thead th:first-child {
        padding-left: 15px !important;
    }

    .ventas-7h .tabla-ventas thead th:last-child {
        padding-right: 15px !important;
    }

    /* CELDAS */

    .ventas-7h .tabla-ventas tbody td {

        padding: 17px 9px !important;

        border-top:
            1px solid #f1e6e1 !important;

        vertical-align: middle !important;

        font-size: .8rem;

        color: #53424a;

        min-width: 0;

        white-space: normal !important;

        overflow-wrap: anywhere;

    }

    .ventas-7h .tabla-ventas tbody td:first-child {
        padding-left: 15px !important;
    }

    .ventas-7h .tabla-ventas tbody td:last-child {
        padding-right: 15px !important;
    }

    .ventas-7h .tabla-ventas tbody tr:nth-child(even) {

        background: #fffaf5;

    }

    .ventas-7h .tabla-ventas tbody tr:nth-child(odd) {

        background: #ffffff;

    }

    .ventas-7h .tabla-ventas tbody tr:hover {

        background: #fff1e9 !important;

    }

    /* =========================================
       FOLIO
    ========================================= */

    .ventas-7h .folio-badge {

        display: inline-flex;

        align-items: center;

        justify-content: center;

        padding: 7px 10px;

        border-radius: 99px;

        border: 1px solid #efd1ca;

        background: #fff0e9;

        color: #8c1b38;

        font-size: .77rem;

        font-weight: 900;

        white-space: nowrap;

    }

    /* =========================================
       FECHA
    ========================================= */

    .venta-fecha {

        display: flex;

        flex-direction: column;

        gap: 5px;

    }

    .venta-fecha strong {

        color: #49333d;

        font-size: .85rem;

        font-weight: 800;

        white-space: nowrap;

    }

    .venta-fecha small {

        color: #8d8484 !important;

        font-size: .71rem;

        white-space: nowrap;

    }

    .venta-fecha small i {

        margin-right: 3px;

    }

    /* =========================================
       PERSONAS
    ========================================= */

    .ventas-7h .persona-cell {

        display: flex;

        align-items: center;

        gap: 7px;

        min-width: 0;

    }

    .persona-icon {

        display: flex;

        align-items: center;

        justify-content: center;

        flex: 0 0 27px;

        width: 27px;
        height: 27px;

        background: #fbece7;

        border-radius: 9px;

        color: #a62442;

        font-size: .78rem;

    }

    .persona-nombre {

        display: block;

        min-width: 0;

        font-size: .78rem;

        line-height: 1.4;

        font-weight: 750;

        overflow-wrap: anywhere;

    }

    /* =========================================
       MÉTODOS DE PAGO
    ========================================= */

    .ventas-7h .payment-badge {

        display: inline-flex;

        align-items: center;

        justify-content: center;

        gap: 5px;

        padding: 7px 9px;

        border-radius: 9px;

        font-size: .69rem;

        font-weight: 800;

        line-height: 1.3;

        max-width: 100%;

        white-space: normal;

    }

    .payment-cash {

        background: #e8f6ec;

        color: #16803a;

    }

    .payment-card {

        background: #eaf1fe;

        color: #245bb8;

    }

    .payment-transfer {

        background: #fff1dc;

        color: #a45b00;

    }

    /* =========================================
       IMPORTES
    ========================================= */

    .ventas-7h .monto-cell {

        text-align: right !important;

        font-variant-numeric: tabular-nums;

    }

    .ventas-7h .monto-texto {

        display: inline-block;

        font-size: .78rem;

        white-space: nowrap !important;

        color: #574750;

    }

    .ventas-7h .total-cell strong {

        display: inline-block;

        color: #9d1d3b !important;

        font-size: .84rem;

        font-weight: 900;

        white-space: nowrap !important;

    }

    /* =========================================
       ESTADOS
    ========================================= */

    .ventas-7h .estado-cell {

        text-align: center;

    }

    .ventas-7h .estado-badge {

        display: inline-flex;

        justify-content: center;

        align-items: center;

        gap: 5px;

        padding: 7px 9px;

        max-width: 100%;

        border-radius: 9px;

        font-size: .69rem;

        line-height: 1.3;

        font-weight: 800;

        white-space: normal;

    }

    .estado-completada {

        background: #e6f5ea;

        color: #18773c;

    }

    .estado-otro {

        background: #f0eeeb;

        color: #6d6262;

    }

    /* =========================================
       BOTÓN VER
    ========================================= */

    .ventas-7h .acciones-cell {

        text-align: center;

    }

    .ventas-7h .btn-ver {

        display: inline-flex;

        align-items: center;

        justify-content: center;

        gap: 5px;

        padding: 8px 10px;

        border: 0;

        border-radius: 9px;

        background: #491426 !important;

        color: white !important;

        font-size: .73rem;

        font-weight: 800;

        white-space: nowrap;

        transition:
            transform .2s,
            background .2s;

    }

    .ventas-7h .btn-ver:hover {

        background: #a31e3e !important;

        color: white !important;

        transform: translateY(-2px);

    }

    /* =========================================
       ESTADO SIN REGISTROS
    ========================================= */

    .empty-state {

        display: flex;

        flex-direction: column;

        align-items: center;

        justify-content: center;

        padding: 40px 20px;

        text-align: center;

    }

    .empty-icon {

        display: flex;

        align-items: center;

        justify-content: center;

        width: 76px;
        height: 76px;

        background: #fbe9e8;

        border-radius: 20px;

        color: var(--rojo);

        font-size: 1.9rem;

        margin-bottom: 18px;

    }

    .empty-state h3 {

        font-size: 1.15rem;

        font-weight: 900;

        margin-bottom: 7px;

    }

    .empty-state p {

        color: var(--gris);

        font-size: .86rem;

        margin-bottom: 18px;

    }

    /* =========================================
       ADAPTACIÓN EN TABLETS Y CELULARES
    ========================================= */

    @media (max-width: 1450px) {

        .ventas-7h .tabla-ventas {

            display: block;

            table-layout: auto;

        }

        .ventas-7h .tabla-ventas colgroup,
        .ventas-7h .tabla-ventas thead {

            display: none !important;

        }

        .ventas-7h .tabla-ventas tbody {

            display: grid;

            grid-template-columns:
                repeat(2, minmax(0, 1fr));

            gap: 16px;

            padding: 17px;

        }

        .ventas-7h .tabla-ventas tbody tr.venta-fila {

            display: grid;

            grid-template-columns:
                repeat(2, minmax(0, 1fr));

            align-content: start;

            padding: 16px;

            border: 1px solid var(--borde);

            border-radius: 16px;

            background: white !important;

            box-shadow:
                0 6px 20px rgba(60,20,30,.05);

        }

        .ventas-7h .tabla-ventas tbody td {

            display: flex;

            flex-direction: column;

            align-items: flex-start;

            justify-content: center;

            gap: 8px;

            padding: 12px !important;

            min-width: 0;

            border: 0 !important;

            text-align: left !important;

            border-bottom:
                1px solid #f3eae6 !important;

        }

        .ventas-7h .tabla-ventas tbody td::before {

            content: attr(data-label);

            display: block;

            color: #a18e90;

            font-size: .64rem;

            font-weight: 800;

            letter-spacing: .08em;

            text-transform: uppercase;

        }

        .ventas-7h .tabla-ventas .monto-cell,
        .ventas-7h .tabla-ventas .estado-cell,
        .ventas-7h .tabla-ventas .acciones-cell {

            align-items: flex-start;

            text-align: left !important;

        }

        .ventas-7h .tabla-ventas tbody td:last-child {

            border-bottom: 0 !important;

        }

        .ventas-7h .tabla-ventas .empty-row {

            display: block;

            grid-column: 1 / -1;

        }

        .ventas-7h .tabla-ventas .empty-row td {

            display: block;

            width: 100%;

        }

        .ventas-7h .tabla-ventas .empty-row td::before {

            display: none;

        }

    }

    @media (max-width: 900px) {

        .ventas-indicadores {

            grid-template-columns: 1fr;

        }

        .ventas-hero-content {

            padding: 23px;

        }

        .ventas-actions {

            width: 100%;

        }

        .ventas-7h .tabla-ventas tbody {

            grid-template-columns: 1fr;

        }

    }

    @media (max-width: 550px) {

        .ventas-hero-info {

            flex-direction: column;

            align-items: flex-start;

        }

        .ventas-logo {

            width: 60px;
            height: 60px;

            flex-basis: 60px;

        }

        .ventas-actions .btn {

            flex: 1;

        }

        .ventas-table-header {

            align-items: flex-start !important;

        }

        .ventas-count {

            margin-left: 57px;

        }

        .ventas-7h .tabla-ventas tbody tr.venta-fila {

            grid-template-columns: 1fr;

        }

        .ventas-7h .tabla-ventas tbody td {

            padding: 11px 8px !important;

        }

    }

    /* =========================================
       ANIMACIONES
    ========================================= */

    @keyframes ventaAparecer {

        from {
            opacity: 0;
            transform: translateY(16px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }

    }

    @media (prefers-reduced-motion: reduce) {

        .ventas-7h *,
        .ventas-7h *::before,
        .ventas-7h *::after {

            animation: none !important;
            transition: none !important;

        }

    }

</style>

@endsection
