
@extends('adminlte::page')

@section('title', 'Detalle del pedido | MeatPoint')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | ESTADOS DEL PEDIDO
    |--------------------------------------------------------------------------
    | Se conserva la adaptación de estados antiguos.
    */

    $estadoActual = (string) $pedido->estado_pedido;

    $esDomicilio = $pedido->esDomicilio();
    $esTienda = $pedido->esRecogerEnTienda();

    if ($estadoActual === 'Confirmado') {
        $estadoActual = 'Recibido';
    } elseif ($estadoActual === 'En preparacion') {
        $estadoActual = 'En preparación';
    } elseif ($estadoActual === 'Listo para entregar') {
        $estadoActual = $esDomicilio
            ? 'Pedido enviado'
            : 'Listo para recoger';
    }

    $flujo = $esDomicilio
        ? [
            'Recibido',
            'En preparación',
            'Pedido enviado',
            'Entregado'
        ]
        : (
            $esTienda
            ? [
                'Recibido',
                'En preparación',
                'Listo para recoger',
                'Entregado'
            ]
            : []
        );

    $opciones = [$estadoActual];

    $siguiente = null;

    $esFinal = in_array(
        $estadoActual,
        ['Entregado', 'Cancelado'],
        true
    );

    if (!$esFinal && !empty($flujo)) {

        if ($estadoActual === 'Pendiente de pago') {

            $opciones[] = 'Cancelado';

        } else {

            $indice = array_search(
                $estadoActual,
                $flujo,
                true
            );

            if ($indice !== false) {

                $siguiente = $flujo[$indice + 1] ?? null;

                if ($siguiente !== null) {
                    $opciones[] = $siguiente;
                }

                $opciones[] = 'Cancelado';
            }
        }
    }

    $puedeCambiar = count($opciones) > 1;

    $anticipoPagado = (float) $pedido->anticipo_pagado;
    $saldoPendiente = (float) $pedido->saldo_pendiente;

    /*
    |--------------------------------------------------------------------------
    | SEGUIMIENTO VISUAL
    |--------------------------------------------------------------------------
    | Solo se utiliza para dibujar la línea de estados.
    */

    $etapaActual = array_search(
        $estadoActual,
        $flujo,
        true
    );

    /*
    |--------------------------------------------------------------------------
    | WHATSAPP MANUAL
    |--------------------------------------------------------------------------
    */

    $telefonoLimpio = preg_replace(
        '/\D+/',
        '',
        (string) $pedido->telefono_cliente
    );

    $telefonoWhatsapp = null;

    if (preg_match('/^\d{10}$/', $telefonoLimpio)) {

        $telefonoWhatsapp = '52' . $telefonoLimpio;

    } elseif (preg_match('/^52\d{10}$/', $telefonoLimpio)) {

        $telefonoWhatsapp = $telefonoLimpio;

    } elseif (preg_match('/^521\d{10}$/', $telefonoLimpio)) {

        $telefonoWhatsapp = '52' . substr(
            $telefonoLimpio,
            3
        );
    }

    $whatsappAutorizado = (bool) $pedido->whatsapp_autorizado;

    $mensajeWhatsapp = "Hola, {$pedido->nombre_cliente}.\n\n";

    $mensajeWhatsapp .= "*Carnicería 7 Hermanos*\n";

    $mensajeWhatsapp .= "Te compartimos una actualización de tu pedido.\n\n";

    $mensajeWhatsapp .= "*Folio:* {$pedido->folio}\n";

    $mensajeWhatsapp .= "*Estado actual:* {$estadoActual}\n";

    $mensajeWhatsapp .= "*Tipo de entrega:* {$pedido->tipo_entrega}\n\n";

    if ($estadoActual === 'Pendiente de pago') {

        $mensajeWhatsapp .= "Tu pedido aún está pendiente de pago; no está confirmado.\n\n";

    } elseif ($estadoActual === 'Cancelado') {

        $mensajeWhatsapp .= "Tu pedido ha sido cancelado. Si realizaste un anticipo, contáctanos para revisar su situación.\n\n";

    } elseif ($estadoActual === 'Listo para recoger') {

        $mensajeWhatsapp .= "Tu pedido está listo para recoger en tienda.\n\n";

    } elseif ($estadoActual === 'Pedido enviado') {

        $mensajeWhatsapp .= "Tu pedido ya fue enviado a domicilio.\n\n";

    } elseif ($estadoActual === 'Entregado') {

        $mensajeWhatsapp .= "Tu pedido figura como entregado. ¡Gracias por tu compra!\n\n";

    }

    $mensajeWhatsapp .= "Gracias por comprar con nosotros.";

    $enlaceWhatsapp = $telefonoWhatsapp
        ? 'https://wa.me/' . $telefonoWhatsapp
            . '?text=' . rawurlencode($mensajeWhatsapp)
        : null;
