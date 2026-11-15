<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detalle_pedidos_app', function (Blueprint $table) {
            $table->increments('id_detalle_pedido_app');
            $table->unsignedInteger('id_pedido_app');
            $table->unsignedInteger('id_producto');
            $table->string('nombre_producto', 140);
            $table->decimal('cantidad_kg', 10, 2);
            $table->decimal('precio_unitario', 10, 2);
            $table->decimal('subtotal', 10, 2);
            $table->text('observaciones')->nullable();

            $table->foreign('id_pedido_app')
                ->references('id_pedido_app')
                ->on('pedidos_app')
                ->cascadeOnDelete();

            $table->foreign('id_producto')
                ->references('id_producto')
                ->on('productos');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detalle_pedidos_app');
    }
};
