<?php

namespace App\Services;

use App\Models\PedidoApp;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Ramsey\Uuid\Uuid;
use RuntimeException;

class MercadoPagoService
{
    // Plazo contado desde la fecha de creación del pedido.
    public const PLAZO_PAGO_MINUTOS = 30;

    public static function plazoVencido(PedidoApp $pedido): bool
    {
        // Si el pedido no tiene fecha válida, impedir iniciar un cobro.
        if (empty($pedido->fecha_pedido)) {
            return true;
        }

        return Carbon::parse($pedido->fecha_pedido)
            ->addMinutes(self::PLAZO_PAGO_MINUTOS)
            ->lessThanOrEqualTo(now());
    }

    // ========================================
    // CONFIGURACION DE MERCADO PAGO
    // ========================================

    private function accessToken(): string
    {
        $token = (string) config('services.mercadopago.access_token', '');

        if (trim($token) === '') {
            throw new RuntimeException('Falta configurar el Access Token de Mercado Pago.');
        }

        return $token;
    }

    private function baseUrl(): string
    {
        return rtrim(
            (string) config('services.mercadopago.base_url', 'https://api.mercadopago.com'),
            '/'
        );
    }

    // ========================================
    // CALCULAR ANTICIPO DEL 30 %
    // ========================================

    public function calcularAnticipo(PedidoApp $pedido): string
    {
        // El monto se obtiene del pedido guardado en Laravel, nunca de Android.
        $total = (float) $pedido->total;

        if (!is_finite($total) || $total <= 0) {
            throw new RuntimeException('El pedido no tiene un total válido.');
        }

        $totalCentavos = (int) round($total * 100);
        $anticipoCentavos = (int) round($totalCentavos * 0.30);

        if ($anticipoCentavos < 1) {
            throw new RuntimeException('El anticipo calculado no es válido.');
        }

        return number_format($anticipoCentavos / 100, 2, '.', '');
    }

    // ========================================
    // CREAR ORDEN DE PAGO
    // ========================================

