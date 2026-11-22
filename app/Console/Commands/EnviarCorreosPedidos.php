<?php

namespace App\Console\Commands;

use App\Services\CorreoPedidoService;
use Illuminate\Console\Command;

class EnviarCorreosPedidos extends Command
{
    // ========================================
    // NOMBRE DEL COMANDO
    // ========================================

    protected $signature =
        'pedidos:enviar-correos {--limite=20}';

    // ========================================
    // DESCRIPCION
    // ========================================

    protected $description =
        'Envia correos pendientes de pedidos de Carniceria 7 Hermanos';

    // ========================================
    // EJECUTAR COMANDO
    // ========================================

    public function handle(
        CorreoPedidoService $servicio
    ): int {

        $limite = max(
            1,
            (int) $this->option('limite')
        );

        $resultado = $servicio->reintentar(
            $limite
        );

        $this->info(
            'Revisados: ' .
            $resultado['revisados'] .
            '. Enviados: ' .
            $resultado['enviados'] .
            '.'
        );

        return self::SUCCESS;
    }
}
