<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PedidoApp;
use App\Services\MercadoPagoService;
use App\Services\CorreoPedidoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AppMercadoPagoWebhookController extends Controller
{
    // ========================================
    // RECIBIR NOTIFICACION DE MERCADO PAGO
    // ========================================

    public function recibir(
        Request $request,
        MercadoPagoService $mercadoPago
    ): JsonResponse {

        // ====================================
        // OBTENER CLAVE SECRETA
        // ====================================

        $secret = trim(
            (string) config(
                'services.mercadopago.webhook_secret',
                ''
            )
        );

        if ($secret === '') {

            Log::warning(
                'Webhook de Mercado Pago sin clave configurada.'
            );

            return response()->json([
                'ok' => false,
                'mensaje' => 'Webhook no configurado.',
            ], 503);
        }

        // ====================================
        // OBTENER ID DE LA ORDEN
        // ====================================

        $query = $request->query();

        // PHP puede convertir "data.id" a "data_id".
        $ordenId = $query['data.id']
            ?? $query['data_id']
            ?? null;

        if (
            !is_string($ordenId) ||
            !preg_match(
                '/^[A-Za-z0-9_-]{1,120}$/',
                $ordenId
            )
        ) {

            return response()->json([
                'ok' => false,
                'mensaje' => 'Identificador inválido.',
            ], 400);
        }

        // ====================================
        // VALIDAR FIRMA DEL WEBHOOK
        // ====================================

        if (!$this->firmaValida(
            $request,
            $ordenId,
            $secret
        )) {

            Log::warning(
                'Firma inválida en webhook de Mercado Pago.'
            );

            return response()->json([
                'ok' => false,
                'mensaje' => 'Notificación no autorizada.',
            ], 401);
        }

        // ====================================
        // VALIDAR TIPO DE NOTIFICACION
        // ====================================

        if (
            $request->input('type') !== 'order'
        ) {

            return response()->json([
                'ok' => true,
                'mensaje' => 'Evento ignorado.',
            ]);
        }

        $idCuerpo = $request->input('data.id');

        if (
            !is_string($idCuerpo) ||
            $idCuerpo !== $ordenId
        ) {

            return response()->json([
                'ok' => false,
                'mensaje' =>
                    'Los identificadores no coinciden.',
            ], 400);
        }

        // ====================================
        // CONSULTAR ORDEN REAL
        // ====================================

        try {

            $orden = $mercadoPago->consultarOrden(
                $ordenId
            );

        } catch (\Throwable $e) {

            Log::error(
                'Error consultando orden de Mercado Pago',
                [
                    'orden_id' => $ordenId,
                    'error' => $e->getMessage(),
                ]
            );

            return response()->json([
                'ok' => false,
                'mensaje' =>
                    'No se pudo verificar la orden.',
            ], 503);
        }

        // ====================================
        // VERIFICAR PAGO APROBADO
        // ====================================

        $estado = (string) (
            $orden['status'] ?? ''
        );

        $detalleEstado = (string) (
            $orden['status_detail'] ?? ''
        );

        // Solo confirmar pagos acreditados.
        if (
            $estado !== 'processed' ||
            $detalleEstado !== 'accredited'
        ) {

            return response()->json([
                'ok' => true,
                'mensaje' =>
                    'La orden todavía no tiene un pago acreditado.',
            ]);
        }

        // ====================================
        // VALIDAR DATOS DE LA ORDEN
        // ====================================

        $folio = (string) (
            $orden['external_reference'] ?? ''
        );

        $moneda = (string) (
            $orden['currency'] ?? ''
        );

        $totalOrden = $orden['total_amount'] ?? null;
        $totalPagado = $orden['total_paid_amount'] ?? null;

        if (
            $folio === '' ||
            $moneda !== 'MXN' ||
            !is_numeric($totalOrden) ||
            !is_numeric($totalPagado)
        ) {

            Log::warning(
                'Orden de Mercado Pago con datos incompletos.',
                ['orden_id' => $ordenId]
            );

            return response()->json([
                'ok' => false,
                'mensaje' =>
                    'No se pudieron comprobar los importes.',
            ], 422);
        }

        // ====================================
        // ACTUALIZAR PEDIDO EN MYSQL
        // ====================================

        try {

            $resultado = DB::transaction(
                function () use (
                    $ordenId,
                    $folio,
                    $totalOrden,
                    $totalPagado
                ) {

                    $pedido = PedidoApp::where(
                        'pago_externo_id',
                        $ordenId
                    )
                        ->where('folio', $folio)
                        ->lockForUpdate()
                        ->first();

                    if (!$pedido) {

                        throw new \RuntimeException(
                            'No se encontró el pedido asociado a la orden.'
                        );
                    }

                    // =================================
                    // COMPROBAR ANTICIPO SELECCIONADO
                    // =================================

                    if (!$pedido->anticipo_elegido) {

                        Log::warning(
                            'Orden sin anticipo seleccionado.',
                            ['pedido' => $pedido->folio]
                        );

                        return 'ignorado';
                    }

                    // =================================
                    // CALCULAR IMPORTE ESPERADO
                    // =================================

                    $totalCentavos = (int) round(
                        (float) $pedido->total * 100
                    );

                    $anticipoCentavos = (int) round(
                        $totalCentavos * 0.30
                    );

                    $ordenCentavos = (int) round(
                        (float) $totalOrden * 100
                    );

                    $pagadoCentavos = (int) round(
                        (float) $totalPagado * 100
                    );

                    // Comprobar el anticipo del 30%.
                    if (
                        $anticipoCentavos <= 0 ||
                        $ordenCentavos !== $anticipoCentavos ||
                        $pagadoCentavos !== $anticipoCentavos
                    ) {

                        Log::warning(
                            'Importe de anticipo incorrecto.',
                            [
                                'pedido' => $pedido->folio,
                                'esperado_centavos' =>
                                    $anticipoCentavos,
                                'pagado_centavos' =>
                                    $pagadoCentavos,
                            ]
                        );

                        return 'importe_incorrecto';
                    }

                    // =================================
                    // EVITAR PROCESAR DOS VECES
                    // =================================

                    if (
                        (float) $pedido->anticipo_pagado > 0
                    ) {
                        return 'ya_procesado';
                    }

                    // No confirmar pedidos cancelados.
                    if (
                        $pedido->estado_pedido !==
                        PedidoApp::ESTADO_PENDIENTE_PAGO
                    ) {

                        return 'estado_no_permitido';
                    }

                    // =================================
                    // REGISTRAR ANTICIPO
                    // =================================

                    $anticipoReal =
                        $anticipoCentavos / 100;

                    $saldoCentavos =
                        $totalCentavos - $anticipoCentavos;

                    $saldoReal =
                        $saldoCentavos / 100;

                    $pedido->update([

                        'anticipo_pagado' =>
                            $anticipoReal,

                        'saldo_pendiente' =>
                            $saldoReal,

                        'restante' =>
                            $saldoReal,

                        'metodo_anticipo' =>
                            'Mercado Pago',

                        'referencia_pago' =>
                            $ordenId,

                        'proveedor_pago' =>
                            'Mercado Pago',

                        'estado_pago' =>
                            'Anticipo pagado',

                        'pago_verificado_en' =>
                            now(),

                        'estado_pedido' =>
                            PedidoApp::ESTADO_RECIBIDO,

                        'fecha_actualizacion_estado' =>
                            now(),
                    ]);

                    return 'confirmado';
                }
            );

            if ($resultado === 'importe_incorrecto') {

                return response()->json([
                    'ok' => false,
                    'mensaje' =>
                        'El anticipo no coincide con el pedido.',
                ], 422);
            }

            // ====================================
            // ENVIAR CONFIRMACION POR CORREO
            // ====================================

            // El correo se registra DESPUES de
            // confirmar la transaccion en MySQL.
            //
            // Si Mercado Pago repite el webhook,
            // el servicio evita generar un segundo
            // aviso del mismo tipo.

            if (in_array(
                $resultado,
                ['confirmado', 'ya_procesado'],
                true
            )) {

                try {

                    $pedidoConfirmado = PedidoApp::query()
                        ->where(
                            'pago_externo_id',
                            $ordenId
                        )
                        ->where('folio', $folio)
                        ->first();

                    if (
                        $pedidoConfirmado &&
                        $pedidoConfirmado->pago_verificado_en !== null &&
                        (float) $pedidoConfirmado->anticipo_pagado > 0
                    ) {

                        app(
                            CorreoPedidoService::class
                        )->registrarYEnviar(
                            (int) $pedidoConfirmado->id_pedido_app,
                            'confirmacion'
                        );
                    }

                } catch (\Throwable $errorCorreo) {

                    // Un problema con el correo
                    // no invalida un pago acreditado.

                    Log::warning(
                        'No se pudo registrar correo de compra confirmada',
                        [
                            'orden_id' => $ordenId,
                            'error' =>
                                get_class($errorCorreo),
                        ]
                    );
                }
            }

            // ====================================
            // RESPONDER A MERCADO PAGO
            // ====================================

            return response()->json([
                'ok' => true,
                'resultado' => $resultado,
            ]);

        } catch (\Throwable $e) {

            Log::error(
                'Error procesando webhook de Mercado Pago',
                [
                    'orden_id' => $ordenId,
                    'error' => $e->getMessage(),
                ]
            );

            return response()->json([
                'ok' => false,
                'mensaje' =>
                    'Error procesando la notificación.',
            ], 503);
        }
    }

    // ========================================
    // COMPROBAR FIRMA DE MERCADO PAGO
    // ========================================

    private function firmaValida(
        Request $request,
        string $ordenId,
        string $secret
    ): bool {

        $firma = (string) $request->header(
            'x-signature',
            ''
        );

        $requestId = (string) $request->header(
            'x-request-id',
            ''
        );

        if (
            $firma === '' ||
            $requestId === ''
        ) {
            return false;
        }

        // ====================================
        // EXTRAER TIMESTAMP Y FIRMA
        // ====================================

        $partes = [];

        foreach (explode(',', $firma) as $parte) {

            $datos = explode(
                '=',
                trim($parte),
                2
            );

            if (count($datos) === 2) {

                $partes[trim($datos[0])] =
                    trim($datos[1]);
            }
        }

        $timestamp = $partes['ts'] ?? null;
        $firmaRecibida = $partes['v1'] ?? null;

        if (
            !is_string($timestamp) ||
            !ctype_digit($timestamp) ||
            !is_string($firmaRecibida) ||
            !preg_match(
                '/^[a-fA-F0-9]{64}$/',
                $firmaRecibida
            )
        ) {
            return false;
        }

        // ====================================
        // CONSTRUIR MENSAJE DE VALIDACION
        // ====================================

        $idFirma = strtolower($ordenId);

        $manifest =
            'id:' . $idFirma . ';' .
            'request-id:' . $requestId . ';' .
            'ts:' . $timestamp . ';';

        // ====================================
        // CALCULAR HMAC SHA256
        // ====================================

        $firmaCalculada = hash_hmac(
            'sha256',
            $manifest,
            $secret
        );

        return hash_equals(
            $firmaCalculada,
            strtolower($firmaRecibida)
        );
    }
}
