<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PedidoApp;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;

class AppRecuperacionInvitadoController extends Controller
{
    // ========================================
    // SOLICITAR CODIGO POR CORREO
    // ========================================

    public function solicitarCodigo(
        Request $request
    ): JsonResponse {

        $datos = $request->validate([
            'folio' => 'required|string|max:40',
        ]);

        $folio = strtoupper(
            trim($datos['folio'])
        );

        // No informar si el pedido existe,
        // para proteger los datos del cliente.

        $mensajeGenerico =
            'Si existe un pedido de invitado con ese folio, '
            . 'enviaremos un código al correo utilizado en la compra.';

        // Límite adicional por folio.

        $limite = 'recuperar-invitado:'
            . hash('sha256', $folio);

        if (
            RateLimiter::tooManyAttempts(
                $limite,
                3
            )
        ) {
            return $this->sinCache([
                'ok' => true,
                'mensaje' => $mensajeGenerico,
            ]);
        }

        RateLimiter::hit(
            $limite,
            15 * 60
        );

        // Buscar solamente pedidos
        // realizados como invitado.

        $pedido = PedidoApp::query()
            ->where('folio', $folio)
            ->where('tipo_cliente', 'Invitado')
            ->whereNull('fecha_borrado')
            ->first();

        if (
            !$pedido ||
            !filter_var(
                $pedido->correo_cliente,
                FILTER_VALIDATE_EMAIL
            ) ||
            empty($pedido->token_seguimiento)
        ) {

            return $this->sinCache([
                'ok' => true,
                'mensaje' => $mensajeGenerico,
            ]);
        }

        $codigo = sprintf(
            '%06d',
            random_int(0, 999999)
        );

        $ahora = now();

        // Cada nuevo código reemplaza
        // al anterior y dura 10 minutos.

        try {

            DB::table(
                'accesos_invitado_correo'
            )->upsert([
                [
                    'folio' => $folio,
                    'codigo_hash' =>
                        Hash::make($codigo),

                    'intentos' => 0,

                    'expira_en' =>
                        $ahora->copy()->addMinutes(10),

                    'created_at' => $ahora,
                    'updated_at' => $ahora,
                ],
            ], [
                'folio'
            ], [
                'codigo_hash',
                'intentos',
                'expira_en',
                'updated_at'
            ]);

            Mail::raw(
                "Tu código para consultar el pedido "
                . "{$folio} es: {$codigo}\n\n"
                . "Es válido durante 10 minutos. "
                . "Si no lo solicitaste, ignora este mensaje.\n"
                . "Carnicería 7 Hermanos",

                function ($mail) use ($pedido): void {

                    $mail
                        ->to($pedido->correo_cliente)
                        ->subject(
                            'Código de seguimiento - '
                            . 'Carnicería 7 Hermanos'
                        );
                }
            );

        } catch (\Throwable $e) {

            // No registrar el código privado
            // ni el token de seguimiento.

            Log::warning(
                'No se pudo entregar correo de seguimiento de invitado',
                [
                    'pedido_id' =>
                        $pedido->id_pedido_app,

                    'clase_error' =>
                        get_class($e),
                ]
            );
        }

        return $this->sinCache([
            'ok' => true,
            'mensaje' => $mensajeGenerico,
        ]);
    }

    // ========================================
    // VERIFICAR CODIGO DEL CORREO
    // ========================================

    public function verificarCodigo(
        Request $request
    ): JsonResponse {

        $datos = $request->validate([
            'folio' => 'required|string|max:40',

            'codigo' => [
                'required',
                'string',
                'regex:/^\d{6}$/'
            ],
        ]);

        $folio = strtoupper(
            trim($datos['folio'])
        );

        $resultado = DB::transaction(
            function () use ($folio, $datos) {

                $acceso = DB::table(
                    'accesos_invitado_correo'
                )
                    ->where('folio', $folio)
                    ->lockForUpdate()
                    ->first();

                if (
                    !$acceso ||
                    Carbon::parse(
                        $acceso->expira_en
                    )->isPast() ||
                    (int) $acceso->intentos >= 5
                ) {
                    return null;
                }

                // Comprobar código cifrado.

                if (
                    !Hash::check(
                        $datos['codigo'],
                        $acceso->codigo_hash
                    )
                ) {

                    DB::table(
                        'accesos_invitado_correo'
                    )
                        ->where('folio', $folio)
                        ->update([
                            'intentos' =>
                                ((int) $acceso->intentos) + 1,

                            'updated_at' => now(),
                        ]);

                    return null;
                }

                $pedido = PedidoApp::query()
                    ->where('folio', $folio)
                    ->where('tipo_cliente', 'Invitado')
                    ->whereNull('fecha_borrado')
                    ->first();

                if (
                    !$pedido ||
                    empty($pedido->token_seguimiento)
                ) {
                    return null;
                }

                // El código solo puede
                // utilizarse una vez.

                DB::table(
                    'accesos_invitado_correo'
                )
                    ->where('folio', $folio)
                    ->delete();

                return [
                    'folio' => $folio,

                    'token_seguimiento' =>
                        $pedido->token_seguimiento,
                ];
            }
        );

        if (!$resultado) {

            return $this->sinCache([
                'ok' => false,

                'mensaje' =>
                    'Código incorrecto, vencido '
                    . 'o sin intentos disponibles. '
                    . 'Solicita uno nuevo si es necesario.',
            ], 422);
        }

        return $this->sinCache([
            'ok' => true,

            'mensaje' =>
                'Correo verificado. '
                . 'Puedes consultar el pedido.',

            'data' => $resultado,
        ]);
    }

    // ========================================
    // RESPUESTAS SIN CACHE
    // ========================================

    private function sinCache(
        array $contenido,
        int $estado = 200
    ): JsonResponse {

        return response()
            ->json($contenido, $estado)
            ->header(
                'Cache-Control',
                'private, no-store, max-age=0'
            )
            ->header(
                'Pragma',
                'no-cache'
            );
    }
}
