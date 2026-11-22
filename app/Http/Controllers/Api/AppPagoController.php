<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ClienteApp;
use App\Models\PedidoApp;
use App\Services\MercadoPagoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Laravel\Sanctum\PersonalAccessToken;

class AppPagoController extends Controller
{
    // ========================================
    // COMPROBAR CLIENTE REGISTRADO
    // ========================================

    private function clienteAutorizado(
        Request $request
    ): ?ClienteApp {

        $cliente = $request->user();

        if (
            !($cliente instanceof ClienteApp) ||
            !($cliente->currentAccessToken()
                instanceof PersonalAccessToken) ||
            !$cliente->tokenCan('cliente') ||
            $cliente->estado !== 'Activo' ||
            $cliente->fecha_borrado !== null
        ) {
            return null;
        }

        return $cliente;
    }

    // ========================================
    // BUSCAR PEDIDO DEL CLIENTE REGISTRADO
    // ========================================

    private function buscarPedidoCliente(
        ClienteApp $cliente,
        int $id
    ): ?PedidoApp {

        return PedidoApp::query()
            ->where('id_pedido_app', $id)
            ->where(
                'id_cliente_app',
                $cliente->id_cliente_app
            )
            ->where('tipo_cliente', 'Registrado')
            ->first();
    }

    // ========================================
    // BUSCAR PEDIDO DEL INVITADO
    // ========================================

    private function buscarPedidoInvitado(
        string $folio,
        string $tokenSeguimiento
    ): ?PedidoApp {

        return PedidoApp::query()
            ->where('folio', $folio)
            ->where(
                'token_seguimiento',
                $tokenSeguimiento
            )
            ->where('tipo_cliente', 'Invitado')
            ->first();
    }

    // ========================================
    // INICIAR PAGO DE CLIENTE REGISTRADO
    // ========================================

    public function iniciarCliente(
        Request $request,
        int $id,
        MercadoPagoService $mercadoPago
    ) {

        $cliente = $this->clienteAutorizado(
            $request
        );

        if (!$cliente) {
            return response()->json([
                'ok' => false,
                'mensaje' =>
                    'No tienes permiso para realizar este pago.',
            ], 403);
        }

        $pedido = $this->buscarPedidoCliente(
            $cliente,
            $id
        );

        if (!$pedido) {
            return response()->json([
                'ok' => false,
                'mensaje' => 'Pedido no encontrado.',
            ], 404);
        }

        return $this->iniciarAnticipo(
            $pedido,
            $mercadoPago
        );
    }

    // ========================================
    // INICIAR PAGO DE CLIENTE INVITADO
    // ========================================

    public function iniciarInvitado(
        Request $request,
        MercadoPagoService $mercadoPago
    ) {

        $datos = $request->validate([
            'folio' => 'required|string|max:40',
            'token_seguimiento' =>
                'required|string|size:64',
        ]);

        $pedido = $this->buscarPedidoInvitado(
            $datos['folio'],
            $datos['token_seguimiento']
        );

        if (!$pedido) {
            return response()->json([
                'ok' => false,
                'mensaje' => 'Pedido no encontrado.',
            ], 404);
        }

        return $this->iniciarAnticipo(
            $pedido,
            $mercadoPago
        );
    }

    // ========================================
    // CONSULTAR ESTADO DE CLIENTE REGISTRADO
    // ========================================

    public function estadoCliente(
        Request $request,
        int $id
    ) {

        $cliente = $this->clienteAutorizado(
            $request
        );

        if (!$cliente) {
            return response()->json([
                'ok' => false,
                'mensaje' =>
                    'No tienes permiso para consultar este pedido.',
            ], 403);
        }

        $pedido = $this->buscarPedidoCliente(
            $cliente,
            $id
        );

        if (!$pedido) {
            return response()->json([
                'ok' => false,
                'mensaje' => 'Pedido no encontrado.',
            ], 404);
        }

        return $this->responderEstadoPedido(
            $pedido
        );
    }

    // ========================================
    // CONSULTAR ESTADO DE CLIENTE INVITADO
    // ========================================

    public function estadoInvitado(
        Request $request
    ) {

        // El folio no basta para consultar.
        // Se necesita el token privado
        // que Laravel generó para el invitado.

        $datos = $request->validate([
            'folio' => 'required|string|max:40',
            'token_seguimiento' =>
                'required|string|size:64',
        ]);

        $pedido = $this->buscarPedidoInvitado(
            $datos['folio'],
            $datos['token_seguimiento']
        );

        if (!$pedido) {
            return response()->json([
                'ok' => false,
                'mensaje' => 'Pedido no encontrado.',
            ], 404);
        }

        return $this->responderEstadoPedido(
            $pedido
        );
    }

    // ========================================
    // RESPUESTA DEL ESTADO REAL DEL PEDIDO
    // ========================================

