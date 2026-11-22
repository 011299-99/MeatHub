
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(
            'recuperaciones_clientes_app',
            function (Blueprint $table) {

                $table->id();

                $table->string('correo', 140)
                    ->unique();

                $table->string('codigo_hash', 255);

                $table->unsignedTinyInteger('intentos')
                    ->default(0);

                $table->timestamp('expira_en');

                $table->timestamps();

                $table->index('expira_en');
            }
        );
    }

    public function down(): void
    {
        Schema::dropIfExists(
            'recuperaciones_clientes_app'
        );
    }
};
