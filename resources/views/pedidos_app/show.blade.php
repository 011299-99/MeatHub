@extends('adminlte::page')

@section('title', 'Detalle pedido app')

@section('content')
@php
    // Adaptar los estados antiguos sin modificar los registros originales.
    $estadoActual = (string) $pedido->estado_pedido;
    $esDomicilio = $pedido->esDomicilio();
    $esTienda = $pedido->esRecogerEnTienda();

    if ($estadoActual === 'Confirmado') {
        $estadoActual = 'Recibido';
    } elseif ($estadoActual === 'En preparacion') {
        $estadoActual = 'En preparación';
    } elseif ($estadoActual === 'Listo para entregar') {
        $estadoActual = $esDomicilio ? 'Pedido enviado' : 'Listo para recoger';
    }

    $flujo = $esDomicilio
        ? ['Recibido', 'En preparación', 'Pedido enviado', 'Entregado']
        : ($esTienda
            ? ['Recibido', 'En preparación', 'Listo para recoger', 'Entregado']
            : []);

    $opciones = [$estadoActual];
    $siguiente = null;
    $esFinal = in_array($estadoActual, ['Entregado', 'Cancelado'], true);

    if (!$esFinal && !empty($flujo)) {
        if ($estadoActual === 'Pendiente de pago') {
            $opciones[] = 'Cancelado';
        } else {
            $indice = array_search($estadoActual, $flujo, true);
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


    // WhatsApp por enlace: usar un número mexicano válido, sin mostrarlo en el mensaje.
    $telefonoLimpio = preg_replace('/\D+/', '', (string) $pedido->telefono_cliente);
    $telefonoWhatsapp = null;

    if (preg_match('/^\d{10}$/', $telefonoLimpio)) {
        $telefonoWhatsapp = '52' . $telefonoLimpio;
    } elseif (preg_match('/^52\d{10}$/', $telefonoLimpio)) {
        $telefonoWhatsapp = $telefonoLimpio;
    } elseif (preg_match('/^521\d{10}$/', $telefonoLimpio)) {
        // Quitar el prefijo móvil antiguo 521.
        $telefonoWhatsapp = '52' . substr($telefonoLimpio, 3);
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
        ? 'https://wa.me/' . $telefonoWhatsapp . '?text=' . rawurlencode($mensajeWhatsapp)
        : null;
@endphp
<div class="container-fluid pedido-show-7h py-3">

    <div class="pedido-hero card border-0 shadow-sm mb-4">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-lg-8 d-flex align-items-center">
                    <div class="pedido-logo mr-3">
                        <img src="{{ asset('img/logo-7h-bull.png') }}" alt="Carniceria 7 Hermanos">
                    </div>

                    <div>
                        <span class="pedido-label">Pedido recibido desde la app</span>
                        <h1 class="pedido-title mb-1">{{ $pedido->folio }}</h1>
                        <p class="pedido-text mb-0">
                            {{ \Carbon\Carbon::parse($pedido->fecha_pedido)->format('d/m/Y h:i A') }}
                        </p>
                    </div>
                </div>

                <div class="col-lg-4 mt-3 mt-lg-0 text-lg-right">
                    <a href="{{ route('pedidos-app.index') }}" class="btn btn-volver">
                        <i class="fas fa-arrow-left mr-1"></i>
                        Volver a pedidos
                    </a>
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

    @if(session('warning'))
        <div class="alert alert-warning alert-dismissible fade show shadow-sm">
            <i class="fas fa-exclamation-triangle mr-1"></i>
            {{ session('warning') }}
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show shadow-sm">
            <strong>No se pudo actualizar el pedido.</strong>
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
        </div>
    @endif

    <div class="row">
        <div class="col-lg-8">
            <div class="card card-pedido shadow-sm mb-4">
                <div class="card-header">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-shopping-basket mr-2"></i>
                        Productos solicitados
                    </h3>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table tabla-detalle mb-0">
                            <thead>
                                <tr>
                                    <th>Producto</th>
                                    <th class="text-center">Cantidad</th>
                                    <th class="text-right">Precio</th>
                                    <th class="text-right">Subtotal</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($pedido->detalles as $detalle)
                                    <tr>
                                        <td>
                                            <strong>{{ $detalle->nombre_producto }}</strong>
                                            @if($detalle->observaciones)
                                                <br>
                                                <small>{{ $detalle->observaciones }}</small>
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            {{ number_format((float) $detalle->cantidad_kg, 2) }} kg
                                        </td>
                                        <td class="text-right">
                                            ${{ number_format((float) $detalle->precio_unitario, 2) }}
                                        </td>
                                        <td class="text-right money-main">
                                            ${{ number_format((float) $detalle->subtotal, 2) }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="card card-pedido shadow-sm">
                <div class="card-header">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-user mr-2"></i>
                        Datos del cliente
                    </h3>
                </div>

                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 info-item">
                            <span>Nombre</span>
                            <strong>{{ $pedido->nombre_cliente }}</strong>
                        </div>

                        <div class="col-md-6 info-item">
                            <span>Telefono</span>
                            <strong>{{ $pedido->telefono_cliente }}</strong>
                        </div>

                        <div class="col-md-6 info-item">
                            <span>Correo</span>
                            <strong>{{ $pedido->correo_cliente }}</strong>
                        </div>

                        <div class="col-md-6 info-item">
                            <span>Tipo de cliente</span>
                            <strong>{{ $pedido->tipo_cliente }}</strong>
                        </div>

                        <div class="col-md-6 info-item">
                            <span>Entrega</span>
                            <strong>{{ $pedido->tipo_entrega }}</strong>
                        </div>

                        <div class="col-md-6 info-item">
                            <span>Fecha solicitada</span>
                            <strong>{{ $pedido->fecha_entrega ?: 'Sin fecha' }}</strong>
                        </div>

                        <div class="col-md-6 info-item">
                            <span>Horario</span>
                            <strong>{{ $pedido->horario_entrega ?: 'Sin horario' }}</strong>
                        </div>

                        <div class="col-md-6 info-item">
                            <span>Direccion</span>
                            <strong>{{ $pedido->direccion_entrega ?: 'No aplica' }}</strong>
                        </div>

                        <div class="col-12 info-item mb-0">
                            <span>Notas del cliente</span>
                            <strong>{{ $pedido->notas_cliente ?: 'Sin notas adicionales' }}</strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card card-resumen shadow-sm mb-4">
                <div class="card-header">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-receipt mr-2"></i>
                        Resumen
                    </h3>
                </div>

                <div class="card-body">
                    <div class="resumen-line">
                        <span>Subtotal</span>
                        <strong>${{ number_format((float) $pedido->subtotal, 2) }}</strong>
                    </div>

                    <div class="resumen-line">
                        <span>Anticipo solicitado {{ number_format((float) $pedido->porcentaje_anticipo, 0) }}%</span>
                        <strong>${{ number_format((float) $pedido->anticipo, 2) }}</strong>
                    </div>

                    <div class="resumen-line">
                        <span>Anticipo pagado</span>
                        <strong class="text-success">${{ number_format($anticipoPagado, 2) }}</strong>
                    </div>

                    <div class="resumen-line">
                        <span>Saldo pendiente</span>
                        <strong>${{ number_format($saldoPendiente, 2) }}</strong>
                    </div>

                    <div class="resumen-total">
                        <span>Total</span>
                        <strong>${{ number_format((float) $pedido->total, 2) }}</strong>
                    </div>

                    <div class="status-box mt-3">
                        <span>Pago</span>
                        <strong>{{ $pedido->estado_pago }}</strong>
                    </div>

                    <div class="status-box mt-2">
                        <span>Pedido</span>
                        <strong>{{ $estadoActual }}</strong>
                    </div>
                </div>
            </div>

            <div class="card card-resumen shadow-sm">
                <div class="card-header">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-sync-alt mr-2"></i>
                        Actualizar estado
                    </h3>
                </div>

                <form method="POST" action="{{ route('pedidos-app.estado', $pedido->id_pedido_app) }}">
                    @csrf
                    @method('PATCH')

                    <div class="card-body">
                        <div class="form-group">
                            <label>Tipo de entrega</label>
                            <input type="text" class="form-control" value="{{ $pedido->tipo_entrega }}" readonly>
                        </div>

                        <div class="form-group">
                            <label for="estado_pedido">Estado del pedido</label>
                            <select id="estado_pedido" name="estado_pedido" class="form-control"
                                    required {{ $puedeCambiar ? '' : 'disabled' }}>
                                @foreach($opciones as $estado)
                                    <option value="{{ $estado }}" {{ old('estado_pedido', $estadoActual) === $estado ? 'selected' : '' }}>
                                        {{ $estado }}
                                    </option>
                                @endforeach
                            </select>
                            @if($estadoActual === 'Pendiente de pago')
                                <small class="form-text text-warning">
                                    El pedido no puede prepararse hasta que Mercado Pago confirme el anticipo.
                                    Solo puedes cancelarlo.
                                </small>
                            @elseif($esFinal)
                                <small class="form-text text-muted">Este pedido ya está finalizado.</small>
                            @elseif($siguiente)
                                <small class="form-text text-muted">
                                    Siguiente estado: <strong>{{ $siguiente }}</strong>.
                                    También puedes cancelar el pedido.
                                </small>
                            @elseif(!$esDomicilio && !$esTienda)
                                <small class="form-text text-danger">Tipo de entrega no reconocido.</small>
                            @endif
                        </div>

                        <div class="form-group">
                            <label>Estado del anticipo</label>
                            <input type="text" class="form-control" value="{{ $pedido->estado_pago }}" readonly>
                            <small class="form-text text-muted">
                                El estado del pago se actualiza desde el proceso de pagos, no desde este formulario.
                            </small>
                        </div>

                        <div class="form-group">
                            <label>Método de anticipo</label>
                            <input type="text" class="form-control"
                                   value="{{ $pedido->metodo_anticipo ?: 'No especificado' }}" readonly>
                        </div>

                        <div class="form-group mb-0">
                            <label>Referencia del pago</label>
                            <input type="text" class="form-control"
                                   value="{{ $pedido->referencia_pago ?: 'Sin referencia' }}" readonly>
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="submit" class="btn btn-guardar btn-block" {{ $puedeCambiar ? '' : 'disabled' }}>
                            <i class="fas fa-save mr-1"></i>
                            Guardar nuevo estado
                        </button>
                    </div>
                </form>
            </div>

            <div class="card card-resumen shadow-sm mt-4">
                <div class="card-header">
                    <h3 class="card-title mb-0">
                        <i class="fab fa-whatsapp mr-2 text-success"></i>
                        Avisar al cliente por WhatsApp
                    </h3>
                </div>
                <div class="card-body">
                    @if(!$whatsappAutorizado)
                        <div class="alert alert-warning mb-0">
                            Este cliente no autorizó recibir avisos por WhatsApp al realizar el pedido.
                            No se habilita el envío del mensaje.
                        </div>
                    @elseif(!$enlaceWhatsapp)
                        <div class="alert alert-warning mb-0">
                            El número del cliente no tiene un formato mexicano válido.
                            Revisa el teléfono antes de enviar un aviso.
                        </div>
                    @else
                        <p class="text-muted mb-3">
                            Abre el chat del cliente con el folio y el estado actual del pedido ya escritos.
                        </p>
                        <a href="{{ $enlaceWhatsapp }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="btn btn-whatsapp-7h btn-block">
                            <i class="fab fa-whatsapp mr-2"></i>
                            Enviar por WhatsApp
                        </a>
                        <small class="d-block text-muted mt-2">
                            Debes presionar «Enviar» en WhatsApp para completar el aviso.
                            No se enviará ningún mensaje automáticamente.
                        </small>
                    @endif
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
            radial-gradient(circle at top right, rgba(178, 13, 18, .08), transparent 34%),
            linear-gradient(180deg, #fffaf3 0%, #f3eee8 100%);
    }

    .pedido-hero {
        background:
            linear-gradient(135deg, rgba(122, 11, 11, .96), rgba(33, 24, 21, .94)),
            url("{{ asset('img/logo-7h-full.jpg') }}");
        background-size: cover;
        background-position: center;
        color: #fff;
        border-radius: 12px;
        overflow: hidden;
    }

    .pedido-hero .card-body {
        padding: 1.55rem 1.7rem;
    }

    .pedido-logo {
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

    .pedido-logo img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        display: block;
    }

    .pedido-label {
        display: inline-block;
        color: #f3c27c;
        font-weight: 900;
        letter-spacing: .08em;
        text-transform: uppercase;
        font-size: .78rem;
        margin-bottom: .25rem;
    }

    .pedido-title {
        font-size: 1.9rem;
        font-weight: 900;
    }

    .pedido-text {
        color: rgba(255, 255, 255, .88);
        font-weight: 600;
    }

    .btn-volver,
    .btn-guardar {
        min-height: 44px;
        border-radius: 10px;
        font-weight: 900;
    }

    .btn-volver {
        background: rgba(255, 255, 255, .12);
        color: #fff;
        border: 1px solid rgba(255, 255, 255, .24);
    }

    .btn-volver:hover {
        background: #fff;
        color: var(--rojo-7h);
    }

    .btn-guardar {
        background: var(--rojo-7h);
        border-color: var(--rojo-7h);
        color: #fff;
    }

    .btn-guardar:hover {
        background: #90090d;
        border-color: #90090d;
        color: #fff;
    }

    .card-pedido,
    .card-resumen {
        border: 0;
        border-radius: 12px;
        overflow: hidden;
    }

    .card-pedido .card-header,
    .card-resumen .card-header {
        background: #fff;
        border-bottom: 1px solid rgba(33, 24, 21, .08);
        padding: 1rem 1.15rem;
    }

    .card-pedido .card-title,
    .card-resumen .card-title {
        font-weight: 900;
        color: var(--carbon-7h);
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

    .money-main {
        color: var(--rojo-7h);
        font-weight: 900;
    }

    .info-item {
        margin-bottom: 1rem;
    }

    .info-item span {
        display: block;
        color: var(--gris-7h);
        font-size: .8rem;
        text-transform: uppercase;
        letter-spacing: .04em;
        font-weight: 900;
        margin-bottom: .2rem;
    }

    .info-item strong {
        color: var(--carbon-7h);
        font-weight: 800;
    }

    .resumen-line,
    .resumen-total {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: .75rem 0;
        border-bottom: 1px solid rgba(33, 24, 21, .08);
    }

    .resumen-line span,
    .resumen-total span {
        color: var(--gris-7h);
        font-weight: 800;
    }

    .resumen-line strong {
        color: var(--carbon-7h);
        font-weight: 900;
    }

    .resumen-total {
        border-bottom: 0;
        margin-top: .25rem;
        background: var(--marfil-7h);
        border-radius: 12px;
        padding: 1rem;
    }

    .resumen-total strong {
        color: var(--rojo-7h);
        font-size: 1.35rem;
        font-weight: 900;
    }

    .status-box {
        background: #fff;
        border: 1px solid rgba(33, 24, 21, .08);
        border-radius: 12px;
        padding: .85rem 1rem;
    }

    .status-box span {
        display: block;
        color: var(--gris-7h);
        font-size: .75rem;
        text-transform: uppercase;
        letter-spacing: .04em;
        font-weight: 900;
    }

    .status-box strong {
        color: var(--rojo-7h);
        font-weight: 900;
    }
    .btn-whatsapp-7h {
        background: #168b58;
        border-color: #168b58;
        color: #fff;
        border-radius: 10px;
        min-height: 44px;
        font-weight: 800;
    }

    .btn-whatsapp-7h:hover,
    .btn-whatsapp-7h:focus {
        background: #107247;
        border-color: #107247;
        color: #fff;
    }
</style>
@endsection