@endphp


<div class="container-fluid pedido-show-7h py-3">

    {{-- ENCABEZADO --}}

    <section class="pd-hero">

        <div class="pd-hero-inner">

            <div class="pd-hero-left">

                <div class="pd-logo">
                    <img
                        src="{{ asset('img/logo-7h-bull.png') }}"
                        alt="Carnicería 7 Hermanos"
                    >
                </div>

                <div>

                    <span class="pd-eyebrow">
                        <i class="fas fa-mobile-alt mr-1"></i>
                        MEATPOINT · DETALLE DE PEDIDO
                    </span>

                    <h1>{{ $pedido->folio }}</h1>

                    <p>
                        <i class="far fa-calendar-alt mr-1"></i>

                        {{
                            \Carbon\Carbon::parse(
                                $pedido->fecha_pedido
                            )->format('d/m/Y h:i A')
                        }}
                    </p>

                </div>

            </div>

            <a
                href="{{ route('pedidos-app.index') }}"
                class="pd-back-button"
            >
                <i class="fas fa-arrow-left"></i>
                Volver a pedidos
            </a>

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

    @if(session('warning'))

        <div class="alert alert-warning alert-dismissible fade show">

            <i class="fas fa-exclamation-triangle mr-2"></i>
            {{ session('warning') }}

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

    @if($errors->any())

        <div class="alert alert-danger alert-dismissible fade show">

            <div>

                <strong>No se pudo actualizar el pedido.</strong>

                @foreach($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach

            </div>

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

    {{-- SEGUIMIENTO VISUAL --}}

    @if($etapaActual !== false && count($flujo) > 0)

        <section class="pd-progress-card">

            <div class="pd-progress-heading">

                <div>
                    <span class="pd-overline">
                        SEGUIMIENTO
                    </span>

                    <h2>
                        Progreso del pedido
                    </h2>
                </div>

                <span class="pd-current-state">
                    {{ $estadoActual }}
                </span>

            </div>

            <div class="pd-steps">

                @foreach($flujo as $indice => $paso)

                    <div class="pd-step {{
                        $indice < $etapaActual
                        ? 'pd-step-done'
                        : (
                            $indice === $etapaActual
                            ? 'pd-step-active'
                            : ''
                        )
                    }}">

                        <span class="pd-step-number">

                            @if($indice < $etapaActual)
                                <i class="fas fa-check"></i>
                            @else
                                {{ $indice + 1 }}
                            @endif

                        </span>

                        <span class="pd-step-label">
                            {{ $paso }}
                        </span>

                    </div>

                @endforeach

            </div>

        </section>

    @elseif($estadoActual === 'Cancelado')

        <div class="pd-cancelled">
            <i class="fas fa-times-circle"></i>

            Este pedido se encuentra cancelado.
        </div>

    @elseif($estadoActual === 'Pendiente de pago')

        <div class="pd-payment-warning">
            <i class="fas fa-clock"></i>

            El pedido está pendiente de pago y todavía no puede prepararse.
        </div>

    @endif

    {{-- CONTENIDO PRINCIPAL --}}

    <div class="row">

        {{-- COLUMNA IZQUIERDA --}}

        <div class="col-xl-8">

            {{-- PRODUCTOS --}}

            <section class="card pd-card mb-4">

                <div class="card-header pd-card-header">

                    <div class="pd-heading">

                        <span class="pd-heading-icon">
                            <i class="fas fa-shopping-basket"></i>
                        </span>

                        <div>
                            <h2>Productos solicitados</h2>

                            <p>
                                Productos incluidos en el pedido.
                            </p>
                        </div>

                    </div>

                    <span class="pd-count">
                        {{ $pedido->detalles->count() }}
                        productos
                    </span>

                </div>

                <div class="card-body p-0">

                    <div class="table-responsive">

                        <table class="table pd-products-table mb-0">

                            <thead>
                                <tr>
                                    <th>Producto</th>

                                    <th class="text-center">
                                        Cantidad
                                    </th>

                                    <th class="text-right">
                                        Precio
                                    </th>

                                    <th class="text-right">
                                        Subtotal
                                    </th>
                                </tr>
                            </thead>

                            <tbody>

                                @foreach($pedido->detalles as $detalle)

                                    <tr>

                                        <td data-label="Producto">

                                            <div class="pd-product-name">

                                                <span class="pd-product-icon">
                                                    <i class="fas fa-drumstick-bite"></i>
                                                </span>

                                                <div>

                                                    <strong>
                                                        {{ $detalle->nombre_producto }}
                                                    </strong>

                                                    @if($detalle->observaciones)

                                                        <small>
                                                            {{ $detalle->observaciones }}
                                                        </small>

                                                    @endif

                                                </div>

                                            </div>

                                        </td>

                                        <td
                                            data-label="Cantidad"
                                            class="text-center"
                                        >

                                            <span class="pd-quantity">
                                                {{
                                                    number_format(
                                                        (float) $detalle->cantidad_kg,
                                                        2
                                                    )
                                                }} kg
                                            </span>

                                        </td>

                                        <td
                                            data-label="Precio"
                                            class="text-right"
                                        >

                                            ${{
                                                number_format(
                                                    (float) $detalle->precio_unitario,
                                                    2
                                                )
                                            }}

                                        </td>

                                        <td
                                            data-label="Subtotal"
                                            class="text-right pd-money"
                                        >

                                            ${{
                                                number_format(
                                                    (float) $detalle->subtotal,
                                                    2
                                                )
                                            }}

                                        </td>

                                    </tr>

                                @endforeach

                            </tbody>

                        </table>

                    </div>

                </div>

            </section>

            {{-- DATOS DEL CLIENTE --}}

            <section class="card pd-card mb-4">

                <div class="card-header pd-card-header">

                    <div class="pd-heading">

                        <span class="pd-heading-icon">
                            <i class="fas fa-user"></i>
                        </span>

                        <div>
                            <h2>Información del cliente</h2>

                            <p>
                                Datos de contacto y entrega.
                            </p>
                        </div>

                    </div>

                </div>

                <div class="card-body">

                    <div class="pd-info-grid">

                        <div class="pd-info-item">
                            <span>Nombre</span>
                            <strong>
                                {{ $pedido->nombre_cliente }}
                            </strong>
                        </div>

                        <div class="pd-info-item">
                            <span>Teléfono</span>
                            <strong>
                                {{ $pedido->telefono_cliente }}
                            </strong>
                        </div>

                        <div class="pd-info-item">
                            <span>Correo electrónico</span>
                            <strong>
                                {{ $pedido->correo_cliente }}
                            </strong>
                        </div>

                        <div class="pd-info-item">
                            <span>Tipo de cliente</span>
                            <strong>
                                {{ $pedido->tipo_cliente }}
                            </strong>
                        </div>

                        <div class="pd-info-item">
                            <span>Tipo de entrega</span>
                            <strong>
                                {{ $pedido->tipo_entrega }}
                            </strong>
                        </div>

                        <div class="pd-info-item">
                            <span>Fecha solicitada</span>
                            <strong>
                                {{
                                    $pedido->fecha_entrega
                                    ?: 'Sin fecha'
                                }}
                            </strong>
                        </div>

                        <div class="pd-info-item">
                            <span>Horario de entrega</span>
                            <strong>
                                {{
                                    $pedido->horario_entrega
                                    ?: 'Sin horario'
                                }}
                            </strong>
                        </div>

                        <div class="pd-info-item">
                            <span>Dirección</span>
                            <strong>
                                {{
                                    $pedido->direccion_entrega
                                    ?: 'No aplica'
                                }}
                            </strong>
                        </div>

                        <div class="pd-info-item pd-info-full">
                            <span>Notas del cliente</span>
                            <strong>
                                {{
                                    $pedido->notas_cliente
                                    ?: 'Sin notas adicionales'
                                }}
                            </strong>
                        </div>

                    </div>

                </div>

            </section>

        </div>

        {{-- COLUMNA DERECHA --}}

        <div class="col-xl-4">

            {{-- RESUMEN --}}

            <section class="card pd-card pd-summary mb-4">

                <div class="card-header pd-card-header">

                    <div class="pd-heading">

                        <span class="pd-heading-icon">
                            <i class="fas fa-receipt"></i>
                        </span>

                        <div>
                            <h2>Resumen del pedido</h2>

                            <p>Información del cobro</p>
                        </div>

                    </div>

                </div>

                <div class="card-body">

                    <div class="pd-summary-line">

                        <span>Subtotal</span>

                        <strong>
                            ${{
                                number_format(
                                    (float) $pedido->subtotal,
                                    2
                                )
                            }}
                        </strong>

                    </div>

                    <div class="pd-summary-line">

                        <span>
                            Anticipo solicitado
                            {{
                                number_format(
                                    (float) $pedido->porcentaje_anticipo,
                                    0
                                )
                            }}%
                        </span>

                        <strong>
                            ${{
                                number_format(
                                    (float) $pedido->anticipo,
                                    2
                                )
                            }}
                        </strong>

                    </div>

                    <div class="pd-summary-line">

                        <span>Anticipo pagado</span>

                        <strong class="pd-paid">
                            ${{
                                number_format(
                                    $anticipoPagado,
                                    2
                                )
                            }}
                        </strong>

                    </div>

                    <div class="pd-summary-line">

                        <span>Saldo pendiente</span>

                        <strong>
                            ${{
                                number_format(
                                    $saldoPendiente,
                                    2
                                )
                            }}
                        </strong>

                    </div>

                    <div class="pd-total-box">

                        <span>TOTAL DEL PEDIDO</span>

                        <strong>
                            ${{
                                number_format(
                                    (float) $pedido->total,
                                    2
                                )
                            }}
                        </strong>

                    </div>

                    <div class="pd-status-card">

                        <span>
                            <i class="fas fa-credit-card mr-1"></i>
                            ESTADO DEL PAGO
                        </span>

                        <strong>
                            {{ $pedido->estado_pago }}
                        </strong>

                    </div>

                    <div class="pd-status-card">

                        <span>
                            <i class="fas fa-shipping-fast mr-1"></i>
                            ESTADO DEL PEDIDO
                        </span>

                        <strong>
                            {{ $estadoActual }}
                        </strong>

                    </div>

                </div>

            </section>

            {{-- ACTUALIZAR ESTADO --}}

            <section class="card pd-card mb-4">

                <div class="card-header pd-card-header">

                    <div class="pd-heading">

                        <span class="pd-heading-icon">
                            <i class="fas fa-sync-alt"></i>
                        </span>

                        <div>
                            <h2>Actualizar estado</h2>

                            <p>
                                Seguimiento del pedido
                            </p>
                        </div>

                    </div>

                </div>

                <form
                    method="POST"
                    action="{{
                        route(
                            'pedidos-app.estado',
                            $pedido->id_pedido_app
                        )
                    }}"
                >

                    @csrf
                    @method('PATCH')

                    <div class="card-body">

                        <div class="form-group">

                            <label for="pd_tipo_entrega">
                                Tipo de entrega
                            </label>

                            <input
                                id="pd_tipo_entrega"
                                type="text"
                                class="form-control"
                                value="{{ $pedido->tipo_entrega }}"
                                readonly
                            >

                        </div>

                        <div class="form-group">

                            <label for="estado_pedido">
                                Estado del pedido
                            </label>

                            <select
                                id="estado_pedido"
                                name="estado_pedido"
                                class="form-control"
                                required
                                {{ $puedeCambiar ? '' : 'disabled' }}
                            >

                                @foreach($opciones as $estado)

                                    <option
                                        value="{{ $estado }}"
                                        {{
                                            old(
                                                'estado_pedido',
                                                $estadoActual
                                            ) === $estado
                                            ? 'selected'
                                            : ''
                                        }}
                                    >
                                        {{ $estado }}
                                    </option>

                                @endforeach

                            </select>

                            @if($estadoActual === 'Pendiente de pago')

                                <div class="pd-help-warning">

                                    <i class="fas fa-exclamation-circle"></i>

                                    El pedido no puede prepararse hasta que
                                    Mercado Pago confirme el anticipo.
                                    Solo puedes cancelarlo.

                                </div>

                            @elseif($esFinal)

                                <small class="pd-help">
                                    Este pedido ya está finalizado.
                                </small>

                            @elseif($siguiente)

                                <small class="pd-help">

                                    Siguiente estado:

                                    <strong>{{ $siguiente }}</strong>.

                                    También puedes cancelar el pedido.

                                </small>

                            @elseif(!$esDomicilio && !$esTienda)

                                <small class="pd-help text-danger">
                                    Tipo de entrega no reconocido.
                                </small>

                            @endif

                        </div>

                        <div class="form-group">

                            <label for="pd_estado_pago">
                                Estado del anticipo
                            </label>

                            <input
                                id="pd_estado_pago"
                                type="text"
                                class="form-control"
                                value="{{ $pedido->estado_pago }}"
                                readonly
                            >

                            <small class="pd-help">
                                El estado del pago se actualiza desde
                                el proceso de pagos, no desde este formulario.
                            </small>

                        </div>

                        <div class="form-group">

                            <label for="pd_metodo_anticipo">
                                Método de anticipo
                            </label>

                            <input
                                id="pd_metodo_anticipo"
                                type="text"
                                class="form-control"
                                value="{{
                                    $pedido->metodo_anticipo
                                    ?: 'No especificado'
                                }}"
                                readonly
                            >

                        </div>

                        <div class="form-group mb-0">

                            <label for="pd_referencia">
                                Referencia del pago
                            </label>

                            <input
                                id="pd_referencia"
                                type="text"
                                class="form-control"
                                value="{{
                                    $pedido->referencia_pago
                                    ?: 'Sin referencia'
                                }}"
                                readonly
                            >

                        </div>

                    </div>

                    <div class="card-footer pd-card-footer">

                        <button
                            type="submit"
                            class="btn pd-save-button btn-block"
                            {{ $puedeCambiar ? '' : 'disabled' }}
                        >

                            <i class="fas fa-save mr-2"></i>

                            Guardar nuevo estado

                        </button>

                    </div>

                </form>

            </section>

            {{-- WHATSAPP --}}

            <section class="card pd-card pd-whatsapp mb-4">

                <div class="card-header pd-card-header">

                    <div class="pd-heading">

                        <span class="pd-heading-icon pd-whatsapp-icon">
                            <i class="fab fa-whatsapp"></i>
                        </span>

                        <div>

                            <h2>Avisar por WhatsApp</h2>

                            <p>
                                Comunicación con el cliente
                            </p>

                        </div>

                    </div>

                </div>

                <div class="card-body">

                    @if(!$whatsappAutorizado)

                        <div class="pd-help-warning mb-0">

                            <i class="fas fa-exclamation-triangle"></i>

                            El cliente no autorizó recibir avisos por
                            WhatsApp. El envío no está habilitado.

                        </div>

                    @elseif(!$enlaceWhatsapp)

                        <div class="pd-help-warning mb-0">

                            <i class="fas fa-exclamation-triangle"></i>

                            El teléfono del cliente no tiene
                            un formato mexicano válido.

                        </div>

                    @else

                        <p class="pd-whatsapp-text">

                            Abre el chat del cliente con el folio
                            y el estado actual del pedido ya escritos.

                        </p>

                        <a
                            href="{{ $enlaceWhatsapp }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="pd-whatsapp-button"
                        >

                            <i class="fab fa-whatsapp"></i>

                            Abrir conversación

                        </a>

                        <small class="pd-whatsapp-note">

                            El mensaje no se envía automáticamente.
                            Debes presionar «Enviar» desde WhatsApp.

                        </small>

                    @endif

                </div>

            </section>

        </div>

    </div>