    public function crearOrdenAnticipo(PedidoApp $pedido): array
    {
        if (self::plazoVencido($pedido)) {
            throw new RuntimeException('El plazo de 30 minutos para pagar ha vencido.');
        }

        if (!$pedido->anticipo_elegido) {
            throw new RuntimeException('Este pedido no requiere anticipo.');
        }

        if ($pedido->estado_pedido !== PedidoApp::ESTADO_PENDIENTE_PAGO) {
            throw new RuntimeException('El pedido no está pendiente de pago.');
        }

        if ((float) $pedido->anticipo_pagado > 0) {
            throw new RuntimeException('Este pedido ya tiene un anticipo registrado.');
        }

        if (!empty($pedido->pago_externo_id)) {
            throw new RuntimeException(
                'El pedido ya tiene una orden de pago. Consulta su estado antes de crear otra.'
            );
        }

        $correo = trim((string) $pedido->correo_cliente);

        if (!filter_var($correo, FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException('El correo del cliente no es válido.');
        }

        $anticipo = $this->calcularAnticipo($pedido);

        $idempotencyKey = (string) Uuid::uuid5(
            Uuid::NAMESPACE_URL,
            implode('|', [
                (string) config('app.key'),
                (string) config('services.mercadopago.mode', 'test'),
                'carniceria-7h-anticipo',
                (string) $pedido->id_pedido_app,
            ])
        );

        $datos = [
            'type' => 'online',
            'processing_mode' => 'manual',
            'total_amount' => $anticipo,
            'external_reference' => $pedido->folio,
            'description' => 'Anticipo del pedido ' . $pedido->folio,
            'payer' => ['email' => $correo],
            'items' => [[
                'title' => 'Anticipo 30% - Carniceria 7 Hermanos',
                'unit_price' => $anticipo,
                'quantity' => 1,
            ]],
        ];

        $respuesta = Http::acceptJson()
            ->withToken($this->accessToken())
            ->withHeaders(['X-Idempotency-Key' => $idempotencyKey])
            ->connectTimeout(10)
            ->timeout(25)
            ->post($this->baseUrl() . '/v1/orders', $datos);

        if (!$respuesta->successful()) {
            throw new RuntimeException(
                'Mercado Pago no pudo crear la orden. Código HTTP: ' . $respuesta->status()
            );
        }

        $resultado = $respuesta->json();

        if (!is_array($resultado)) {
            throw new RuntimeException('Mercado Pago devolvió una respuesta inválida.');
        }

        $ordenId = $resultado['id'] ?? null;
        $checkoutUrl = $resultado['checkout_url'] ?? null;

        if (
            !is_string($ordenId) ||
            $ordenId === '' ||
            !is_string($checkoutUrl) ||
            !filter_var($checkoutUrl, FILTER_VALIDATE_URL) ||
            parse_url($checkoutUrl, PHP_URL_SCHEME) !== 'https'
        ) {
            throw new RuntimeException(
                'Mercado Pago no devolvió una orden o dirección de pago válida.'
            );
        }

        return [
            'orden_id' => $ordenId,
            'checkout_url' => $checkoutUrl,
            'estado' => $resultado['status'] ?? 'created',
            'folio' => $pedido->folio,
            'anticipo' => $anticipo,
            'moneda' => $resultado['currency'] ?? 'MXN',
        ];
    }

    // ========================================
    // CONSULTAR ORDEN EN MERCADO PAGO
    // ========================================

    public function consultarOrden(string $ordenId): array
    {
        $this->validarOrdenId($ordenId);

        $respuesta = Http::acceptJson()
            ->withToken($this->accessToken())
            ->connectTimeout(10)
            ->timeout(25)
            ->get($this->baseUrl() . '/v1/orders/' . rawurlencode($ordenId));

        if (!$respuesta->successful()) {
            throw new RuntimeException(
                'No se pudo consultar la orden en Mercado Pago. Código HTTP: ' . $respuesta->status()
            );
        }

        $resultado = $respuesta->json();

        if (!is_array($resultado)) {
            throw new RuntimeException('Mercado Pago devolvió datos inválidos.');
        }

        return $resultado;
    }

    // ========================================
    // CANCELAR ORDEN NO PAGADA POR API
    // ========================================

    public function cancelarOrden(string $ordenId): array
    {
        $this->validarOrdenId($ordenId);

        // Idempotencia: repetir la misma cancelación no debe crear otra operación.
        $idempotencyKey = (string) Uuid::uuid5(
            Uuid::NAMESPACE_URL,
            implode('|', [
                (string) config('app.key'),
                (string) config('services.mercadopago.mode', 'test'),
                'carniceria-7h-cancelar-orden',
                $ordenId,
            ])
        );

        // La API de Mercado Pago recibe POST sin cuerpo.
        $respuesta = Http::acceptJson()
            ->withToken($this->accessToken())
            ->withHeaders(['X-Idempotency-Key' => $idempotencyKey])
            ->connectTimeout(10)
            ->timeout(25)
            ->send(
                'POST',
                $this->baseUrl() . '/v1/orders/' . rawurlencode($ordenId) . '/cancel'
            );

        // Solo HTTP 200 confirma cancelación síncrona.
        // HTTP 202 u otros códigos NO son cancelación final.
        if ($respuesta->status() !== 200) {
            throw new RuntimeException(
                'Mercado Pago no confirmó la cancelación. HTTP: ' . $respuesta->status()
            );
        }

        $resultado = $respuesta->json();

        if (
            !is_array($resultado) ||
            ($resultado['id'] ?? null) !== $ordenId ||
            !in_array(strtolower((string) ($resultado['status'] ?? '')), ['canceled', 'cancelled'], true)
        ) {
            throw new RuntimeException('La cancelación de la orden no pudo confirmarse.');
        }

        return $resultado;
    }

    private function validarOrdenId(string $ordenId): void
    {
        if (!preg_match('/^[A-Za-z0-9_-]{1,120}$/', $ordenId)) {
            throw new RuntimeException('El identificador de la orden no es válido.');
        }
    }
}
