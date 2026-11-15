<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pedidos_app', function (Blueprint $table) {
            $table->increments('id_pedido_app');
            $table->unsignedInteger('id_cliente_app')->nullable();
            $table->string('folio', 40)->unique();
            $table->string('tipo_cliente', 30)->default('Invitado');
            $table->string('nombre_cliente', 140);
            $table->string('telefono_cliente', 25);
            $table->string('correo_cliente', 140);
            $table->text('direccion_entrega')->nullable();
            $table->string('tipo_entrega', 40)->default('Recoger en tienda');
            $table->date('fecha_entrega')->nullable();
            $table->string('horario_entrega', 60)->nullable();
            $table->text('notas_cliente')->nullable();
            $table->decimal('subtotal', 10, 2);
            $table->decimal('porcentaje_anticipo', 5, 2)->default(30);
            $table->decimal('anticipo', 10, 2);
            $table->decimal('restante', 10, 2);
            $table->decimal('total', 10, 2);
            $table->string('metodo_anticipo', 50)->default('Pendiente');
            $table->string('referencia_pago', 120)->nullable();
            $table->string('estado_pago', 30)->default('Pendiente');
            $table->string('estado_pedido', 30)->default('Recibido');
            $table->dateTime('fecha_pedido');
            $table->dateTime('fecha_borrado')->nullable();

            $table->foreign('id_cliente_app')
                ->references('id_cliente_app')
                ->on('clientes_app')
                ->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pedidos_app');
    }
};
