<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clientes_app', function (Blueprint $table) {
            $table->increments('id_cliente_app');
            $table->string('nombre', 140);
            $table->string('telefono', 25);
            $table->string('correo', 140)->unique();
            $table->string('contrasena', 255)->nullable();
            $table->string('estado', 20)->default('Activo');
            $table->dateTime('fecha_registro');
            $table->dateTime('fecha_borrado')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('clientes_app');
    }
};
