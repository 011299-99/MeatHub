<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pagos_pedidos_app', function (Blueprint $table) {
            $table->increments('id_pago_pedido_app');
            $table->unsignedInteger('id_pedido_app');
            $table->string('proveedor_pago', 60)->default('Manual');
            $table->string('metodo_pago', 60)->nullable();
            $table->string('referencia', 140)->nullable();
            $table->decimal('monto', 10, 2);
            $table->string('estado', 30)->default('Pendiente');
            $table->json('respuesta_pago')->nullable();
            $table->dateTime('fecha_pago')->nullable();
            $table->dateTime('fecha_registro');

            $table->foreign('id_pedido_app')
                ->references('id_pedido_app')
                ->on('pedidos_app')
                ->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pagos_pedidos_app');
    }
};