</div>

@endsection


@section('css')

<style>

/* ==========================================
   DETALLE DE PEDIDO — MEATPOINT PREMIUM
========================================== */

.pedido-show-7h {

    --pd-wine: #651429;
    --pd-wine-dark: #3b0e1d;
    --pd-red: #aa2844;
    --pd-gold: #dfb477;
    --pd-cream: #fff8f2;
    --pd-ink: #38252e;
    --pd-muted: #887780;
    --pd-border: #eee2dd;

    --pd-shadow:
        0 12px 35px rgba(74,25,39,.08);

    max-width: 1750px;
    margin: 0 auto;

    color: var(--pd-ink);

    padding-left: 16px !important;
    padding-right: 16px !important;

}

.pedido-show-7h *,
.pedido-show-7h *::before,
.pedido-show-7h *::after {
    box-sizing: border-box;
}

/* ENCABEZADO */

.pd-hero {

    position: relative;
    overflow: hidden;

    border-radius: 24px;
    margin-bottom: 26px;

    color: white;

    background: linear-gradient(
        115deg,
        #390c1b,
        #75152e 62%,
        #a82543
    );

    box-shadow:
        0 18px 42px rgba(73,17,37,.17);

    animation: pd-appear .65s ease both;

}

.pd-hero::before {

    content: '';

    position: absolute;

    width: 400px;
    height: 400px;

    right: -180px;
    top: -240px;

    border-radius: 50%;

    border: 1px solid rgba(255,255,255,.18);

    box-shadow:
        0 0 0 65px rgba(255,255,255,.035),
        0 0 0 135px rgba(255,255,255,.02);

    pointer-events: none;

}

