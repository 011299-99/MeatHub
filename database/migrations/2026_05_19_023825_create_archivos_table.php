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
    Schema::create('archivos', function (Blueprint $table) {
        $table->increments('id_archivo');
        $table->unsignedInteger('id_producto')->nullable();
        $table->unsignedInteger('id_proveedor')->nullable();
        $table->unsignedInteger('id_venta')->nullable();
        $table->string('nombre_archivo', 150);
        $table->string('tipo_archivo', 30);
        $table->string('ruta_archivo', 255);
        $table->text('descripcion')->nullable();
        $table->dateTime('fecha_subida');
        $table->string('estado', 20);

        $table->foreign('id_producto')
              ->references('id_producto')
              ->on('productos');

        $table->foreign('id_proveedor')
              ->references('id_proveedor')
              ->on('proveedores');

        $table->foreign('id_venta')
              ->references('id_venta')
              ->on('ventas');
    });
}

public function down(): void
{
    Schema::dropIfExists('archivos');
}
};
