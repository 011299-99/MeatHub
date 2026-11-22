<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(
            'avisos_correo_pedidos',
            function (Blueprint $table) {
                $table->id();

                $table->unsignedBigInteger(
                    'id_pedido_app'
                );

                $table->string('tipo', 20);

                $table->string('estado', 20)
                    ->default('pendiente');

                $table->unsignedTinyInteger(
                    'intentos'
                )->default(0);

                $table->timestamp(
                    'proximo_intento_en'
                )->nullable();

                $table->timestamp(
                    'reservado_hasta'
                )->nullable();

                $table->timestamp(
                    'enviado_en'
                )->nullable();

                $table->timestamps();

                $table->unique(
                    ['id_pedido_app', 'tipo'],
                    'pedido_tipo_correo_unico'
                );

                $table->index([
                    'estado',
                    'proximo_intento_en'
                ]);
            }
        );
    }

    public function down(): void
    {
        Schema::dropIfExists(
            'avisos_correo_pedidos'
        );
    }
};