.pd-hero-inner {

    position: relative;
    z-index: 1;

    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;

    gap: 20px;
    padding: 29px 32px;

}

.pd-hero-left {

    display: flex;
    align-items: center;
    gap: 20px;

    min-width: 0;

}

.pd-logo {

    width: 76px;
    height: 76px;

    flex: 0 0 76px;

    padding: 9px;

    display: grid;
    place-items: center;

    border-radius: 19px;

    background: #fffaf3;

    box-shadow:
        0 11px 26px rgba(0,0,0,.2);

}

.pd-logo img {

    width: 100%;
    height: 100%;
    object-fit: contain;

}

.pd-eyebrow {

    display: block;

    color: #f2c993;

    font-size: .72rem;
    font-weight: 800;
    letter-spacing: .12em;

    margin-bottom: 9px;

}

.pd-hero h1 {

    color: white !important;

    font-size: clamp(1.55rem,2.6vw,2.25rem);

    font-weight: 900;
    letter-spacing: -.035em;

    margin: 0 0 8px;

    overflow-wrap: anywhere;

}

.pd-hero p {

    color: #f0d7dc;
    font-size: .86rem;

    margin: 0;

}

.pd-back-button {

    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 9px;

    padding: 12px 17px;

    min-height: 44px;

    border-radius: 11px;

    border: 1px solid rgba(255,255,255,.28);

    background: rgba(255,255,255,.11);

    color: white !important;
    text-decoration: none !important;

    font-size: .81rem;
    font-weight: 800;

    transition:
        transform .2s,
        background .2s;

}

