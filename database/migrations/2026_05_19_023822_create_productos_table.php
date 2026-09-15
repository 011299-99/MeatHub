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
    Schema::create('productos', function (Blueprint $table) {
        $table->increments('id_producto');
        $table->unsignedInteger('id_categoria');
        $table->unsignedInteger('id_proveedor');
        $table->string('nombre_producto', 120);
        $table->text('descripcion')->nullable();
        $table->decimal('precio_kg', 10, 2);
        $table->decimal('stock_kg', 10, 2);
        $table->decimal('stock_minimo', 10, 2);
        $table->string('unidad_medida', 20);
        $table->string('imagen', 255)->nullable();
        $table->string('estado', 20);
        $table->dateTime('fecha_registro');

        $table->foreign('id_categoria')
              ->references('id_categoria')
              ->on('categorias');

        $table->foreign('id_proveedor')
              ->references('id_proveedor')
              ->on('proveedores');
    });
}

public function down(): void
{
    Schema::dropIfExists('productos');
}
};
