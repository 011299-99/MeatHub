<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Carnicería 7 Hermanos</title>
</head>
<body style="font-family:Arial,Helvetica,sans-serif;line-height:1.6;color:#292323;background:#faf7f3;padding:20px">

<div style="max-width:640px;margin:auto;background:white;border:1px solid #ece2dc;border-radius:12px;overflow:hidden">

    <div style="background:#741217;color:white;padding:20px">
        <h2 style="margin:0">Carnicería 7 Hermanos</h2>
        <p style="margin:4px 0 0">
            Información de tu pedido
        </p>
    </div>

    <div style="padding:24px">

        @if($tipo === 'pendiente')

            <h2>Solicitud pendiente de anticipo</h2>

            <p>
                Hola, {{ $pedido->nombre_cliente }}.
                Recibimos tu solicitud, pero
                <strong>todavía no está confirmada</strong>.
                Para que la carnicería la acepte, debes
                completar el anticipo mediante Mercado Pago
                desde la aplicación.
            </p>

        @else

            <h2>¡Tu pedido fue recibido!</h2>

            <p>
                Hola, {{ $pedido->nombre_cliente }}.
                Tu pedido está registrado y puede ser
                atendido por la carnicería.
            </p>

            @if((float) $pedido->anticipo_pagado > 0)

                <p>
                    Mercado Pago confirmó tu anticipo de
                    <strong>
                        ${{ number_format((float) $pedido->anticipo_pagado, 2) }}
                        MXN
                    </strong>.
                </p>

            @else

                <p>
                    Elegiste pagar al recibir tu compra.
                </p>

            @endif

        @endif

        <p>
            <strong>Folio:</strong>
            {{ $pedido->folio }}
            <br>

            <strong>Estado:</strong>
            {{ $pedido->estado_pedido }}
            <br>

            <strong>Tipo de entrega:</strong>
            {{ $pedido->tipo_entrega }}
            <br>

            <strong>Fecha solicitada:</strong>
            {{ $pedido->fecha_entrega ?: 'Por definir' }}
            <br>

            <strong>Horario:</strong>
            {{ $pedido->horario_entrega ?: 'Por definir' }}
        </p>

        @if(
            $pedido->tipo_entrega === 'Entrega a domicilio'
            && $pedido->direccion_entrega
        )

            <p>
                <strong>Dirección:</strong>
                {{ $pedido->direccion_entrega }}
            </p>

        @endif

        <h3>Productos solicitados</h3>

        <table style="width:100%;border-collapse:collapse">
            <thead>
                <tr style="background:#f6eeee">
                    <th align="left">Producto</th>
                    <th align="right">Cantidad</th>
                    <th align="right">Importe</th>
                </tr>
            </thead>

            <tbody>
                @foreach($pedido->detalles as $detalle)

                    <tr style="border-bottom:1px solid #eee">
                        <td>
                            {{ $detalle->nombre_producto ?: 'Producto' }}

                            @if($detalle->observaciones)
                                <div style="font-size:12px;color:#666">
                                    Nota: {{ $detalle->observaciones }}
                                </div>
                            @endif
                        </td>

                        <td align="right">
                            {{ rtrim(rtrim(number_format((float) $detalle->cantidad_kg, 3, '.', ''), '0'), '.') }}
                        </td>

                        <td align="right">
                            ${{ number_format((float) $detalle->subtotal, 2) }}
                        </td>
                    </tr>

                @endforeach
            </tbody>
        </table>

        @if($pedido->notas_cliente)
            <p>
                <strong>Indicaciones generales:</strong>
                {{ $pedido->notas_cliente }}
            </p>
        @endif

        <h3>Resumen de pago</h3>

        <p>
            Total:
            <strong>
                ${{ number_format((float) $pedido->total, 2) }}
                MXN
            </strong>
            <br>

            Anticipo solicitado:
            ${{ number_format((float) $pedido->anticipo, 2) }}
            MXN
            <br>

            Anticipo pagado:
            ${{ number_format((float) $pedido->anticipo_pagado, 2) }}
            MXN
            <br>

            Saldo pendiente:
            <strong>
                ${{ number_format((float) $pedido->saldo_pendiente, 2) }}
                MXN
            </strong>
        </p>

        <p style="font-size:13px;color:#666">
            Consulta el seguimiento desde la aplicación
            de Carnicería 7 Hermanos.

            Conserva tu folio. Si utilizas otro teléfono,
            podrás verificar tu correo para recuperar
            el acceso.

            No compartas códigos de verificación.
        </p>

    </div>

</div>

</body>
</html>
