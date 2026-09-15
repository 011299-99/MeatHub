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
    Schema::create('proveedores', function (Blueprint $table) {
        $table->increments('id_proveedor');
        $table->string('nombre_proveedor', 120);
        $table->string('nombre_contacto', 100)->nullable();
        $table->string('telefono', 20)->nullable();
        $table->string('correo', 100)->nullable();
        $table->text('direccion')->nullable();
        $table->string('tipo_producto', 80)->nullable();
        $table->string('estado', 20);
        $table->dateTime('fecha_registro');
    });
}

public function down(): void
{
    Schema::dropIfExists('proveedores');
}
};
