<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Producto;
use App\Models\Categoria;
use App\Models\Proveedor;

class ProductoController extends Controller
{
    public function index()
    {
        $productos = Producto::with(['categoria', 'proveedor'])
            ->orderBy('id_producto', 'desc')
            ->get();

        return view('productos.index', compact('productos'));
    }

    public function create()
    {
        $categorias = Categoria::where('estado', 'Activo')->get();
        $proveedores = Proveedor::where('estado', 'Activo')->get();

        return view('productos.create', compact('categorias', 'proveedores'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_categoria' => 'required|exists:categorias,id_categoria',
            'id_proveedor' => 'required|exists:proveedores,id_proveedor',
            'nombre_producto' => 'required|string|max:120',
            'descripcion' => 'nullable|string',
            'precio_kg' => 'required|numeric|min:0',
            'stock_kg' => 'required|numeric|min:0',
            'stock_minimo' => 'required|numeric|min:0',
            'unidad_medida' => 'required|string|max:20',
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'estado' => 'required|string|max:20',
        ]);

        $nombreImagen = null;

        if ($request->hasFile('imagen')) {
            $archivo = $request->file('imagen');
            $nombreImagen = time() . '_' . $archivo->getClientOriginalName();
            $archivo->move(public_path('uploads/productos'), $nombreImagen);
        }

        Producto::create([
            'id_categoria' => $request->id_categoria,
            'id_proveedor' => $request->id_proveedor,
            'nombre_producto' => $request->nombre_producto,
            'descripcion' => $request->descripcion,
            'precio_kg' => $request->precio_kg,
            'stock_kg' => $request->stock_kg,
            'stock_minimo' => $request->stock_minimo,
            'unidad_medida' => $request->unidad_medida,
            'imagen' => $nombreImagen,
            'estado' => $request->estado,
            'fecha_registro' => now(),
            'fecha_borrado' => null,
        ]);

        return redirect()
            ->route('productos.index')
            ->with('success', 'Producto registrado correctamente.');
    }

    public function show(string $id)
    {
        $producto = Producto::with(['categoria', 'proveedor'])
            ->findOrFail($id);

        return view('productos.show', compact('producto'));
    }

    public function edit(string $id)
    {
        $producto = Producto::findOrFail($id);
        $categorias = Categoria::where('estado', 'Activo')->get();
        $proveedores = Proveedor::where('estado', 'Activo')->get();

        return view('productos.edit', compact('producto', 'categorias', 'proveedores'));
    }

    public function update(Request $request, string $id)
    {
        $producto = Producto::findOrFail($id);

        $request->validate([
            'id_categoria' => 'required|exists:categorias,id_categoria',
            'id_proveedor' => 'required|exists:proveedores,id_proveedor',
            'nombre_producto' => 'required|string|max:120',
            'descripcion' => 'nullable|string',
            'precio_kg' => 'required|numeric|min:0',
            'stock_kg' => 'required|numeric|min:0',
            'stock_minimo' => 'required|numeric|min:0',
            'unidad_medida' => 'required|string|max:20',
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png,gif|max:2048',
            'estado' => 'required|string|max:20',
        ]);

        $nombreImagen = $producto->imagen;

        if ($request->hasFile('imagen')) {
            $archivo = $request->file('imagen');
            $nombreImagen = time() . '_' . $archivo->getClientOriginalName();
            $archivo->move(public_path('uploads/productos'), $nombreImagen);
        }

        $producto->update([
            'id_categoria' => $request->id_categoria,
            'id_proveedor' => $request->id_proveedor,
            'nombre_producto' => $request->nombre_producto,
            'descripcion' => $request->descripcion,
            'precio_kg' => $request->precio_kg,
            'stock_kg' => $request->stock_kg,
            'stock_minimo' => $request->stock_minimo,
            'unidad_medida' => $request->unidad_medida,
            'imagen' => $nombreImagen,
            'estado' => $request->estado,
        ]);

        return redirect()
            ->route('productos.index')
            ->with('success', 'Producto actualizado correctamente.');
    }

    public function destroy(string $id)
    {
        $producto = Producto::findOrFail($id);

        $producto->update([
            'estado' => 'Inactivo',
            'fecha_borrado' => now(),
        ]);

        return redirect()
            ->route('productos.index')
            ->with('success', 'Producto dado de baja correctamente.');
    }
}