.pd-back-button:hover {

    background: rgba(255,255,255,.22);
    color: white !important;

    transform: translateY(-3px);

}

/* SEGUIMIENTO */

.pd-progress-card {

    padding: 24px;

    margin-bottom: 25px;

    border: 1px solid var(--pd-border);
    border-radius: 20px;

    background: white;

    box-shadow: var(--pd-shadow);

    animation: pd-appear .7s ease both;

}

.pd-progress-heading {

    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;

    gap: 13px;

    margin-bottom: 23px;

}

.pd-overline {

    color: var(--pd-red);
    font-size: .67rem;

    letter-spacing: .13em;
    font-weight: 900;

}

.pd-progress-heading h2 {

    font-size: 1.1rem;
    font-weight: 900;

    color: var(--pd-ink);

    margin: 6px 0 0;

}

.pd-current-state {

    display: inline-flex;

    padding: 9px 13px;

    border-radius: 999px;

    background: #f9e8ec;
    color: #9b2641;

    font-size: .73rem;
    font-weight: 850;

}

.pd-steps {

    display: grid;
    grid-template-columns: repeat(4,minmax(0,1fr));

    gap: 15px;

}

.pd-step {

    display: flex;
    align-items: center;

    gap: 11px;

    padding: 13px;

    border-radius: 13px;

    background: #f8f5f2;

    border: 1px solid #eee8e4;

    color: #998b90;

}