    private function responderEstadoPedido(
        PedidoApp $pedido
    ) {

        $estado = (string) $pedido->estado_pedido;

        // Comparar importes en centavos.
        $anticipoEsperado = (int) round(
            (float) $pedido->anticipo * 100
        );

        $anticipoPagado = (int) round(
            (float) $pedido->anticipo_pagado * 100
        );

        // El anticipo solo se considera
        // verificado si Laravel registró
        // su comprobación de pago.

        $anticipoConfirmado =
            (bool) $pedido->anticipo_elegido &&
            $pedido->pago_verificado_en !== null &&
            $anticipoEsperado > 0 &&
            $anticipoPagado >= $anticipoEsperado;

        // El invitado o registrado con
        // anticipo continúa pendiente
        // hasta que el webhook confirme.

        $pagoRequerido =
            (bool) $pedido->anticipo_elegido &&
            $estado ===
                PedidoApp::ESTADO_PENDIENTE_PAGO;

        // Un pedido activo ya puede ser
        // atendido por la carnicería.

        $pedidoConfirmado = in_array(
            $estado,
            [
                PedidoApp::ESTADO_RECIBIDO,
                PedidoApp::ESTADO_PREPARACION,
                PedidoApp::ESTADO_LISTO_RECOGER,
                PedidoApp::ESTADO_ENVIADO,
                PedidoApp::ESTADO_ENTREGADO,
            ],
            true
        );

        $mensaje = 'Estado consultado correctamente.';

        if ($pagoRequerido) {

            $mensaje =
                'El pedido sigue pendiente de anticipo.';

        } elseif ($estado ===
            PedidoApp::ESTADO_CANCELADO) {

            $mensaje =
                'El pedido fue cancelado.';

        } elseif ($pedidoConfirmado) {

            $mensaje =
                'El pedido está confirmado.';
        }

        return response()->json([
            'ok' => true,

            'mensaje' => $mensaje,

            'data' => [
                'id_pedido_app' =>
                    $pedido->id_pedido_app,

                'folio' =>
                    $pedido->folio,

                'tipo_cliente' =>
                    $pedido->tipo_cliente,

                'tipo_entrega' =>
                    $pedido->tipo_entrega,

                'total' =>
                    (float) $pedido->total,

                'subtotal' =>
                    (float) $pedido->subtotal,

                'porcentaje_anticipo' =>
                    (float) $pedido->porcentaje_anticipo,

                'anticipo' =>
                    (float) $pedido->anticipo,

                'anticipo_elegido' =>
                    (bool) $pedido->anticipo_elegido,

                'anticipo_pagado' =>
                    (float) $pedido->anticipo_pagado,

                'saldo_pendiente' =>
                    (float) $pedido->saldo_pendiente,

                'restante' =>
                    (float) $pedido->restante,

                'estado_pago' =>
                    $pedido->estado_pago,

                'estado_pedido' =>
                    $estado,

                'pago_requerido' =>
                    $pagoRequerido,

                'anticipo_confirmado' =>
                    $anticipoConfirmado,

                'pedido_confirmado' =>
                    $pedidoConfirmado,

                'pago_verificado_en' =>
                    $pedido->pago_verificado_en,
            ],
        ])
        ->header(
            'Cache-Control',
            'private, no-store, max-age=0'
        )
        ->header(
            'Pragma',
            'no-cache'
        );
    }

    // ========================================
    // BLOQUEAR EL PEDIDO Y COMPROBAR LOS 30 MINUTOS
    // ========================================

    private function iniciarAnticipo(
        PedidoApp $pedido,
        MercadoPagoService $mercadoPago
    ) {
        try {
            return DB::transaction(function () use ($pedido, $mercadoPago) {
                // El comando de vencimiento y el webhook usan este bloqueo.
                // Evita que se cree un checkout mientras se cancela el pedido.
                $pedidoActual = PedidoApp::query()
                    ->where('id_pedido_app', $pedido->id_pedido_app)
                    ->lockForUpdate()
                    ->first();

                if (!$pedidoActual || $pedidoActual->fecha_borrado !== null) {
                    return response()->json([
                        'ok' => false,
                        'mensaje' => 'Pedido no encontrado.',
                    ], 404);
                }

                if (MercadoPagoService::plazoVencido($pedidoActual)) {
                    return response()->json([
                        'ok' => false,
                        'mensaje' => 'El plazo de 30 minutos para pagar el anticipo venció.',
                    ], 409);
                }

                return $this->iniciarAnticipoBloqueado($pedidoActual, $mercadoPago);
            }, 1);
        } catch (\Throwable $e) {
            Log::error('No se pudo bloquear o iniciar el pago', [
                'pedido_id' => $pedido->id_pedido_app,
                'tipo_error' => get_class($e),
            ]);
            return response()->json([
                'ok' => false,
                'mensaje' => 'No se pudo preparar el pago. Intenta nuevamente.',
            ], 503);
        }
    }

    // ========================================
    // PREPARAR COBRO DEL ANTICIPO (PEDIDO BLOQUEADO)
    // ========================================

