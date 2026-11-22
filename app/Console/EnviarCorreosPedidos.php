<?php

namespace App\Console\Commands;

use App\Services\CorreoPedidoService;
use Illuminate\Console\Command;

class EnviarCorreosPedidos extends Command
{
    protected $signature =
        'pedidos:enviar-correos {--limite=20}';

    protected $description =
        'Envía y reintenta correos pendientes de pedidos móviles';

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
            'Revisados: ' . $resultado['revisados']
            . '. Enviados: ' . $resultado['enviados']
            . '.'
        );

        return self::SUCCESS;
    }
}
