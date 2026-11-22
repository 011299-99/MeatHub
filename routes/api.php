
<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AppCatalogoController;
use App\Http\Controllers\Api\AppPedidoController;
use App\Http\Controllers\Api\AppAuthController;
use App\Http\Controllers\Api\AppPagoController;
use App\Http\Controllers\Api\AppMercadoPagoWebhookController;
use App\Http\Controllers\Api\AppRecuperacionInvitadoController;
use App\Http\Controllers\Api\AppRecuperacionClienteController;


// ========================================
// RECUPERACION DE CONTRASEÑA
// ========================================

Route::post(
    '/recuperar-contrasena/solicitar',
    [
        AppRecuperacionClienteController::class,
        'solicitarCodigo'
    ]
)->middleware('throttle:5,1');

Route::post(
    '/recuperar-contrasena/restablecer',
    [
        AppRecuperacionClienteController::class,
        'restablecer'
    ]
)->middleware('throttle:8,1');

// ========================================
// API - CARNICERIA 7 HERMANOS
// ========================================

Route::prefix('app')->group(function () {

    // ====================================
    // CATALOGO
    // ====================================

    Route::get(
        '/catalogo',
        [AppCatalogoController::class, 'index']
    );

    Route::get(
        '/productos/{producto}',
        [AppCatalogoController::class, 'producto']
    );

    // ====================================
    // CLIENTES
    // ====================================

    Route::prefix('clientes')->group(function () {

        Route::post(
            '/registro',
            [AppAuthController::class, 'registro']
        )->middleware('throttle:5,1');

        Route::post(
            '/login',
            [AppAuthController::class, 'login']
        )->middleware('throttle:5,1');

        Route::middleware('auth:sanctum')
            ->group(function () {

                Route::get(
                    '/perfil',
                    [AppAuthController::class, 'perfil']
                );

                Route::post(
                    '/logout',
                    [AppAuthController::class, 'logout']
                );
            });
    });

    // ====================================
    // PEDIDOS DE INVITADOS Y REGISTRADOS
    // ====================================

    Route::post(
        '/pedidos/invitado',
        [AppPedidoController::class, 'storeInvitado']
    )->middleware('throttle:10,1');

    Route::post(
        '/pedidos/cliente',
        [AppPedidoController::class, 'storeCliente']
    )->middleware([
        'auth:sanctum',
        'throttle:10,1'
    ]);

    // ====================================
    // MIS PEDIDOS - CLIENTES REGISTRADOS
    // ====================================

    Route::get(
        '/pedidos/mis-pedidos',
        [AppPedidoController::class, 'misPedidos']
    )->middleware([
        'auth:sanctum',
        'throttle:30,1'
    ]);

    Route::get(
        '/pedidos/mis-pedidos/{id}',
        [AppPedidoController::class, 'detalleCliente']
    )
        ->whereNumber('id')
        ->middleware([
            'auth:sanctum',
            'throttle:30,1'
        ]);

    // ====================================
    // SEGUIMIENTO SEGURO DE INVITADOS
    // ====================================

    Route::post(
        '/pedidos/invitado/seguimiento',
        [AppPedidoController::class, 'detalleInvitado']
    )->middleware('throttle:10,1');

    // ====================================
    // RECUPERAR ACCESO POR CORREO
    // ====================================

    Route::post(
        '/pedidos/invitado/correo/solicitar',
        [
            AppRecuperacionInvitadoController::class,
            'solicitarCodigo'
        ]
    )->middleware('throttle:3,1');

    Route::post(
        '/pedidos/invitado/correo/verificar',
        [
            AppRecuperacionInvitadoController::class,
            'verificarCodigo'
        ]
    )->middleware('throttle:10,1');

    // ====================================
    // CONSULTA PUBLICA POR FOLIO
    // ====================================

    // Debe estar después de las rutas
    // anteriores para evitar conflictos.

    Route::get(
        '/pedidos/{folio}',
        [AppPedidoController::class, 'consultar']
    )->middleware('throttle:10,1');

    // ====================================
    // MERCADO PAGO
    // ====================================

    Route::prefix('pagos')->group(function () {

        // Iniciar pago de cliente registrado

        Route::post(
            '/cliente/{id}/iniciar',
            [AppPagoController::class, 'iniciarCliente']
        )
            ->whereNumber('id')
            ->middleware([
                'auth:sanctum',
                'throttle:5,1'
            ]);

        // Iniciar pago de invitado

        Route::post(
            '/invitado/iniciar',
            [AppPagoController::class, 'iniciarInvitado']
        )->middleware('throttle:5,1');

        // Estado de pago registrado

        Route::get(
            '/cliente/{id}/estado',
            [AppPagoController::class, 'estadoCliente']
        )
            ->whereNumber('id')
            ->middleware([
                'auth:sanctum',
                'throttle:30,1'
            ]);

        // Estado de pago invitado

        Route::post(
            '/invitado/estado',
            [AppPagoController::class, 'estadoInvitado']
        )->middleware('throttle:15,1');

        // Webhook de Mercado Pago

        Route::post(
            '/webhook',
            [
                AppMercadoPagoWebhookController::class,
                'recibir'
            ]
        );
    });
});
