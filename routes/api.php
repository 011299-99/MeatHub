<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\AppCatalogoController;
use App\Http\Controllers\Api\AppPedidoController;
use App\Http\Controllers\Api\AppAuthController;
use App\Http\Controllers\Api\AppPagoController;
use App\Http\Controllers\Api\AppMercadoPagoWebhookController;

// ========================================
// API - CARNICERIA 7 HERMANOS
// ========================================

Route::prefix('app')->group(function () {


    // ========================================
    // CONSULTAR ESTADO DE PAGO
    // ========================================

    // Cliente registrado: requiere su sesión.
    Route::get(
        'pagos/cliente/{id}/estado',
        [AppPagoController::class, 'estadoCliente']
    )->middleware([
        'auth:sanctum',
        'throttle:30,1',
    ]);

    // Invitado: requiere folio y token privado.
    Route::post(
        'pagos/invitado/estado',
        [AppPagoController::class, 'estadoInvitado']
    )->middleware('throttle:15,1');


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

        Route::middleware('auth:sanctum')->group(function () {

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
    // PEDIDOS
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

    Route::get(
        '/pedidos/{folio}',
        [AppPedidoController::class, 'consultar']
    )->middleware('throttle:10,1');

    // ====================================
    // MERCADO PAGO
    // ====================================

    Route::prefix('pagos')->group(function () {

        // Iniciar anticipo de cliente registrado
        Route::post(
            '/cliente/{id}/iniciar',
            [AppPagoController::class, 'iniciarCliente']
        )
            ->whereNumber('id')
            ->middleware([
                'auth:sanctum',
                'throttle:5,1'
            ]);

        // Iniciar anticipo de invitado
        Route::post(
            '/invitado/iniciar',
            [AppPagoController::class, 'iniciarInvitado']
        )->middleware('throttle:5,1');

        // ====================================
        // WEBHOOK DE MERCADO PAGO
        // ====================================

        // No requiere inicio de sesión porque
        // Mercado Pago envía las notificaciones.
        //
        // El controlador comprueba la firma
        // secreta antes de procesar el pago.

        Route::post(
            '/webhook',
            [AppMercadoPagoWebhookController::class, 'recibir']
        );

    });

});
