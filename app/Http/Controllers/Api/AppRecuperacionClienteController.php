<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ClienteApp;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;

class AppRecuperacionClienteController extends Controller
{
    // ========================================
    // SOLICITAR CODIGO DE RECUPERACION
    // ========================================

    public function solicitarCodigo(
        Request $request
    ): JsonResponse {

        $datos = $request->validate([
            'correo' => 'required|email|max:140'
        ]);

        $correo = strtolower(
            trim($datos['correo'])
        );

        $mensaje =
            'Si el correo pertenece a una cuenta registrada, '
            . 'recibirás un código para recuperar tu contraseña.';

        // Evitar solicitudes excesivas.
        $claveCorreo = 'recuperar-cliente-correo:'
            . hash('sha256', $correo);

        $claveIp = 'recuperar-cliente-ip:'
            . hash('sha256', (string) $request->ip());

        if (
            RateLimiter::tooManyAttempts($claveCorreo, 3) ||
            RateLimiter::tooManyAttempts($claveIp, 10)
        ) {
            return $this->respuesta([
                'ok' => true,
                'mensaje' => $mensaje
            ]);
        }

        RateLimiter::hit($claveCorreo, 900);
        RateLimiter::hit($claveIp, 900);

        // Buscar solamente clientes registrados,
        // activos y que tengan contraseña.

        $cliente = ClienteApp::query()
            ->where('correo', $correo)
            ->where('estado', 'Activo')
            ->whereNull('fecha_borrado')
            ->whereNotNull('contrasena')
            ->first();

        // No revelar si una cuenta existe.

        if (!$cliente) {
            return $this->respuesta([
                'ok' => true,
                'mensaje' => $mensaje
            ]);
        }

        // ========================================
        // GENERAR CODIGO DE SEIS DIGITOS
        // ========================================

        $codigo = sprintf(
            '%06d',
            random_int(0, 999999)
        );

        try {

            $ahora = now();

            DB::table('recuperaciones_clientes_app')
                ->upsert(
                    [
                        [
                            'correo' => $correo,
                            'codigo_hash' =>
                                Hash::make($codigo),

                            'intentos' => 0,

                            'expira_en' =>
                                $ahora->copy()->addMinutes(10),

                            'created_at' => $ahora,
                            'updated_at' => $ahora
                        ]
                    ],
                    ['correo'],
                    [
                        'codigo_hash',
                        'intentos',
                        'expira_en',
                        'updated_at'
                    ]
                );

            // ====================================
            // ENVIAR CODIGO POR GMAIL
            // ====================================

            $contenido =
                "Hola, {$cliente->nombre}.\n\n"
                . "Recibimos una solicitud para recuperar "
                . "tu contraseña de Carnicería 7 Hermanos.\n\n"
                . "Tu código de recuperación es: {$codigo}\n\n"
                . "Este código vence en 10 minutos.\n\n"
                . "Si no solicitaste este cambio, "
                . "puedes ignorar este mensaje.\n\n"
                . "Carnicería 7 Hermanos";

            Mail::raw(
                $contenido,
                function ($mail) use ($correo) {

                    $mail->to($correo)
                        ->subject(
                            'Recuperar contraseña - '
                            . 'Carnicería 7 Hermanos'
                        );
                }
            );

        } catch (\Throwable $e) {

            Log::warning(
                'Error enviando recuperación de contraseña',
                [
                    'clase_error' => get_class($e)
                ]
            );
        }

        return $this->respuesta([
            'ok' => true,
            'mensaje' => $mensaje
        ]);
    }

    // ========================================
    // RESTABLECER CONTRASEÑA
    // ========================================

    public function restablecer(
        Request $request
    ): JsonResponse {

        $datos = $request->validate([
            'correo' => 'required|email|max:140',

            'codigo' => [
                'required',
                'string',
                'regex:/^\d{6}$/'
            ],

            'contrasena' =>
                'required|string|min:8|max:72|confirmed'
        ]);

        $correo = strtolower(
            trim($datos['correo'])
        );

        // ========================================
        // VALIDAR CODIGO Y ACTUALIZAR
        // ========================================

        $actualizado = DB::transaction(
            function () use ($correo, $datos) {

                $registro = DB::table(
                    'recuperaciones_clientes_app'
                )
                    ->where('correo', $correo)
                    ->lockForUpdate()
                    ->first();

                if (!$registro) {
                    return false;
                }

                if (
                    now()->greaterThan(
                        $registro->expira_en
                    )
                ) {
                    return false;
                }

                if (
                    (int) $registro->intentos >= 5
                ) {
                    return false;
                }

                // =================================
                // VALIDAR CODIGO
                // =================================

                if (
                    !Hash::check(
                        $datos['codigo'],
                        $registro->codigo_hash
                    )
                ) {

                    DB::table(
                        'recuperaciones_clientes_app'
                    )
                        ->where('correo', $correo)
                        ->update([
                            'intentos' =>
                                (int) $registro->intentos + 1,

                            'updated_at' => now()
                        ]);

                    return false;
                }

                // =================================
                // OBTENER CLIENTE
                // =================================

                $cliente = ClienteApp::query()
                    ->where('correo', $correo)
                    ->where('estado', 'Activo')
                    ->whereNull('fecha_borrado')
                    ->whereNotNull('contrasena')
                    ->lockForUpdate()
                    ->first();

                if (!$cliente) {
                    return false;
                }

                // =================================
                // ACTUALIZAR CONTRASEÑA
                // =================================

                $cliente->contrasena = Hash::make(
                    $datos['contrasena']
                );

                $cliente->save();

                // Cerrar sesiones anteriores
                // si el modelo utiliza Sanctum.

                if (method_exists($cliente, 'tokens')) {
                    $cliente->tokens()->delete();
                }

                // El código solo sirve una vez.

                DB::table(
                    'recuperaciones_clientes_app'
                )
                    ->where('correo', $correo)
                    ->delete();

                return true;
            }
        );

        if (!$actualizado) {

            return $this->respuesta([
                'ok' => false,

                'mensaje' =>
                    'El código es incorrecto, venció '
                    . 'o superó el número de intentos. '
                    . 'Solicita uno nuevo.'
            ], 422);
        }

        return $this->respuesta([
            'ok' => true,

            'mensaje' =>
                'Tu contraseña se actualizó correctamente. '
                . 'Ya puedes iniciar sesión.'
        ]);
    }

    // ========================================
    // RESPUESTA SIN CACHE
    // ========================================

    private function respuesta(
        array $datos,
        int $codigo = 200
    ): JsonResponse {

        return response()
            ->json($datos, $codigo)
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
