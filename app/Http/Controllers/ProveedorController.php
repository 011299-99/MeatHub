<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Proveedor;

class ProveedorController extends Controller
{
    public function index()
{
    $proveedores = Proveedor::orderBy('id_proveedor', 'desc')->get();

    return view('proveedores.index', compact('proveedores'));
}

public function cargarDT()
{
    $proveedores = Proveedor::orderBy('id_proveedor', 'desc')->get();

    return response()->json([
        'data' => $proveedores
    ]);
}

    public function create()
    {
        return view('proveedores.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_proveedor' => 'required|string|max:120',
            'nombre_contacto' => 'nullable|string|max:100',
            'telefono' => 'nullable|string|max:20',
            'correo' => 'nullable|email|max:100',
            'direccion' => 'nullable|string',
            'tipo_producto' => 'nullable|string|max:80',
            'estado' => 'required|string|max:20',
        ]);

        Proveedor::create([
            'nombre_proveedor' => $request->nombre_proveedor,
            'nombre_contacto' => $request->nombre_contacto,
            'telefono' => $request->telefono,
            'correo' => $request->correo,
            'direccion' => $request->direccion,
            'tipo_producto' => $request->tipo_producto,
            'estado' => $request->estado,
            'fecha_registro' => now(),
        ]);

        return redirect()
            ->route('proveedores.index')
            ->with('success', 'Proveedor registrado correctamente.');
    }

    public function show(string $id)
    {
        $proveedor = Proveedor::findOrFail($id);

        return view('proveedores.show', compact('proveedor'));
    }

    public function edit(string $id)
    {
        $proveedor = Proveedor::findOrFail($id);

        return view('proveedores.edit', compact('proveedor'));
    }

    public function update(Request $request, string $id)
    {
        $proveedor = Proveedor::findOrFail($id);

        $request->validate([
            'nombre_proveedor' => 'required|string|max:120',
            'nombre_contacto' => 'nullable|string|max:100',
            'telefono' => 'nullable|string|max:20',
            'correo' => 'nullable|email|max:100',
            'direccion' => 'nullable|string',
            'tipo_producto' => 'nullable|string|max:80',
            'estado' => 'required|string|max:20',
        ]);

        $proveedor->update([
            'nombre_proveedor' => $request->nombre_proveedor,
            'nombre_contacto' => $request->nombre_contacto,
            'telefono' => $request->telefono,
            'correo' => $request->correo,
            'direccion' => $request->direccion,
            'tipo_producto' => $request->tipo_producto,
            'estado' => $request->estado,
        ]);

        return redirect()
            ->route('proveedores.index')
            ->with('success', 'Proveedor actualizado correctamente.');
    }

    public function destroy(string $id)
{
    $proveedor = Proveedor::findOrFail($id);

    $proveedor->update([
        'estado' => 'Inactivo',
        'fecha_borrado' => now(),
    ]);

    return redirect()
        ->route('proveedores.index')
        ->with('success', 'Proveedor dado de baja correctamente.');
}
}