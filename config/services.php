<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Third Party Services
    |--------------------------------------------------------------------------
    |
    | This file is for storing the credentials for third party services such
    | as Mailgun, Postmark, AWS and more. This file provides the de facto
    | location for this type of information, allowing packages to have
    | a conventional file to locate the various service credentials.
    |
    */

    // ========================================
    // POSTMARK
    // ========================================

    'postmark' => [
        'token' => env('POSTMARK_TOKEN'),
    ],

    // ========================================
    // AMAZON SES
    // ========================================

    'ses' => [
        'key' => env('AWS_ACCESS_KEY_ID'),
        'secret' => env('AWS_SECRET_ACCESS_KEY'),
        'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
    ],

    // ========================================
    // RESEND
    // ========================================

    'resend' => [
        'key' => env('RESEND_KEY'),
    ],

    // ========================================
    // SLACK
    // ========================================

    'slack' => [
        'notifications' => [
            'bot_user_oauth_token' => env('SLACK_BOT_USER_OAUTH_TOKEN'),
            'channel' => env('SLACK_BOT_USER_DEFAULT_CHANNEL'),
        ],
    ],

    // ========================================
    // MERCADO PAGO - CARNICERIA 7 HERMANOS
    // ========================================

    'mercadopago' => [

        // Ambiente de prueba o produccion
        'mode' => env('MERCADOPAGO_MODE', 'test'),

        // Token privado de Mercado Pago
        'access_token' => env('MERCADOPAGO_ACCESS_TOKEN'),

        // Clave publica de Mercado Pago
        'public_key' => env('MERCADOPAGO_PUBLIC_KEY'),

        // Direccion de la API
        'base_url' => 'https://api.mercadopago.com',

        // Moneda utilizada
        'currency' => 'MXN',


'webhook_secret' => env('MERCADOPAGO_WEBHOOK_SECRET'),


    ],

];
