<?php

namespace App\Console\Commands;

use App\Models\PedidoApp;
use App\Services\MercadoPagoService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class CancelarPedidosVencidos extends Command
{
    protected $signature = 'pedidos:cancelar-vencidos
        {--simular : Mostrar candidatos sin cancelar nada}
        {--limite=20 : Máximo de pedidos revisados por ejecución}';

    protected $description = 'Cancela pedidos pendientes con más de 30 minutos, verificando primero Mercado Pago';

    public function handle(MercadoPagoService $mercadoPago): int
    {
        $limite = max(1, min(100, (int) $this->option('limite')));
        $simular = (bool) $this->option('simular');
        $fechaLimite = now()->subMinutes(MercadoPagoService::PLAZO_PAGO_MINUTOS);

        // Nunca revisar pedidos sin anticipo, ya pagados, confirmados o cancelados.
        $ids = PedidoApp::query()
            ->where('estado_pedido', PedidoApp::ESTADO_PENDIENTE_PAGO)
            ->where('anticipo_elegido', true)
            ->whereNull('pago_verificado_en')
            ->where('anticipo_pagado', '<=', 0)
            ->whereNull('fecha_borrado')
            ->whereNotNull('fecha_pedido')
            ->where('fecha_pedido', '<=', $fechaLimite)
            ->orderBy('id_pedido_app')
            ->limit($limite)
            ->pluck('id_pedido_app');

        $resumen = [
            'revisados' => 0,
            'cancelados' => 0,
            'pospuestos' => 0,
            'errores' => 0,
        ];

        foreach ($ids as $id) {
            $resumen['revisados']++;

            if ($simular) {
                $pedido = PedidoApp::find($id);
                $this->line(
                    'SIMULACION: ' . ($pedido?->folio ?? $id)
                    . ' | orden: ' . ($pedido?->pago_externo_id ?: 'ninguna')
                );
                continue;
            }

            try {
                // Serializar cancelaciones, inicios de cobro y webhook usando
                // el mismo lockForUpdate sobre el registro del pedido.
                $resultado = DB::transaction(function () use ($id, $mercadoPago) {
                    $pedido = PedidoApp::query()
                        ->where('id_pedido_app', $id)
                        ->lockForUpdate()
                        ->first();

                    if (!$pedido || !$this->puedeRevisarse($pedido)) {
                        return 'pospuesto';
                    }

                    $ordenId = trim((string) $pedido->pago_externo_id);

                    // Sin orden registrada: ningún checkout quedó disponible
                    // al cliente desde el backend. El inicio de pago utiliza
                    // este mismo bloqueo y ya no podrá crearla tras vencer.
                    if ($ordenId === '') {
                        $this->marcarCancelado($pedido);
                        return 'cancelado';
                    }

                    // No cancelar localmente hasta tener certeza del estado remoto.
                    $orden = $mercadoPago->consultarOrden($ordenId);

                    if (!$this->ordenValida($pedido, $orden, $ordenId, $mercadoPago)) {
                        Log::warning('Orden de Mercado Pago no coincide con pedido vencido', [
                            'pedido_id' => $pedido->id_pedido_app,
                            'orden_id' => $ordenId,
                        ]);
                        return 'pospuesto';
                    }

                    if ($this->hayIndiciosDePago($orden)) {
                        // Nunca cancelar si hay un pago acreditado o en proceso.
                        // El webhook es quien registra la acreditación.
                        return 'pospuesto';
                    }

                    $estado = strtolower((string) ($orden['status'] ?? ''));

                    if (in_array($estado, ['canceled', 'cancelled'], true)) {
                        $this->marcarCancelado($pedido);
                        return 'cancelado';
                    }

                    if (!in_array($estado, ['created', 'action_required'], true)) {
                        // No intentar cancelar órdenes procesadas, en revisión,
                        // fallidas o con estados todavía no conciliados.
                        return 'pospuesto';
                    }

                    // La API de Mercado Pago cierra la orden primero.
                    // Solo una respuesta HTTP 200 con status=canceled permite
                    // marcar el pedido local como Cancelado.
                    $cancelacion = $mercadoPago->cancelarOrden($ordenId);

                    if (
                        ($cancelacion['id'] ?? null) !== $ordenId ||
                        !in_array(
                            strtolower((string) ($cancelacion['status'] ?? '')),
                            ['canceled', 'cancelled'],
                            true
                        ) ||
                        $this->hayIndiciosDePago($cancelacion)
                    ) {
                        return 'pospuesto';
                    }

                    $this->marcarCancelado($pedido);
                    return 'cancelado';
                }, 1);

                if ($resultado === 'cancelado') {
                    $resumen['cancelados']++;
                } else {
                    $resumen['pospuestos']++;
                }
            } catch (\Throwable $e) {
                // Si falla Mercado Pago, el pedido se mantiene pendiente.
                $resumen['errores']++;
                Log::warning('No se pudo verificar/cancelar pedido vencido', [
                    'pedido_id' => $id,
                    'tipo_error' => get_class($e),
                    'mensaje' => $e->getMessage(),
                ]);
            }
        }

        $this->info(
            ($simular ? 'SIMULACION | ' : '')
            . 'Revisados: ' . $resumen['revisados']
            . ' | Cancelados: ' . $resumen['cancelados']
            . ' | Pospuestos: ' . $resumen['pospuestos']
            . ' | Errores: ' . $resumen['errores']
        );

        return self::SUCCESS;
    }

    private function puedeRevisarse(PedidoApp $pedido): bool
    {
        return $pedido->estado_pedido === PedidoApp::ESTADO_PENDIENTE_PAGO
            && (bool) $pedido->anticipo_elegido
            && (float) $pedido->anticipo_pagado <= 0
            && $pedido->pago_verificado_en === null
            && $pedido->fecha_borrado === null
            && MercadoPagoService::plazoVencido($pedido);
    }

    private function ordenValida(
        PedidoApp $pedido,
        array $orden,
        string $ordenId,
        MercadoPagoService $mercadoPago
    ): bool {
        if (
            ($orden['id'] ?? null) !== $ordenId ||
            ($orden['external_reference'] ?? null) !== $pedido->folio ||
            ($orden['currency'] ?? null) !== 'MXN' ||
            !isset($orden['total_amount']) ||
            !is_numeric($orden['total_amount'])
        ) {
            return false;
        }

        $montoEsperado = (int) round((float) $mercadoPago->calcularAnticipo($pedido) * 100);
        $montoOrden = (int) round((float) $orden['total_amount'] * 100);

        return $montoEsperado === $montoOrden;
    }

    private function hayIndiciosDePago(array $orden): bool
    {
        $estado = strtolower((string) ($orden['status'] ?? ''));
        $detalle = strtolower((string) ($orden['status_detail'] ?? ''));

        if (in_array($estado, ['processed', 'processing', 'at_terminal'], true)) {
            return true;
        }

        if (in_array($detalle, ['accredited', 'waiting_capture', 'cancellation_requested'], true)) {
            return true;
        }

        // Cualquier importe pagado positivo impide cancelar.
        if (isset($orden['total_paid_amount'])) {
            if (!is_numeric($orden['total_paid_amount'])) {
                return true;
            }
            if ((float) $orden['total_paid_amount'] > 0) {
                return true;
            }
        }

        $pagos = $orden['transactions']['payments'] ?? [];
        if (!is_array($pagos)) {
            return true;
        }

        foreach ($pagos as $pago) {
            if (!is_array($pago)) {
                return true;
            }
            $estadoPago = strtolower((string) ($pago['status'] ?? ''));
            $detallePago = strtolower((string) ($pago['status_detail'] ?? ''));

            if (in_array($estadoPago, ['processed', 'processing', 'authorized', 'pending', 'in_process', 'in_progress', 'action_required'], true)) {
                return true;
            }

            if (
                in_array($detallePago, ['accredited', 'waiting_capture', 'cancellation_requested'], true) ||
                str_starts_with($detallePago, 'pending') ||
                str_starts_with($detallePago, 'waiting')
            ) {
                return true;
            }
        }

        return false;
    }

    private function marcarCancelado(PedidoApp $pedido): void
    {
        $pedido->update([
            'estado_pedido' => PedidoApp::ESTADO_CANCELADO,
            'estado_pago' => 'Cancelado',
            'fecha_actualizacion_estado' => now(),
        ]);
    }
}
