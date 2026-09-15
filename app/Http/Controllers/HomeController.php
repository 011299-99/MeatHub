<?php

namespace App\Http\Controllers;

use App\Models\Categoria;
use App\Models\DetalleVenta;
use App\Models\Producto;
use App\Models\Proveedor;
use App\Models\Venta;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $anioActual = now()->year;

        $ventasPorMesConsulta = Venta::select(
                DB::raw('MONTH(fecha_venta) as mes'),
                DB::raw('SUM(total) as total')
            )
            ->whereYear('fecha_venta', $anioActual)
            ->groupBy(DB::raw('MONTH(fecha_venta)'))
            ->orderBy(DB::raw('MONTH(fecha_venta)'))
            ->pluck('total', 'mes');

        $meses = [
            1 => 'Enero',
            2 => 'Febrero',
            3 => 'Marzo',
            4 => 'Abril',
            5 => 'Mayo',
            6 => 'Junio',
            7 => 'Julio',
            8 => 'Agosto',
            9 => 'Septiembre',
            10 => 'Octubre',
            11 => 'Noviembre',
            12 => 'Diciembre',
        ];

        $ventasMesLabels = array_values($meses);
        $ventasMesData = [];

        foreach ($meses as $numeroMes => $nombreMes) {
            $ventasMesData[] = (float) ($ventasPorMesConsulta[$numeroMes] ?? 0);
        }

        $productosMasVendidos = DetalleVenta::select(
                'id_producto',
                DB::raw('SUM(cantidad_kg) as total_vendido')
            )
            ->with('producto')
            ->groupBy('id_producto')
            ->orderByDesc('total_vendido')
            ->take(5)
            ->get();

        $productosVendidosLabels = $productosMasVendidos
            ->map(function ($detalle) {
                return $detalle->producto->nombre_producto ?? 'Producto no encontrado';
            })
            ->values();

        $productosVendidosData = $productosMasVendidos
            ->map(function ($detalle) {
                return (float) $detalle->total_vendido;
            })
            ->values();

        $productosStockBajo = Producto::whereColumn('stock_kg', '<=', 'stock_minimo')
            ->where('estado', 'Disponible')
            ->orderBy('stock_kg', 'asc')
            ->take(10)
            ->get();

        $stockBajoLabels = $productosStockBajo
            ->pluck('nombre_producto')
            ->values();

        $stockBajoData = $productosStockBajo
            ->map(function ($producto) {
                return (float) $producto->stock_kg;
            })
            ->values();

        $totalVentas = Venta::count();
        $importeVentas = Venta::sum('total');
        $totalProductos = Producto::count();
        $totalCategorias = Categoria::count();
        $totalProveedores = Proveedor::count();
        $totalStockBajo = $productosStockBajo->count();

        return view('home', compact(
            'anioActual',
            'ventasMesLabels',
            'ventasMesData',
            'productosVendidosLabels',
            'productosVendidosData',
            'stockBajoLabels',
            'stockBajoData',
            'totalVentas',
            'importeVentas',
            'totalProductos',
            'totalCategorias',
            'totalProveedores',
            'totalStockBajo'
        ));
    }
}