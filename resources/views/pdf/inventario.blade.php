<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Reporte de Inventario</title>

    <style>
        @page {
            margin: 26px 28px 42px 28px;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #211815;
            margin: 0;
            background: #ffffff;
        }

        .header {
            width: 100%;
            border-bottom: 4px solid #8b0000;
            padding-bottom: 12px;
            margin-bottom: 14px;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
        }

        .header-table td {
            border: none;
            padding: 0;
            vertical-align: middle;
        }

        .logo-box {
            width: 82px;
            height: 82px;
            border: 2px solid #8b0000;
            border-radius: 50%;
            text-align: center;
            overflow: hidden;
        }

        .logo-box img {
            width: 72px;
            height: 72px;
            object-fit: contain;
            margin-top: 5px;
        }

        .brand {
            padding-left: 14px;
        }

        .brand h1 {
            margin: 0;
            color: #8b0000;
            font-size: 25px;
            line-height: 1;
            text-transform: uppercase;
            letter-spacing: .5px;
        }

        .brand .subtitle {
            margin-top: 5px;
            color: #211815;
            font-size: 15px;
            font-weight: bold;
        }

        .brand .slogan {
            margin-top: 3px;
            color: #6c625b;
            font-size: 9px;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .report-meta {
            text-align: right;
            font-size: 9px;
            color: #6c625b;
        }

        .report-meta strong {
            color: #211815;
        }

        .section-title {
            background: #211815;
            color: #ffffff;
            padding: 7px 9px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: bold;
            text-transform: uppercase;
            margin: 10px 0 8px;
        }

        .summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        .summary-table td {
            width: 25%;
            border: 1px solid #eadfd3;
            background: #fffaf3;
            padding: 9px;
            vertical-align: top;
        }

        .summary-label {
            display: block;
            font-size: 8px;
            color: #6c625b;
            text-transform: uppercase;
            font-weight: bold;
            letter-spacing: .4px;
            margin-bottom: 4px;
        }

        .summary-value {
            display: block;
            color: #8b0000;
            font-size: 15px;
            font-weight: bold;
        }

        .summary-note {
            display: block;
            color: #6c625b;
            font-size: 8px;
            margin-top: 2px;
        }

        table.inventory {
            width: 100%;
            border-collapse: collapse;
            margin-top: 6px;
        }

        table.inventory thead th {
            background: #8b0000;
            color: #ffffff;
            border: 1px solid #8b0000;
            padding: 6px 5px;
            font-size: 8.5px;
            text-align: left;
            text-transform: uppercase;
        }

        table.inventory tbody td {
            border: 1px solid #eadfd3;
            padding: 6px 5px;
            font-size: 8.7px;
            vertical-align: top;
        }

        table.inventory tbody tr:nth-child(even) {
            background: #fffaf3;
        }

        .folio {
            color: #8b0000;
            font-weight: bold;
        }

        .product-name {
            font-weight: bold;
            color: #211815;
            font-size: 9.2px;
        }

        .description {
            color: #6c625b;
            font-size: 8px;
            margin-top: 2px;
        }

        .money {
            color: #8b0000;
            font-weight: bold;
            white-space: nowrap;
        }

        .muted {
            color: #6c625b;
            font-size: 8px;
        }

        .badge {
            display: inline-block;
            padding: 3px 5px;
            border-radius: 4px;
            font-size: 7.5px;
            font-weight: bold;
            color: #ffffff;
            white-space: nowrap;
        }

        .badge-success {
            background: #16803a;
        }

        .badge-warning {
            background: #b8894a;
            color: #211815;
        }

        .badge-danger {
            background: #b20d12;
        }

        .stock-ok {
            color: #16803a;
            font-weight: bold;
        }

        .stock-low {
            color: #b20d12;
            font-weight: bold;
        }

        .text-right {
            text-align: right;
        }

        .footer {
            position: fixed;
            bottom: -24px;
            left: 0;
            right: 0;
            border-top: 1px solid #eadfd3;
            padding-top: 6px;
            font-size: 8px;
            color: #6c625b;
            text-align: center;
        }

        .footer strong {
            color: #8b0000;
        }
    </style>
</head>

<body>
@php
    $totalProductos = $productos->count();
    $productosDisponibles = $productos->where('estado', 'Disponible')->count();
    $productosInactivos = $productos->where('estado', 'Inactivo')->count();

    $productosStockBajo = $productos->filter(function ($producto) {
        return (float) $producto->stock_kg <= (float) $producto->stock_minimo;
    })->count();

    $valorInventario = $productos->sum(function ($producto) {
        return (float) $producto->stock_kg * (float) $producto->precio_kg;
    });

    $logoPath = public_path('img/logo-7h-bull.png');
@endphp

    <div class="header">
        <table class="header-table">
            <tr>
                <td style="width: 90px;">
                    <div class="logo-box">
                        @if(file_exists($logoPath))
                            <img src="{{ $logoPath }}" alt="Logo">
                        @endif
                    </div>
                </td>

                <td class="brand">
                    <h1>Carnicería 7 Hermanos</h1>
                    <div class="subtitle">Reporte de Inventario</div>
                    <div class="slogan">Calidad y servicio en tus manos</div>
                </td>

                <td class="report-meta" style="width: 190px;">
                    <div><strong>Fecha:</strong> {{ \Carbon\Carbon::now('America/Mexico_City')->format('d/m/Y') }}</div>
                    <div><strong>Hora:</strong> {{ \Carbon\Carbon::now('America/Mexico_City')->format('h:i:s A') }}</div>
                    <div><strong>Reporte:</strong> Inventario general</div>
                </td>
            </tr>
        </table>
    </div>

    <div class="section-title">Resumen del inventario</div>

    <table class="summary-table">
        <tr>
            <td>
                <span class="summary-label">Productos</span>
                <span class="summary-value">{{ $totalProductos }}</span>
                <span class="summary-note">Registros totales</span>
            </td>

            <td>
                <span class="summary-label">Disponibles</span>
                <span class="summary-value">{{ $productosDisponibles }}</span>
                <span class="summary-note">Listos para venta</span>
            </td>

            <td>
                <span class="summary-label">Stock bajo</span>
                <span class="summary-value">{{ $productosStockBajo }}</span>
                <span class="summary-note">Requieren revisión</span>
            </td>

            <td>
                <span class="summary-label">Valor estimado</span>
                <span class="summary-value">${{ number_format($valorInventario, 2) }}</span>
                <span class="summary-note">Stock por precio</span>
            </td>
        </tr>
    </table>

    <div class="section-title">Detalle de productos</div>

    <table class="inventory">
        <thead>
            <tr>
                <th style="width: 7%;">Folio</th>
                <th style="width: 23%;">Producto</th>
                <th style="width: 13%;">Categoría</th>
                <th style="width: 15%;">Proveedor</th>
                <th style="width: 10%;" class="text-right">Precio</th>
                <th style="width: 10%;">Stock</th>
                <th style="width: 8%;">Mínimo</th>
                <th style="width: 8%;">Estado</th>
                <th style="width: 10%;">Registro</th>
            </tr>
        </thead>

        <tbody>
            @forelse($productos as $producto)
                @php
                    $stockBajo = (float) $producto->stock_kg <= (float) $producto->stock_minimo;
                @endphp

                <tr>
                    <td>
                        <span class="folio">#{{ str_pad($producto->id_producto, 4, '0', STR_PAD_LEFT) }}</span>
                    </td>

                    <td>
                        <div class="product-name">{{ $producto->nombre_producto }}</div>
                        <div class="description">
                            {{ \Illuminate\Support\Str::limit($producto->descripcion ?: 'Sin descripción', 70) }}
                        </div>
                    </td>

                    <td>
                        {{ $producto->categoria->nombre_categoria ?? 'Sin categoría' }}
                    </td>

                    <td>
                        {{ $producto->proveedor->nombre_proveedor ?? 'Sin proveedor' }}
                    </td>

                    <td class="text-right">
                        <span class="money">${{ number_format((float) $producto->precio_kg, 2) }}</span>
                        <br>
                        <span class="muted">por {{ $producto->unidad_medida }}</span>
                    </td>

                    <td>
                        @if($stockBajo)
                            <span class="stock-low">
                                {{ number_format((float) $producto->stock_kg, 2) }} {{ $producto->unidad_medida }}
                            </span>
                            <br>
                            <span class="muted">Stock bajo</span>
                        @else
                            <span class="stock-ok">
                                {{ number_format((float) $producto->stock_kg, 2) }} {{ $producto->unidad_medida }}
                            </span>
                        @endif
                    </td>

                    <td>
                        {{ number_format((float) $producto->stock_minimo, 2) }}
                        <br>
                        <span class="muted">{{ $producto->unidad_medida }}</span>
                    </td>

                    <td>
                        @if($producto->estado == 'Disponible')
                            <span class="badge badge-success">Disponible</span>
                        @elseif($producto->estado == 'No disponible')
                            <span class="badge badge-warning">No disponible</span>
                        @else
                            <span class="badge badge-danger">{{ $producto->estado }}</span>
                        @endif
                    </td>

                    <td>
                        {{ $producto->fecha_registro ? \Carbon\Carbon::parse($producto->fecha_registro)->format('d/m/Y') : 'Sin fecha' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9" style="text-align: center; padding: 16px;">
                        No hay productos registrados.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <strong>Carnicería 7 Hermanos</strong> | Reporte generado automáticamente por el sistema administrativo
    </div>

</body>
</html>