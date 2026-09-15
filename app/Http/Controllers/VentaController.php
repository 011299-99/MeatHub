<?php

namespace App\Http\Controllers;

use App\Models\DetalleVenta;
use App\Models\Producto;
use App\Models\Usuario;
use App\Models\Venta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VentaController extends Controller
{
    public function index()
    {
        $ventas = Venta::with(['empleado', 'cliente', 'detalles.producto'])
            ->orderBy('id_venta', 'desc')
            ->get();

        return view('ventas.index', compact('ventas'));
    }

    public function create()
    {
        $productos = Producto::where('estado', 'Disponible')
            ->where('stock_kg', '>', 0)
            ->orderBy('nombre_producto')
            ->get();

        $usuarios = Usuario::where('estado', 'Activo')
            ->orderBy('nombre')
            ->get();

        return view('ventas.create', compact('productos', 'usuarios'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_empleado' => 'required|exists:usuarios,id_usuario',
            'id_cliente' => 'nullable|exists:usuarios,id_usuario',
            'metodo_pago' => 'required|string|max:40',
            'descuento' => 'nullable|numeric|min:0',
            'observaciones' => 'nullable|string',
            'productos' => 'required|array|min:1',
            'productos.*.id_producto' => 'required|exists:productos,id_producto',
            'productos.*.cantidad_kg' => 'required|numeric|min:0.01',
        ]);

        try {
            DB::beginTransaction();

            $subtotalVenta = 0;
            $detalles = [];

            foreach ($request->productos as $item) {
                $producto = Producto::where('id_producto', $item['id_producto'])
                    ->where('estado', 'Disponible')
                    ->lockForUpdate()
                    ->firstOrFail();

                $cantidad = (float) $item['cantidad_kg'];

                if ($cantidad > $producto->stock_kg) {
                    DB::rollBack();

                    return back()
                        ->withInput()
                        ->withErrors([
                            'stock' => 'No hay stock suficiente para el producto: ' . $producto->nombre_producto,
                        ]);
                }

                $precioUnitario = (float) $producto->precio_kg;
                $subtotalDetalle = $cantidad * $precioUnitario;

                $subtotalVenta += $subtotalDetalle;

                $detalles[] = [
                    'producto' => $producto,
                    'cantidad_kg' => $cantidad,
                    'precio_unitario' => $precioUnitario,
                    'subtotal' => $subtotalDetalle,
                ];
            }

            $descuento = (float) ($request->descuento ?? 0);

            if ($descuento > $subtotalVenta) {
                DB::rollBack();

                return back()
                    ->withInput()
                    ->withErrors([
                        'descuento' => 'El descuento no puede ser mayor que el subtotal.',
                    ]);
            }

            $venta = Venta::create([
                'id_empleado' => $request->id_empleado,
                'id_cliente' => $request->id_cliente,
                'fecha_venta' => now(),
                'subtotal' => $subtotalVenta,
                'descuento' => $descuento,
                'total' => $subtotalVenta - $descuento,
                'metodo_pago' => $request->metodo_pago,
                'estado' => 'Completada',
                'observaciones' => $request->observaciones,
            ]);

            foreach ($detalles as $detalle) {
                DetalleVenta::create([
                    'id_venta' => $venta->id_venta,
                    'id_producto' => $detalle['producto']->id_producto,
                    'cantidad_kg' => $detalle['cantidad_kg'],
                    'precio_unitario' => $detalle['precio_unitario'],
                    'subtotal' => $detalle['subtotal'],
                    'observaciones' => null,
                ]);

                $detalle['producto']->update([
                    'stock_kg' => $detalle['producto']->stock_kg - $detalle['cantidad_kg'],
                ]);
            }

            DB::commit();

            return redirect()
                ->route('ventas.show', $venta->id_venta)
                ->with('success', 'Venta registrada correctamente.');
        } catch (\Throwable $e) {
            DB::rollBack();

            return back()
                ->withInput()
                ->withErrors([
                    'error' => 'No se pudo registrar la venta: ' . $e->getMessage(),
                ]);
        }
    }

    public function show(string $id)
    {
        $venta = Venta::with(['empleado', 'cliente', 'detalles.producto'])
            ->findOrFail($id);

        return view('ventas.show', compact('venta'));
    }
}