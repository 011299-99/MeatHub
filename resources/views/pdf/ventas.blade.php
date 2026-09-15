<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Ventas</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 11px;
            color: #2b2b2b;
            margin: 25px;
        }

        .header {
            border-bottom: 4px solid #8B0000;
            padding-bottom: 12px;
            margin-bottom: 18px;
        }

        .titulo {
            font-size: 26px;
            font-weight: bold;
            color: #8B0000;
            text-transform: uppercase;
            margin: 0;
        }

        .subtitulo {
            font-size: 17px;
            margin-top: 5px;
            color: #333;
        }

        .info {
            margin-top: 10px;
            font-size: 10px;
            color: #555;
        }

        .resumen {
            margin-top: 10px;
            background-color: #f4f4f4;
            padding: 9px;
            border-left: 5px solid #8B0000;
            font-size: 11px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 16px;
        }

        thead {
            background-color: #8B0000;
            color: #ffffff;
        }

        th {
            padding: 7px;
            font-size: 10px;
            text-align: left;
            border: 1px solid #8B0000;
        }

        td {
            padding: 6px;
            border: 1px solid #dddddd;
            font-size: 10px;
            vertical-align: top;
        }

        tbody tr:nth-child(even) {
            background-color: #f7f7f7;
        }

        .total {
            color: #198754;
            font-weight: bold;
        }

        .badge {
            display: inline-block;
            padding: 4px 6px;
            border-radius: 4px;
            font-size: 9px;
            font-weight: bold;
            color: #fff;
            background-color: #198754;
        }

        .footer {
            position: fixed;
            bottom: 15px;
            left: 25px;
            right: 25px;
            text-align: center;
            font-size: 9px;
            color: #777;
            border-top: 1px solid #ddd;
            padding-top: 6px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1 class="titulo">Carnicería 7 Hermanos</h1>
        <div class="subtitulo">Reporte de Ventas</div>

        <div class="info">
            Fecha y hora de generación:
            <strong>{{ \Carbon\Carbon::now('America/Mexico_City')->format('d/m/Y h:i:s A') }}</strong>
        </div>
    </div>

    <div class="resumen">
        Total de ventas:
        <strong>{{ $ventas->count() }}</strong>
        &nbsp; | &nbsp;

        Ventas completadas:
        <strong>{{ $ventas->where('estado', 'Completada')->count() }}</strong>
        &nbsp; | &nbsp;

        Importe total:
        <strong>${{ number_format($ventas->sum('total'), 2) }}</strong>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Fecha</th>
                <th>Empleado</th>
                <th>Cliente</th>
                <th>Productos</th>
                <th>Método</th>
                <th>Subtotal</th>
                <th>Descuento</th>
                <th>Total</th>
                <th>Estado</th>
            </tr>
        </thead>

        <tbody>
            @foreach($ventas as $venta)
                <tr>
                    <td>{{ $venta->id_venta }}</td>
                    <td>{{ $venta->fecha_venta }}</td>

                    <td>
                        {{ $venta->empleado->nombre ?? 'Sin empleado' }}
                        {{ $venta->empleado->apellido ?? '' }}
                    </td>

                    <td>
                        @if($venta->cliente)
                            {{ $venta->cliente->nombre }} {{ $venta->cliente->apellido }}
                        @else
                            Público general
                        @endif
                    </td>

                    <td>
                        @foreach($venta->detalles as $detalle)
                            {{ $detalle->producto->nombre_producto ?? 'Producto no encontrado' }}
                            ({{ $detalle->cantidad_kg }})
                            <br>
                        @endforeach
                    </td>

                    <td>{{ $venta->metodo_pago }}</td>
                    <td>${{ number_format($venta->subtotal, 2) }}</td>
                    <td>${{ number_format($venta->descuento ?? 0, 2) }}</td>
                    <td class="total">${{ number_format($venta->total, 2) }}</td>

                    <td>
                        <span class="badge">{{ $venta->estado }}</span>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Reporte generado automáticamente por el sistema Carnicería 7 Hermanos
    </div>

</body>
</html>