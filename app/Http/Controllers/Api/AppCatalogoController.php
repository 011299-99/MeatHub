<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Producto;

class AppCatalogoController extends Controller
{
    public function index()
    {
        $categorias = Categoria::where('estado', 'Activo')
            ->orderBy('nombre_categoria')
            ->get()
            ->map(function ($categoria) {
                return [
                    'id_categoria' => $categoria->id_categoria,
                    'nombre' => $categoria->nombre_categoria,
                    'descripcion' => $categoria->descripcion,
                    'imagen_url' => $categoria->imagen
                        ? asset('uploads/categorias/' . $categoria->imagen)
                        : null,
                ];
            });

        $productos = Producto::with('categoria')
            ->where('estado', 'Disponible')
            ->where('stock_kg', '>', 0)
            ->orderBy('nombre_producto')
            ->get()
            ->map(function ($producto) {
                return [
                    'id_producto' => $producto->id_producto,
                    'id_categoria' => $producto->id_categoria,
                    'categoria' => $producto->categoria->nombre_categoria ?? 'Sin categoria',
                    'nombre' => $producto->nombre_producto,
                    'descripcion' => $producto->descripcion,
                    'precio' => (float) $producto->precio_kg,
                    'stock' => (float) $producto->stock_kg,
                    'stock_minimo' => (float) $producto->stock_minimo,
                    'unidad_medida' => $producto->unidad_medida,
                    'imagen_url' => $producto->imagen
                        ? asset('uploads/productos/' . $producto->imagen)
                        : null,
                ];
            });

        return response()->json([
            'ok' => true,
            'mensaje' => 'Catalogo cargado correctamente.',
            'data' => [
                'categorias' => $categorias,
                'productos' => $productos,
            ],
        ]);
    }

    public function producto(Producto $producto)
    {
        if ($producto->estado !== 'Disponible') {
            return response()->json([
                'ok' => false,
                'mensaje' => 'Producto no disponible.',
            ], 404);
        }

        $producto->load('categoria', 'proveedor');

        return response()->json([
            'ok' => true,
            'data' => [
                'id_producto' => $producto->id_producto,
                'id_categoria' => $producto->id_categoria,
                'categoria' => $producto->categoria->nombre_categoria ?? 'Sin categoria',
                'proveedor' => $producto->proveedor->nombre_proveedor ?? 'Sin proveedor',
                'nombre' => $producto->nombre_producto,
                'descripcion' => $producto->descripcion,
                'precio' => (float) $producto->precio_kg,
                'stock' => (float) $producto->stock_kg,
                'unidad_medida' => $producto->unidad_medida,
                'imagen_url' => $producto->imagen
                    ? asset('uploads/productos/' . $producto->imagen)
                    : null,
            ],
        ]);
    }
}
