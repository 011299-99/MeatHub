<?php

namespace App\Mail;

use App\Models\PedidoApp;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CorreoPedidoApp extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public PedidoApp $pedido,
        public string $tipo
    ) {
    }

    public function build(): self
    {
        $asunto = $this->tipo === 'pendiente'
            ? 'Tu pedido espera el anticipo - Carnicería 7 Hermanos'
            : 'Confirmación de compra - Carnicería 7 Hermanos';

        return $this->subject($asunto)
            ->view('emails.pedido-app')
            ->with([
                'pedido' => $this->pedido
                    ->loadMissing('detalles'),
                'tipo' => $this->tipo,
            ]);
    }
}
