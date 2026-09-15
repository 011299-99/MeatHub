<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('detalle_venta', function (Blueprint $table) {
        $table->increments('id_detalle');
        $table->unsignedInteger('id_venta');
        $table->unsignedInteger('id_producto');
        $table->decimal('cantidad_kg', 10, 2);
        $table->decimal('precio_unitario', 10, 2);
        $table->decimal('subtotal', 10, 2);
        $table->text('observaciones')->nullable();

        $table->foreign('id_venta')
              ->references('id_venta')
              ->on('ventas');

        $table->foreign('id_producto')
              ->references('id_producto')
              ->on('productos');
    });
}

public function down(): void
{
    Schema::dropIfExists('detalle_venta');
}
};