.pd-step-number {

    width: 33px;
    height: 33px;

    flex: 0 0 33px;

    display: grid;
    place-items: center;

    border-radius: 10px;

    background: #ebe6e4;

    font-size: .81rem;
    font-weight: 900;

}

.pd-step-label {

    font-size: .75rem;
    font-weight: 800;
    line-height: 1.4;

}

.pd-step-done {

    color: #277349;
    background: #eef9f1;
    border-color: #d5ebdc;

}

.pd-step-done .pd-step-number {

    color: white;
    background: #398758;

}

.pd-step-active {

    color: #86243c;
    background: #ffedf0;
    border-color: #edcbd3;

}

.pd-step-active .pd-step-number {

    color: white;
    background: #a32645;

}

.pd-cancelled,
.pd-payment-warning {

    display: flex;
    align-items: center;
    gap: 11px;

    margin-bottom: 24px;
    padding: 17px 20px;

    border-radius: 14px;

    font-size: .85rem;
    font-weight: 750;

}

.pd-cancelled {

    color: #a72d45;
    background: #fff0f2;
    border: 1px solid #efcbd2;

}

.pd-payment-warning {

    color: #8f6118;
    background: #fff4df;
    border: 1px solid #f1dfbb;

}

/* TARJETAS */

.pedido-show-7h .pd-card {

    border: 1px solid var(--pd-border) !important;

    border-radius: 20px !important;

    background: white !important;

    box-shadow: var(--pd-shadow) !important;

    overflow: hidden;

    animation: pd-appear .7s ease both;

}

.pedido-show-7h .pd-card-header {

    display: block !important;

    padding: 20px 22px !important;

    background: #fffaf7 !important;

    border-bottom: 1px solid var(--pd-border) !important;

}

.pd-heading {

    display: flex;
    align-items: center;
    gap: 12px;

}

.pd-heading-icon {

    width: 43px;
    height: 43px;

    flex: 0 0 43px;

    display: grid;
    place-items: center;

    border-radius: 12px;

    color: #aa2944;
    background: #f9e8ec;

    font-size: 1.04rem;

}

.pd-heading h2 {

    color: var(--pd-ink);

    font-size: 1.04rem;
    font-weight: 900;

    margin: 0 0 4px;

}

.pd-heading p {

    margin: 0;

    color: var(--pd-muted);
    font-size: .77rem;

}

