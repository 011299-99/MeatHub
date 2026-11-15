
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pedidos_app', function (Blueprint $table) {

            // ========================================
            // CONTROL DEL ANTICIPO
            // ========================================

            // Indica si el cliente eligio pagar anticipo.
            // Para invitados sera obligatorio.
            // Para registrados sera opcional.
            $table->boolean('anticipo_elegido')
                ->default(false);

            // Dinero realmente recibido y verificado.
            $table->decimal('anticipo_pagado', 10, 2)
                ->default(0);

            // Cantidad total que falta pagar.
            $table->decimal('saldo_pendiente', 10, 2)
                ->default(0);

            // ========================================
            // PAGO EN LINEA
            // ========================================

            // Ejemplo: Mercado Pago
            $table->string('proveedor_pago', 40)
                ->nullable();

            // Identificador del pago en el proveedor.
            $table->string('pago_externo_id', 120)
                ->nullable();

            // Fecha en que el servidor verifico el pago.
            $table->dateTime('pago_verificado_en')
                ->nullable();

            // ========================================
            // SEGUIMIENTO DE PEDIDOS
            // ========================================

            // Codigo privado para consultar pedidos
            // sin iniciar sesion.
            $table->string('token_seguimiento', 64)
                ->nullable()
                ->unique();

            // Fecha del ultimo cambio de estado.
            $table->dateTime('fecha_actualizacion_estado')
                ->nullable();

            // ========================================
            // NOTIFICACIONES WHATSAPP
            // ========================================

            // El cliente acepto recibir notificaciones.
            $table->boolean('whatsapp_autorizado')
                ->default(false);

            // Fecha del consentimiento.
            $table->dateTime('whatsapp_autorizado_en')
                ->nullable();
        });

        // ========================================
        // CONSERVAR PEDIDOS EXISTENTES
        // ========================================

        // Los pedidos anteriores no deben marcarse
        // automaticamente como pagados.
        //
        // El saldo pendiente inicial equivale al total.
        // No se modifican sus estados ni anticipos.

        DB::table('pedidos_app')->update([
            'saldo_pendiente' => DB::raw('total')
        ]);
    }

    public function down(): void
    {
        Schema::table('pedidos_app', function (Blueprint $table) {

            $table->dropUnique([
                'token_seguimiento'
            ]);

            $table->dropColumn([
                'anticipo_elegido',
                'anticipo_pagado',
                'saldo_pendiente',
                'proveedor_pago',
                'pago_externo_id',
                'pago_verificado_en',
                'token_seguimiento',
                'fecha_actualizacion_estado',
                'whatsapp_autorizado',
                'whatsapp_autorizado_en'
            ]);
        });
    }
};
