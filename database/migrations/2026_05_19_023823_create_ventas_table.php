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
    Schema::create('ventas', function (Blueprint $table) {
        $table->increments('id_venta');
        $table->unsignedInteger('id_empleado');
        $table->unsignedInteger('id_cliente')->nullable();
        $table->dateTime('fecha_venta');
        $table->decimal('subtotal', 10, 2);
        $table->decimal('descuento', 10, 2)->nullable();
        $table->decimal('total', 10, 2);
        $table->string('metodo_pago', 40);
        $table->string('estado', 20);
        $table->text('observaciones')->nullable();

        $table->foreign('id_empleado')
              ->references('id_usuario')
              ->on('usuarios');

        $table->foreign('id_cliente')
              ->references('id_usuario')
              ->on('usuarios');
    });
}

public function down(): void
{
    Schema::dropIfExists('ventas');
}
};
