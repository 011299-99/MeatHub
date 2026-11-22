<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create(
            'accesos_invitado_correo',
            function (Blueprint $table) {
                $table->id();
                $table->string('folio', 40)->unique();
                $table->string('codigo_hash');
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
            'accesos_invitado_correo'
        );
    }
};
