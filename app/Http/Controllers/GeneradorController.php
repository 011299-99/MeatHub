<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\Categoria;
use App\Models\Proveedor;
use App\Models\Producto;
use App\Models\Venta;

class GeneradorController extends Controller
{
    public function imprimirCategorias()
    {
        $categorias = Categoria::orderBy('id_categoria', 'desc')->get();

        $pdf = Pdf::loadView('pdf.categorias', compact('categorias'));

        return $pdf->download('reporte_categorias.pdf');
    }

    public function imprimirProveedores()
    {
        $proveedores = Proveedor::orderBy('id_proveedor', 'desc')->get();

        $pdf = Pdf::loadView('pdf.proveedores', compact('proveedores'));

        return $pdf->download('reporte_proveedores.pdf');
    }
    public function imprimirInventario()
{
    $productos = Producto::with(['categoria', 'proveedor'])
        ->orderBy('id_producto', 'desc')
        ->get();

    $pdf = Pdf::loadView('pdf.inventario', compact('productos'));

    return $pdf->download('reporte_inventario.pdf');
}
public function imprimirVentas()
{
    $ventas = Venta::with(['empleado', 'cliente', 'detalles.producto'])
        ->orderBy('id_venta', 'desc')
        ->get();

    $pdf = Pdf::loadView('pdf.ventas', compact('ventas'));

    return $pdf->download('reporte_ventas.pdf');
}
}