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
    Schema::create('usuarios', function (Blueprint $table) {
        $table->increments('id_usuario');
        $table->unsignedInteger('id_rol');
        $table->string('nombre', 100);
        $table->string('apellido', 100)->nullable();
        $table->string('correo', 100)->unique();
        $table->string('contrasena', 255);
        $table->string('telefono', 20)->nullable();
        $table->text('direccion')->nullable();
        $table->string('estado', 20);
        $table->dateTime('fecha_registro');

        $table->foreign('id_rol')
              ->references('id_rol')
              ->on('roles');
    });
}

public function down(): void
{
    Schema::dropIfExists('usuarios');
}
};
