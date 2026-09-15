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
    Schema::create('carrusel', function (Blueprint $table) {
        $table->increments('id_carrusel');
        $table->unsignedInteger('id_producto')->nullable();
        $table->string('titulo', 120);
        $table->text('descripcion')->nullable();
        $table->string('imagen', 255);
        $table->integer('orden')->nullable();
        $table->string('estado', 20);
        $table->date('fecha_inicio')->nullable();
        $table->date('fecha_fin')->nullable();

        $table->foreign('id_producto')
              ->references('id_producto')
              ->on('productos');
    });
}

public function down(): void
{
    Schema::dropIfExists('carrusel');
}
};