    private function iniciarAnticipoBloqueado(
        PedidoApp $pedido,
        MercadoPagoService $mercadoPago
    ) {

        // ====================================
        // VALIDAR ESTADO DEL PEDIDO
        // ====================================

        if (
            $pedido->estado_pedido !==
            PedidoApp::ESTADO_PENDIENTE_PAGO
        ) {
            return response()->json([
                'ok' => false,
                'mensaje' =>
                    'Este pedido no está pendiente de pago.',
            ], 409);
        }

        // ====================================
        // REVISAR ELECCION DE ANTICIPO
        // ====================================

        if (!$pedido->anticipo_elegido) {
            return response()->json([
                'ok' => false,
                'mensaje' =>
                    'Este pedido no tiene un anticipo seleccionado.',
            ], 409);
        }

        // ====================================
        // EVITAR COBROS REPETIDOS
        // ====================================

        if (
            (float) $pedido->anticipo_pagado > 0
        ) {
            return response()->json([
                'ok' => false,
                'mensaje' =>
                    'Este pedido ya tiene un anticipo registrado.',
            ], 409);
        }

        try {

            $anticipo = $mercadoPago
                ->calcularAnticipo($pedido);

            // ====================================
            // REUTILIZAR ORDEN EXISTENTE
            // ====================================

            if (!empty($pedido->pago_externo_id)) {

                $orden = $mercadoPago->consultarOrden(
                    $pedido->pago_externo_id
                );

                // Comprobar que la orden corresponde
                // al pedido correcto.

                if (
                    (string) (
                        $orden['external_reference'] ?? ''
                    ) !== (string) $pedido->folio
                ) {
                    throw new \RuntimeException(
                        'La orden no corresponde al pedido.'
                    );
                }

                // Comprobar el importe y moneda.

                $montoOrden = (int) round(
                    (float) (
                        $orden['total_amount'] ?? 0
                    ) * 100
                );

                $montoEsperado = (int) round(
                    (float) $anticipo * 100
                );

                if (
                    $montoOrden !== $montoEsperado ||
                    ($orden['currency'] ?? '') !== 'MXN'
                ) {
                    throw new \RuntimeException(
                        'Los importes de la orden no coinciden.'
                    );
                }

                $estado = strtolower(
                    (string) (
                        $orden['status'] ?? ''
                    )
                );

                // No abrir de nuevo una orden
                // que ya terminó.

                if (
                    in_array(
                        $estado,
                        [
                            'processed',
                            'closed',
                            'canceled',
                            'cancelled',
                            'failed',
                            'refunded',
                        ],
                        true
                    )
                ) {
                    return response()->json([
                        'ok' => false,
                        'mensaje' =>
                            'La orden ya tiene un resultado. '
                            . 'Estamos verificando el pago.',
                    ], 409);
                }

                $ordenId =
                    $pedido->pago_externo_id;

                $checkoutUrl =
                    $orden['checkout_url'] ?? null;

            } else {

                // ====================================
                // CREAR ORDEN EN MERCADO PAGO
                // ====================================

                $orden = $mercadoPago
                    ->crearOrdenAnticipo($pedido);

                $ordenId =
                    $orden['orden_id'];

                $checkoutUrl =
                    $orden['checkout_url'];

                // Registrar la orden creada.
                // Todavía no está pagada.

                $pedido->update([
                    'proveedor_pago' =>
                        'Mercado Pago',

                    'pago_externo_id' =>
                        $ordenId,

                    'metodo_anticipo' =>
                        'Mercado Pago',

                    'estado_pago' =>
                        'Pendiente',
                ]);
            }

            // ====================================
            // VALIDAR ENLACE DE PAGO
            // ====================================

            if (
                !is_string($checkoutUrl) ||
                !filter_var(
                    $checkoutUrl,
                    FILTER_VALIDATE_URL
                ) ||
                parse_url(
                    $checkoutUrl,
                    PHP_URL_SCHEME
                ) !== 'https'
            ) {
                throw new \RuntimeException(
                    'Mercado Pago no proporcionó '
                    . 'una dirección válida de pago.'
                );
            }

            // ====================================
            // RESPUESTA PARA ANDROID
            // ====================================

            return response()->json([
                'ok' => true,

                'mensaje' =>
                    'Orden de anticipo preparada correctamente.',

                'data' => [
                    'id_pedido_app' =>
                        $pedido->id_pedido_app,

                    'folio' =>
                        $pedido->folio,

                    'orden_id' =>
                        $ordenId,

                    'checkout_url' =>
                        $checkoutUrl,

                    'anticipo' =>
                        (float) $anticipo,

                    'moneda' =>
                        'MXN',

                    'estado_pago' =>
                        'Pendiente',
                ],
            ]);

        } catch (\Throwable $e) {

            Log::error(
                'Error al iniciar anticipo Mercado Pago',
                [
                    'id_pedido_app' =>
                        $pedido->id_pedido_app,

                    'mensaje' =>
                        $e->getMessage(),
                ]
            );

            return response()->json([
                'ok' => false,

                'mensaje' =>
                    'No se pudo preparar el pago. '
                    . 'Intenta nuevamente más tarde.',
            ], 502);
        }
    }
}
