<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Categorías</title>

    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 12px;
            color: #2b2b2b;
            margin: 35px;
        }

        .header {
            width: 100%;
            border-bottom: 4px solid #8B0000;
            padding-bottom: 15px;
            margin-bottom: 25px;
        }

        .titulo {
            font-size: 28px;
            font-weight: bold;
            color: #8B0000;
            text-transform: uppercase;
            margin: 0;
        }

        .subtitulo {
            font-size: 18px;
            margin-top: 6px;
            color: #333;
        }

        .info {
            margin-top: 12px;
            font-size: 11px;
            color: #555;
        }

        .badge {
            display: inline-block;
            padding: 5px 8px;
            border-radius: 4px;
            font-size: 10px;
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
            padding: 9px;
            font-size: 11px;
            text-align: left;
            border: 1px solid #8B0000;
        }

        td {
            padding: 8px;
            border: 1px solid #dddddd;
            font-size: 11px;
        }

        tbody tr:nth-child(even) {
            background-color: #f7f7f7;
        }

        .footer {
            position: fixed;
            bottom: 20px;
            left: 35px;
            right: 35px;
            text-align: center;
            font-size: 10px;
            color: #777;
            border-top: 1px solid #ddd;
            padding-top: 8px;
        }

        .resumen {
            margin-top: 10px;
            background-color: #f4f4f4;
            padding: 10px;
            border-left: 5px solid #8B0000;
            font-size: 11px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1 class="titulo">Carnicería 7 Hermanos</h1>
        <div class="subtitulo">Reporte de Categorías</div>

        <div class="info">
            Fecha y hora de generación:
            <strong>{{ \Carbon\Carbon::now('America/Mexico_City')->format('d/m/Y h:i:s A') }}</strong>
        </div>
    </div>

    <div class="resumen">
        Total de categorías registradas: <strong>{{ count($categorias) }}</strong>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre de categoría</th>
                <th>Descripción</th>
                <th>Estado</th>
                <th>Fecha creación</th>
                <th>Fecha borrado</th>
            </tr>
        </thead>

        <tbody>
            @foreach($categorias as $categoria)
                <tr>
                    <td>{{ $categoria->id_categoria }}</td>
                    <td>{{ $categoria->nombre_categoria }}</td>
                    <td>{{ $categoria->descripcion }}</td>
                    <td>
                        @if($categoria->estado == 'Activo')
                            <span class="badge activo">Activo</span>
                        @else
                            <span class="badge inactivo">Inactivo</span>
                        @endif
                    </td>
                    <td>{{ $categoria->fecha_creacion }}</td>
                    <td>{{ $categoria->fecha_borrado ?? 'Sin borrar' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        Reporte generado automáticamente por el sistema Carnicería 7 Hermanos
    </div>

</body>
</html>