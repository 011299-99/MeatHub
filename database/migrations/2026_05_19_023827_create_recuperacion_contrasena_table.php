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
    Schema::create('recuperacion_contrasena', function (Blueprint $table) {
        $table->increments('id_recuperacion');
        $table->unsignedInteger('id_usuario');
        $table->string('correo', 100);
        $table->string('token', 255);
        $table->string('codigo', 10)->nullable();
        $table->dateTime('fecha_solicitud');
        $table->dateTime('fecha_expiracion');
        $table->boolean('usado');

        $table->foreign('id_usuario')
              ->references('id_usuario')
              ->on('usuarios');
    });
}

public function down(): void
{
    Schema::dropIfExists('recuperacion_contrasena');
}
};
