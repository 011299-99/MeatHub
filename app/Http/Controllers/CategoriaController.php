<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Categoria;

class CategoriaController extends Controller
{
    public function index()
    {
        $categorias = Categoria::orderBy('id_categoria', 'desc')->get();

        return view('categorias.index', compact('categorias'));
    }

    public function cargarDT()
    {
        $categorias = Categoria::orderBy('id_categoria', 'desc')->get();

        return response()->json([
            'data' => $categorias
        ]);
    }

    public function create()
    {
        return view('categorias.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_categoria' => 'required|string|max:80',
            'descripcion' => 'nullable|string',
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:10240',
            'video' => 'nullable|mimes:mp4,mov,avi,wmv|max:51200',
            'estado' => 'required|string|max:20',
        ]);

        $nombreImagen = null;
        $nombreVideo = null;

        if ($request->hasFile('imagen')) {
            $archivoImagen = $request->file('imagen');
            $nombreImagen = time() . '_' . $archivoImagen->getClientOriginalName();
            $archivoImagen->move(public_path('uploads/categorias'), $nombreImagen);
        }

        if ($request->hasFile('video')) {
            $archivoVideo = $request->file('video');
            $nombreVideo = time() . '_' . $archivoVideo->getClientOriginalName();
            $archivoVideo->move(public_path('uploads/categorias/videos'), $nombreVideo);
        }

        Categoria::create([
            'nombre_categoria' => $request->nombre_categoria,
            'descripcion' => $request->descripcion,
            'imagen' => $nombreImagen,
            'video' => $nombreVideo,
            'estado' => $request->estado,
            'fecha_creacion' => now(),
            'fecha_borrado' => null,
        ]);

        return redirect()
            ->route('categorias.index')
            ->with('success', 'Categoría registrada correctamente.');
    }

    public function show(string $id)
    {
        $categoria = Categoria::findOrFail($id);

        return view('categorias.show', compact('categoria'));
    }

    public function edit(string $id)
    {
        $categoria = Categoria::findOrFail($id);

        return view('categorias.edit', compact('categoria'));
    }

    public function update(Request $request, string $id)
    {
        $categoria = Categoria::findOrFail($id);

        $request->validate([
            'nombre_categoria' => 'required|string|max:80',
            'descripcion' => 'nullable|string',
            'imagen' => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:10240',
            'video' => 'nullable|mimes:mp4,mov,avi,wmv|max:51200',
            'estado' => 'required|string|max:20',
        ]);

        $nombreImagen = $categoria->imagen;
        $nombreVideo = $categoria->video;

        if ($request->hasFile('imagen')) {
            $archivoImagen = $request->file('imagen');
            $nombreImagen = time() . '_' . $archivoImagen->getClientOriginalName();
            $archivoImagen->move(public_path('uploads/categorias'), $nombreImagen);
        }

        if ($request->hasFile('video')) {
            $archivoVideo = $request->file('video');
            $nombreVideo = time() . '_' . $archivoVideo->getClientOriginalName();
            $archivoVideo->move(public_path('uploads/categorias/videos'), $nombreVideo);
        }

        $categoria->update([
            'nombre_categoria' => $request->nombre_categoria,
            'descripcion' => $request->descripcion,
            'imagen' => $nombreImagen,
            'video' => $nombreVideo,
            'estado' => $request->estado,
        ]);

        return redirect()
            ->route('categorias.index')
            ->with('success', 'Categoría actualizada correctamente.');
    }

    public function destroy(string $id)
    {
        $categoria = Categoria::findOrFail($id);

        $categoria->update([
            'estado' => 'Inactivo',
            'fecha_borrado' => now(),
        ]);

        return redirect()
            ->route('categorias.index')
            ->with('success', 'Categoría dada de baja correctamente.');
    }
}