.pd-count {

    display: inline-block;

    margin: 14px 0 0 55px;

    padding: 6px 10px;

    border-radius: 999px;

    color: #8a3046;
    background: #f8e9e9;

    font-size: .71rem;
    font-weight: 850;

}

/* TABLA DE PRODUCTOS */

.pedido-show-7h .pd-products-table {

    width: 100%;
    margin: 0 !important;

}

.pedido-show-7h .pd-products-table thead th {

    padding: 15px !important;

    background: #441626 !important;

    color: white !important;

    border: 0 !important;

    font-size: .72rem;
    font-weight: 850;

    letter-spacing: .05em;
    text-transform: uppercase;

}

.pedido-show-7h .pd-products-table tbody td {

    padding: 18px 15px !important;

    vertical-align: middle;

    border-top: 1px solid #f1e8e4 !important;

    color: #55454e;
    font-size: .85rem;

}

.pd-products-table tbody tr:nth-child(even) {

    background: #fffaf6;

}

.pd-product-name {

    display: flex;
    align-items: center;
    gap: 11px;

}

.pd-product-icon {

    width: 38px;
    height: 38px;

    flex: 0 0 38px;

    display: grid;
    place-items: center;

    border-radius: 11px;

    color: #a62c46;
    background: #faeaec;

}

.pd-product-name strong {

    display: block;

    color: #402e36;
    font-weight: 850;

}

.pd-product-name small {

    display: block;

    margin-top: 5px;

    color: #97848a;
    font-size: .73rem;

}

.pd-quantity {

    display: inline-flex;

    padding: 8px 11px;

    border-radius: 10px;

    background: #f8eee7;
    color: #7c4e33;

    white-space: nowrap;

    font-size: .79rem;
    font-weight: 850;

}

.pedido-show-7h .pd-money {

    color: #a82b47 !important;
    font-weight: 900;

    white-space: nowrap;

}

/* INFORMACIÓN DEL CLIENTE */

.pd-info-grid {

    display: grid;
    grid-template-columns: repeat(2,minmax(0,1fr));

    gap: 14px;

}

.pd-info-item {

    min-width: 0;

    padding: 17px;

    border-radius: 13px;

    border: 1px solid #f0e6e1;

    background: #fffaf7;

}

.pd-info-item span {

    display: block;

    color: #9b888d;

    font-size: .68rem;
    font-weight: 850;

    letter-spacing: .06em;
    text-transform: uppercase;

    margin-bottom: 9px;

}

.pd-info-item strong {

    display: block;

    color: #46343e;

    font-size: .85rem;
    line-height: 1.5;
    font-weight: 850;

    overflow-wrap: anywhere;

}

.pd-info-full {

    grid-column: 1 / -1;

}

/* RESUMEN DE PAGO */

.pd-summary-line {

    display: flex;
    align-items: center;
    justify-content: space-between;

    gap: 12px;

    padding: 12px 0;

    border-bottom: 1px solid #f0e6e1;

    font-size: .81rem;

}

.pd-summary-line span {

    color: var(--pd-muted);
    font-weight: 750;

}

.pd-summary-line strong {

    color: #443139;
    font-weight: 900;

    white-space: nowrap;

}

.pd-summary-line .pd-paid {

    color: #24844e;

}

.pd-total-box {

    padding: 19px;

    margin-top: 21px;
    margin-bottom: 17px;

    border-radius: 14px;

    background: linear-gradient(
        120deg,
        #451021,
        #861c37
    );

    color: white;

}

.pd-total-box span {

    display: block;

    color: #eac9c1;

    font-size: .69rem;
    font-weight: 850;

    letter-spacing: .08em;

}

.pd-total-box strong {

    display: block;

    margin-top: 8px;

    color: white;

    font-size: 1.75rem;
    font-weight: 900;

    overflow-wrap: anywhere;

}

.pd-status-card {

    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;

    gap: 9px;

    padding: 13px 15px;
    margin-top: 10px;

    border-radius: 11px;

    background: #fff8f3;
    border: 1px solid #f0e5de;

}

.pd-status-card span {

    color: #8f7e84;

    font-size: .68rem;
    font-weight: 850;

}

.pd-status-card strong {

    color: #96304a;

    font-size: .79rem;
    font-weight: 900;

}

/* FORMULARIO */

.pedido-show-7h .pd-card label {

    display: block;

    margin-bottom: 8px;

    color: #5c424d;

    font-size: .81rem;
    font-weight: 850;

}

.pedido-show-7h .pd-card .form-control {

    min-height: 44px;

    border: 1px solid #eaded9;

    border-radius: 10px;

    background: #fffdfb;

    color: #44323a;

    font-size: .83rem;

}

