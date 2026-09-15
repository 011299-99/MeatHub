<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Proveedores</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #2b2b2b;
            margin: 30px;
        }

        .header {
            width: 100%;
            border-bottom: 4px solid #8B0000;
            padding-bottom: 15px;
            margin-bottom: 25px;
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
            margin-top: 6px;
            color: #333;
        }

        .info {
            margin-top: 12px;
            font-size: 10px;
            color: #555;
        }

        .resumen {
            margin-top: 10px;
            background-color: #f4f4f4;
            padding: 10px;
            border-left: 5px solid #8B0000;
            font-size: 10px;
        }

        .badge {
            display: inline-block;
            padding: 4px 7px;
            border-radius: 4px;
            font-size: 9px;
            font-weight: bold;
            color: #fff;
        }

        .activo {
            background-color: #198754;
        }

        .inactivo {
            background-color: #dc3545;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 18px;
        }

        thead {
            background-color: #8B0000;
            color: #ffffff;
        }

        th {
            padding: 7px;
            font-size: 9px;
            text-align: left;
            border: 1px solid #8B0000;
        }

        td {
            padding: 6px;
            border: 1px solid #dddddd;
            font-size: 9px;
        }

        tbody tr:nth-child(even) {
            background-color: #f7f7f7;
        }

        .footer {
            position: fixed;
            bottom: 20px;
            left: 30px;
            right: 30px;
            text-align: center;
            font-size: 9px;
            color: #777;
            border-top: 1px solid #ddd;
            padding-top: 8px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1 class="titulo">Carnicería 7 Hermanos</h1>
        <div class="subtitulo">Reporte de Proveedores</div>

        <div class="info">
            Fecha y hora de generación:
            <strong>{{ \Carbon\Carbon::now('America/Mexico_City')->format('d/m/Y h:i:s A') }}</strong>
        </div>
    </div>

    <div class="resumen">
        Total de proveedores registrados: <strong>{{ count($proveedores) }}</strong>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Proveedor</th>
                <th>Contacto</th>
                <th>Teléfono</th>
                <th>Correo</th>
                <th>Tipo producto</th>
                <th>Estado</th>
                <th>Fecha registro</th>
                <th>Fecha borrado</th>
            </tr>
        </thead>

        <tbody>
            @foreach($proveedores as $proveedor)
                <tr>
                    <td>{{ $proveedor->id_proveedor }}</td>
                    <td>{{ $proveedor->nombre_proveedor }}</td>
                    <td>{{ $proveedor->nombre_contacto }}</td>
                    <td>{{ $proveedor->telefono }}</td>
                    <td>{{ $proveedor->correo }}</td>
                    <td>{{ $proveedor->tipo_producto }}</td>
                    <td>
                        @if($proveedor->estado == 'Activo')
                            <span class="badge activo">Activo</span>
                        @else
                            <span class="badge inactivo">Inactivo</span>
                        @endif
                    </td>
                    <td>{{ $proveedor->fecha_registro }}</td>
                    <td>{{ $proveedor->fecha_borrado ?? 'Sin borrar' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Reporte generado automáticamente por el sistema Carnicería 7 Hermanos
    </div>

</body>
</html>