<?php

namespace App\Services;

use App\Models\PedidoApp;
use Illuminate\Support\Facades\Http;
use Ramsey\Uuid\Uuid;
use RuntimeException;

class MercadoPagoService
{
    // ========================================
    // CONFIGURACION DE MERCADO PAGO
    // ========================================

    private function accessToken(): string
    {
        $token = (string) config(
            'services.mercadopago.access_token',
            ''
        );

        if (trim($token) === '') {
            throw new RuntimeException(
                'Falta configurar el Access Token de Mercado Pago.'
            );
        }

        return $token;
    }

    private function baseUrl(): string
    {
        return rtrim(
            (string) config(
                'services.mercadopago.base_url',
                'https://api.mercadopago.com'
            ),
            '/'
        );
    }

    // ========================================
    // CALCULAR ANTICIPO DEL 30 %
    // ========================================

    public function calcularAnticipo(
        PedidoApp $pedido
    ): string {

        // El monto se obtiene del pedido
        // guardado en Laravel, nunca de Android.

        $total = (float) $pedido->total;

        if (!is_finite($total) || $total <= 0) {
            throw new RuntimeException(
                'El pedido no tiene un total válido.'
            );
        }

        $totalCentavos = (int) round(
            $total * 100
        );

        $anticipoCentavos = (int) round(
            $totalCentavos * 0.30
        );

        if ($anticipoCentavos < 1) {
            throw new RuntimeException(
                'El anticipo calculado no es válido.'
            );
        }

        return number_format(
            $anticipoCentavos / 100,
            2,
            '.',
            ''
        );
    }

    // ========================================
    // CREAR ORDEN DE PAGO
    // ========================================

    public function crearOrdenAnticipo(
        PedidoApp $pedido
    ): array {

        // Comprobar que el cliente eligió
        // pagar el anticipo.

        if (!$pedido->anticipo_elegido) {
            throw new RuntimeException(
                'Este pedido no requiere anticipo.'
            );
        }

        // Solo crear órdenes de pago para
        // pedidos pendientes de confirmación.

        if (
            $pedido->estado_pedido !==
            PedidoApp::ESTADO_PENDIENTE_PAGO
        ) {
            throw new RuntimeException(
                'El pedido no está pendiente de pago.'
            );
        }

        // Evitar cobrar dos veces un anticipo.

        if ((float) $pedido->anticipo_pagado > 0) {
            throw new RuntimeException(
                'Este pedido ya tiene un anticipo registrado.'
            );
        }

        // Si ya existe una orden en Mercado Pago,
        // primero debe consultarse su estado.

        if (!empty($pedido->pago_externo_id)) {
            throw new RuntimeException(
                'El pedido ya tiene una orden de pago. '
                . 'Consulta su estado antes de crear otra.'
            );
        }

        // Validar correo del cliente.

        $correo = trim(
            (string) $pedido->correo_cliente
        );

        if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException(
                'El correo del cliente no es válido.'
            );
        }

        // ====================================
        // IMPORTE DEL ANTICIPO
        // ====================================

        $anticipo = $this->calcularAnticipo(
            $pedido
        );

        // ====================================
        // IDENTIFICADOR DE LA OPERACION
        // ====================================

        // Misma llave para los reintentos
        // del mismo pedido.
        //
        // Esto ayuda a evitar órdenes duplicadas.

        $idempotencyKey = (string) Uuid::uuid5(
            Uuid::NAMESPACE_URL,
            implode('|', [
                (string) config('app.key'),
                (string) config(
                    'services.mercadopago.mode',
                    'test'
                ),
                'carniceria-7h-anticipo',
                (string) $pedido->id_pedido_app,
            ])
        );

        // ====================================
        // DATOS PARA MERCADO PAGO
        // ====================================

        $datos = [
            'type' => 'online',

            'processing_mode' => 'manual',

            'total_amount' => $anticipo,

            'external_reference' =>
                $pedido->folio,

            'description' =>
                'Anticipo del pedido '
                . $pedido->folio,

            'payer' => [
                'email' => $correo,
            ],

            'items' => [
                [
                    'title' =>
                        'Anticipo 30% - Carniceria 7 Hermanos',

                    'unit_price' => $anticipo,

                    'quantity' => 1,
                ],
            ],
        ];

        // ====================================
        // ENVIAR SOLICITUD A MERCADO PAGO
        // ====================================

        $respuesta = Http::acceptJson()
            ->withToken($this->accessToken())
            ->withHeaders([
                'X-Idempotency-Key' =>
                    $idempotencyKey,
            ])
            ->connectTimeout(10)
            ->timeout(25)
            ->post(
                $this->baseUrl() . '/v1/orders',
                $datos
            );

        // ====================================
        // REVISAR RESPUESTA
        // ====================================

        if (!$respuesta->successful()) {
            throw new RuntimeException(
                'Mercado Pago no pudo crear la orden. '
                . 'Código HTTP: '
                . $respuesta->status()
            );
        }

        $resultado = $respuesta->json();

        if (!is_array($resultado)) {
            throw new RuntimeException(
                'Mercado Pago devolvió una respuesta inválida.'
            );
        }

        $ordenId = $resultado['id'] ?? null;

        $checkoutUrl =
            $resultado['checkout_url'] ?? null;

        if (
            !is_string($ordenId) ||
            $ordenId === '' ||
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
            throw new RuntimeException(
                'Mercado Pago no devolvió una orden '
                . 'o dirección de pago válida.'
            );
        }

        // ====================================
        // RESPUESTA PARA EL CONTROLADOR
        // ====================================

        return [
            'orden_id' => $ordenId,

            'checkout_url' => $checkoutUrl,

            'estado' =>
                $resultado['status'] ?? 'created',

            'folio' =>
                $pedido->folio,

            'anticipo' => $anticipo,

            'moneda' =>
                $resultado['currency'] ?? 'MXN',
        ];
    }

    // ========================================
    // CONSULTAR ORDEN EN MERCADO PAGO
    // ========================================

    public function consultarOrden(
        string $ordenId
    ): array {

        // Evitar identificadores no válidos.

        if (
            !preg_match(
                '/^[A-Za-z0-9_-]{1,120}$/',
                $ordenId
            )
        ) {
            throw new RuntimeException(
                'El identificador de la orden no es válido.'
            );
        }

        $respuesta = Http::acceptJson()
            ->withToken($this->accessToken())
            ->connectTimeout(10)
            ->timeout(25)
            ->get(
                $this->baseUrl()
                . '/v1/orders/'
                . rawurlencode($ordenId)
            );

        if (!$respuesta->successful()) {
            throw new RuntimeException(
                'No se pudo consultar la orden '
                . 'en Mercado Pago. Código HTTP: '
                . $respuesta->status()
            );
        }

        $resultado = $respuesta->json();

        if (!is_array($resultado)) {
            throw new RuntimeException(
                'Mercado Pago devolvió datos inválidos.'
            );
        }

        return $resultado;
    }
}