.pedido-show-7h .pd-card .form-control:focus {

    border-color: #b54c65;

    box-shadow: 0 0 0 3px rgba(179,44,74,.10);

}

.pedido-show-7h .pd-card .form-control[readonly] {

    background: #f8f4f0;

    color: #71646a;

}

.pd-help {

    display: block;

    margin-top: 8px;

    color: #8b7e82;

    font-size: .73rem;
    line-height: 1.6;

}

.pd-help-warning {

    display: flex;
    align-items: flex-start;
    gap: 10px;

    margin-top: 11px;

    padding: 13px;

    border-radius: 10px;

    color: #8c651a;
    background: #fff5df;

    font-size: .75rem;
    line-height: 1.6;

}

.pedido-show-7h .pd-card-footer {

    padding: 17px 20px !important;

    background: #fffaf7 !important;

    border-top: 1px solid var(--pd-border) !important;

}

.pedido-show-7h .pd-save-button {

    min-height: 48px;

    border-radius: 11px;

    color: white !important;

    background: linear-gradient(
        110deg,
        #76142e,
        #b12a48
    ) !important;

    border: 0 !important;

    font-size: .84rem;
    font-weight: 900;

    transition: transform .2s;

}

.pedido-show-7h .pd-save-button:hover:not(:disabled) {

    transform: translateY(-2px);

}

.pedido-show-7h .pd-save-button:disabled {

    opacity: .55;
    cursor: not-allowed;

}

/* WHATSAPP */

.pd-whatsapp-icon {

    color: #17874f;
    background: #e4f6eb;

}

.pd-whatsapp-text {

    color: #786d72;

    font-size: .83rem;
    line-height: 1.65;

}

.pd-whatsapp-button {

    display: flex;
    align-items: center;
    justify-content: center;
    gap: 11px;

    width: 100%;
    min-height: 48px;

    padding: 12px 17px;

    border-radius: 11px;

    background: #16894f;

    color: white !important;
    text-decoration: none !important;

    font-size: .85rem;
    font-weight: 900;

    transition:
        transform .2s,
        background .2s;

}

.pd-whatsapp-button:hover {

    transform: translateY(-2px);

    background: #107240;

    color: white !important;

}

.pd-whatsapp-note {

    display: block;

    margin-top: 13px;

    color: #92838a;

    font-size: .72rem;
    line-height: 1.6;

}

/* RESPONSIVE */

@media (max-width: 1199px) {

    .pd-steps {
        grid-template-columns: repeat(2,minmax(0,1fr));
    }

}

@media (max-width: 700px) {

    .pd-hero-inner {
        padding: 23px;
    }

    .pd-hero-left {
        align-items: flex-start;
    }

    .pd-logo {
        width: 57px;
        height: 57px;
        flex-basis: 57px;
    }

    .pd-steps {
        grid-template-columns: 1fr;
    }

    .pd-info-grid {
        grid-template-columns: 1fr;
    }

    .pd-info-full {
        grid-column: auto;
    }

    .pedido-show-7h .pd-products-table thead {
        display: none;
    }

    .pedido-show-7h .pd-products-table,
    .pedido-show-7h .pd-products-table tbody {
        display: block;
        width: 100%;
    }

    .pedido-show-7h .pd-products-table tbody tr {
        display: grid;
        grid-template-columns: repeat(2,minmax(0,1fr));

        padding: 12px;
        margin: 12px;

        border: 1px solid var(--pd-border);
        border-radius: 13px;

        background: white;
    }

    .pedido-show-7h .pd-products-table tbody td {

        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 8px;

        padding: 12px !important;

        border: 0 !important;
        text-align: left !important;

    }

    .pedido-show-7h .pd-products-table tbody td::before {

        content: attr(data-label);

        color: #a18d91;
        font-size: .65rem;
        font-weight: 850;

        text-transform: uppercase;

    }

    .pedido-show-7h .pd-products-table tbody td:first-child {
        grid-column: 1 / -1;
    }

}

@media (max-width: 480px) {

    .pd-hero-left {
        flex-direction: column;
    }

    .pd-back-button {
        width: 100%;
    }

    .pedido-show-7h .pd-products-table tbody tr {
        grid-template-columns: 1fr;
    }

}

/* ANIMACIONES */

@keyframes pd-appear {

    from {
        opacity: 0;
        transform: translateY(17px);
    }

    to {
        opacity: 1;
        transform: none;
    }

}

@media (prefers-reduced-motion: reduce) {

    .pedido-show-7h *,
    .pedido-show-7h *::before,
    .pedido-show-7h *::after {

        animation: none !important;
        transition: none !important;

    }

}

</style>

@endsection
