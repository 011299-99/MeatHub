<?php

namespace App\Http\Controllers;

use App\Models\PedidoApp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class PedidoAppController extends Controller
{
    // ========================================
    // SEGURIDAD
    // ========================================

    public function __construct()
    {
        $this->middleware('auth');
    }

    // ========================================
    // LISTADO DE PEDIDOS
    // ========================================

    public function index()
    {
        // No mostrar solicitudes que todavía
        // necesitan pagar el anticipo.

        $pedidos = PedidoApp::withCount('detalles')
            ->where(
                'estado_pedido',
                '!=',
                PedidoApp::ESTADO_PENDIENTE_PAGO
            )
            ->orderBy('id_pedido_app', 'desc')
            ->get();

        return view(
            'pedidos_app.index',
            compact('pedidos')
        );
    }

    // ========================================
    // DETALLE DEL PEDIDO
    // ========================================

    public function show(PedidoApp $pedidoApp)
    {
        $pedidoApp->load([
            'cliente',
            'detalles.producto',
            'pagos',
        ]);

        return view('pedidos_app.show', [
            'pedido' => $pedidoApp,
        ]);
    }

    // ========================================
    // COMPATIBILIDAD CON ESTADOS ANTERIORES
    // ========================================

    private function normalizarEstado(
        string $estado,
        PedidoApp $pedido
    ): string {

        $estado = trim($estado);

        if ($estado === 'En preparacion') {
            return PedidoApp::ESTADO_PREPARACION;
        }

        if ($estado === 'Confirmado') {
            return PedidoApp::ESTADO_RECIBIDO;
        }

        if ($estado === 'Listo para entregar') {
            return $pedido->esDomicilio()
                ? PedidoApp::ESTADO_ENVIADO
                : PedidoApp::ESTADO_LISTO_RECOGER;
        }

        return $estado;
    }

    // ========================================
    // FLUJO SEGUN TIPO DE ENTREGA
    // ========================================

    private function flujoEstados(
        PedidoApp $pedido
    ): array {

        if ($pedido->esDomicilio()) {
            return [
                PedidoApp::ESTADO_RECIBIDO,
                PedidoApp::ESTADO_PREPARACION,
                PedidoApp::ESTADO_ENVIADO,
                PedidoApp::ESTADO_ENTREGADO,
            ];
        }

        if ($pedido->esRecogerEnTienda()) {
            return [
                PedidoApp::ESTADO_RECIBIDO,
                PedidoApp::ESTADO_PREPARACION,
                PedidoApp::ESTADO_LISTO_RECOGER,
                PedidoApp::ESTADO_ENTREGADO,
            ];
        }

        return [];
    }

    // ========================================
    // VALIDAR CAMBIOS
    // ========================================

    private function validarCambio(
        PedidoApp $pedido,
        string $nuevoEstado
    ): void {

        $actual = $this->normalizarEstado(
            (string) $pedido->estado_pedido,
            $pedido
        );

        $flujo = $this->flujoEstados($pedido);

        if (empty($flujo)) {
            throw ValidationException::withMessages([
                'estado_pedido' =>
                    'El tipo de entrega no está configurado.',
            ]);
        }

        if ($actual === $nuevoEstado) {
            return;
        }

        // No permitir cambios en pedidos finalizados.
        if (
            in_array(
                $actual,
                [
                    PedidoApp::ESTADO_CANCELADO,
                    PedidoApp::ESTADO_ENTREGADO,
                ],
                true
            )
        ) {
            throw ValidationException::withMessages([
                'estado_pedido' =>
                    'El pedido ya está finalizado.',
            ]);
        }

        // ====================================
        // PENDIENTE DE ANTICIPO
        // ====================================

        if (
            $actual ===
            PedidoApp::ESTADO_PENDIENTE_PAGO
        ) {

            // Solo Mercado Pago puede confirmar
            // el anticipo mediante su webhook.
            // Se permite cancelar la solicitud.

            if (
                $nuevoEstado !==
                PedidoApp::ESTADO_CANCELADO
            ) {
                throw ValidationException::withMessages([
                    'estado_pedido' =>
                        'No puedes confirmar este pedido '
                        . 'hasta que Mercado Pago verifique '
                        . 'el anticipo.',
                ]);
            }

            return;
        }

        // Permitir cancelar pedidos activos.
        if (
            $nuevoEstado ===
            PedidoApp::ESTADO_CANCELADO
        ) {
            return;
        }

        // ====================================
        // AVANZAR ESTADO
        // ====================================

        $posicion = array_search(
            $actual,
            $flujo,
            true
        );

        if ($posicion === false) {
            throw ValidationException::withMessages([
                'estado_pedido' =>
                    'El estado actual no es válido.',
            ]);
        }

        $siguiente = $flujo[
            $posicion + 1
        ] ?? null;

        if ($nuevoEstado !== $siguiente) {
            throw ValidationException::withMessages([
                'estado_pedido' =>
                    'Debes continuar con el estado: '
                    . ($siguiente ?? 'Ninguno') . '.',
            ]);
        }
    }

    // ========================================
    // ACTUALIZAR ESTADO
    // ========================================

    public function actualizarEstado(
        Request $request,
        PedidoApp $pedidoApp
    ) {

        $datos = $request->validate([
            'estado_pedido' =>
                'required|string|max:40',

            'estado_pago' =>
                'nullable|string|max:30',

            'metodo_anticipo' =>
                'nullable|string|max:50',

            'referencia_pago' =>
                'nullable|string|max:120',
        ]);

        $resultado = DB::transaction(
            function () use ($pedidoApp, $datos) {

                // Evitar conflictos si Mercado Pago
                // actualiza el pedido al mismo tiempo.

                $pedido = PedidoApp::query()
                    ->whereKey($pedidoApp->getKey())
                    ->lockForUpdate()
                    ->firstOrFail();

                // =================================
                // PROTEGER INFORMACION FINANCIERA
                // =================================

                $estadoPagoEnviado = trim(
                    (string) (
                        $datos['estado_pago'] ?? ''
                    )
                );

                if (
                    $estadoPagoEnviado !== '' &&
                    $estadoPagoEnviado !==
                        (string) $pedido->estado_pago
                ) {
                    throw ValidationException::withMessages([
                        'estado_pago' =>
                            'El estado del pago debe '
                            . 'verificarse mediante el '
                            . 'proceso de pagos.',
                    ]);
                }

                $nuevoEstado = $this->normalizarEstado(
                    $datos['estado_pedido'],
                    $pedido
                );

                $estadoAnterior = $this->normalizarEstado(
                    (string) $pedido->estado_pedido,
                    $pedido
                );

                $this->validarCambio(
                    $pedido,
                    $nuevoEstado
                );

                // Evitar actualizaciones repetidas.
                if ($estadoAnterior === $nuevoEstado) {
                    return [
                        'cambio' => false,
                        'anterior' => $estadoAnterior,
                        'nuevo' => $nuevoEstado,
                        'anticipo_pagado' =>
                            (float) $pedido->anticipo_pagado,
                    ];
                }

                // =================================
                // GUARDAR ESTADO DEL PEDIDO
                // =================================

                $pedido->update([
                    'estado_pedido' => $nuevoEstado,
                    'fecha_actualizacion_estado' => now(),
                ]);

                // No modificar:
                // estado_pago
                // anticipo_pagado
                // saldo_pendiente
                // pago_externo_id

                return [
                    'cambio' => true,
                    'anterior' => $estadoAnterior,
                    'nuevo' => $nuevoEstado,
                    'anticipo_pagado' =>
                        (float) $pedido->anticipo_pagado,
                ];
            }
        );

        // ========================================
        // REGISTRAR CAMBIO
        // ========================================

        if ($resultado['cambio']) {
            Log::info(
                'Estado de pedido app actualizado',
                [
                    'id_pedido_app' =>
                        $pedidoApp->id_pedido_app,
                    'estado_anterior' =>
                        $resultado['anterior'],
                    'estado_nuevo' =>
                        $resultado['nuevo'],
                ]
            );
        }

        // ========================================
        // RESPUESTAS
        // ========================================

        if (!$resultado['cambio']) {
            return redirect()
                ->route(
                    'pedidos-app.show',
                    $pedidoApp->id_pedido_app
                )
                ->with(
                    'success',
                    'El pedido ya tenía ese estado.'
                );
        }

        // Si había dinero pagado,
        // cancelar no significa reembolsar.

        if (
            $resultado['nuevo'] ===
                PedidoApp::ESTADO_CANCELADO &&
            $resultado['anticipo_pagado'] > 0
        ) {
            return redirect()
                ->route(
                    'pedidos-app.show',
                    $pedidoApp->id_pedido_app
                )
                ->with(
                    'warning',
                    'Pedido cancelado. Revisa '
                    . 'el reembolso del anticipo.'
                );
        }

        return redirect()
            ->route(
                'pedidos-app.show',
                $pedidoApp->id_pedido_app
            )
            ->with(
                'success',
                'Estado actualizado a: '
                . $resultado['nuevo'] . '.'
            );
    }
}
