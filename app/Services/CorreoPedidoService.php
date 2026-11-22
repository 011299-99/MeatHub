<?php

namespace App\Services;

use App\Mail\CorreoPedidoApp;
use App\Models\PedidoApp;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class CorreoPedidoService
{
    public function registrarYEnviar(
        int $pedidoId,
        string $tipo
    ): void {

        if (!in_array(
            $tipo,
            ['pendiente', 'confirmacion'],
            true
        )) {
            throw new \InvalidArgumentException(
                'Tipo de correo no permitido.'
            );
        }

        $ahora = now();

        DB::table('avisos_correo_pedidos')
            ->insertOrIgnore([
                'id_pedido_app' => $pedidoId,
                'tipo' => $tipo,
                'estado' => 'pendiente',
                'intentos' => 0,
                'created_at' => $ahora,
                'updated_at' => $ahora,
            ]);

        $this->enviar($pedidoId, $tipo);
    }

    public function enviar(
        int $pedidoId,
        string $tipo
    ): bool {

        // No marcar como enviado un mensaje
        // si solo estamos usando el mailer
        // de pruebas de Laravel.

        if (in_array(
            (string) config('mail.default'),
            ['log', 'array'],
            true
        )) {
            return false;
        }

        $ahora = now();

        // Evitar que dos procesos intenten
        // enviar simultáneamente el mismo aviso.

        $reclamados = DB::table(
            'avisos_correo_pedidos'
        )
            ->where('id_pedido_app', $pedidoId)
            ->where('tipo', $tipo)
            ->where('intentos', '<', 5)
            ->where(function ($consulta) use ($ahora) {

                $consulta->where(
                    function ($pendiente) use ($ahora) {

                        $pendiente
                            ->where('estado', 'pendiente')
                            ->where(function ($tiempo) use ($ahora) {

                                $tiempo
                                    ->whereNull('proximo_intento_en')
                                    ->orWhere(
                                        'proximo_intento_en',
                                        '<=',
                                        $ahora
                                    );
                            });
                    }
                )->orWhere(
                    function ($bloqueado) use ($ahora) {

                        $bloqueado
                            ->where('estado', 'procesando')
                            ->where(
                                'reservado_hasta',
                                '<=',
                                $ahora
                            );
                    }
                );
            })
            ->update([
                'estado' => 'procesando',
                'reservado_hasta' =>
                    $ahora->copy()->addMinutes(5),
                'intentos' => DB::raw('intentos + 1'),
                'updated_at' => $ahora,
            ]);

        if ($reclamados !== 1) {
            return false;
        }

        try {

            $pedido = PedidoApp::with('detalles')
                ->findOrFail($pedidoId);

            if (!filter_var(
                $pedido->correo_cliente,
                FILTER_VALIDATE_EMAIL
            )) {
                throw new \RuntimeException(
                    'El pedido no tiene correo válido.'
                );
            }

            // No enviar un aviso pendiente
            // si el pedido ya fue confirmado
            // o cancelado.

            if (
                $tipo === 'pendiente' &&
                $pedido->estado_pedido !==
                    PedidoApp::ESTADO_PENDIENTE_PAGO
            ) {

                DB::table('avisos_correo_pedidos')
                    ->where('id_pedido_app', $pedidoId)
                    ->where('tipo', $tipo)
                    ->update([
                        'estado' => 'omitido',
                        'reservado_hasta' => null,
                        'updated_at' => now(),
                    ]);

                return false;
            }

            // Confirmación con anticipo:
            // debe existir pago verificado.
            //
            // Confirmación sin anticipo:
            // el pedido ya fue recibido.

            if ($tipo === 'confirmacion') {

                $esSinAnticipo =
                    !(bool) $pedido->anticipo_elegido;

                $anticipoVerificado =
                    $pedido->pago_verificado_en !== null &&
                    (float) $pedido->anticipo_pagado > 0;

                if (
                    (
                        !$esSinAnticipo &&
                        !$anticipoVerificado
                    ) ||
                    $pedido->estado_pedido ===
                        PedidoApp::ESTADO_PENDIENTE_PAGO
                ) {

                    throw new \RuntimeException(
                        'Pedido aún no confirmado.'
                    );
                }
            }

            Mail::to($pedido->correo_cliente)
                ->send(
                    new CorreoPedidoApp(
                        $pedido,
                        $tipo
                    )
                );

            DB::table('avisos_correo_pedidos')
                ->where('id_pedido_app', $pedidoId)
                ->where('tipo', $tipo)
                ->update([
                    'estado' => 'enviado',
                    'enviado_en' => now(),
                    'reservado_hasta' => null,
                    'proximo_intento_en' => null,
                    'updated_at' => now(),
                ]);

            return true;

        } catch (\Throwable $e) {

            $intentos = (int) DB::table(
                'avisos_correo_pedidos'
            )
                ->where('id_pedido_app', $pedidoId)
                ->where('tipo', $tipo)
                ->value('intentos');

            DB::table('avisos_correo_pedidos')
                ->where('id_pedido_app', $pedidoId)
                ->where('tipo', $tipo)
                ->update([
                    'estado' => 'pendiente',
                    'reservado_hasta' => null,
                    'proximo_intento_en' =>
                        now()->addMinutes(
                            min(
                                60,
                                2 ** min(5, $intentos)
                            )
                        ),
                    'updated_at' => now(),
                ]);

            Log::warning(
                'Fallo al enviar correo de pedido',
                [
                    'pedido_id' => $pedidoId,
                    'tipo' => $tipo,
                    'error' => get_class($e),
                ]
            );

            return false;
        }
    }

    public function reintentar(
        int $limite = 20
    ): array {

        $ahora = now();

        $avisos = DB::table(
            'avisos_correo_pedidos'
        )
            ->where('intentos', '<', 5)
            ->where(function ($q) use ($ahora) {

                $q->where(
                    function ($pendiente) use ($ahora) {

                        $pendiente
                            ->where('estado', 'pendiente')
                            ->where(function ($tiempo) use ($ahora) {

                                $tiempo
                                    ->whereNull('proximo_intento_en')
                                    ->orWhere(
                                        'proximo_intento_en',
                                        '<=',
                                        $ahora
                                    );
                            });
                    }
                )->orWhere(
                    function ($procesando) use ($ahora) {

                        $procesando
                            ->where('estado', 'procesando')
                            ->where(
                                'reservado_hasta',
                                '<=',
                                $ahora
                            );
                    }
                );
            })
            ->orderBy('id')
            ->limit(max(1, min(100, $limite)))
            ->get([
                'id_pedido_app',
                'tipo'
            ]);

        $enviados = 0;

        foreach ($avisos as $aviso) {

            if ($this->enviar(
                (int) $aviso->id_pedido_app,
                $aviso->tipo
            )) {
                $enviados++;
            }
        }

        return [
            'revisados' => $avisos->count(),
            'enviados' => $enviados,
        ];
    }
}
