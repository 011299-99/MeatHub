<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Http\Controllers\ProveedorController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\GeneradorController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\CorreoController;
use App\Http\Controllers\VentaController;
use App\Http\Controllers\PedidoAppController;

use App\Models\Categoria;

Route::get('/', function () {
    return redirect()->route('home');
});

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

/*
|--------------------------------------------------------------------------
| Rutas de carga de datos
|--------------------------------------------------------------------------
*/

Route::get('/categorias/cargarDT', [CategoriaController::class, 'cargarDT'])
    ->name('categorias.cargarDT');

Route::get('/proveedores/cargarDT', [ProveedorController::class, 'cargarDT'])
    ->name('proveedores.cargarDT');

/*
|--------------------------------------------------------------------------
| Rutas de reportes PDF
|--------------------------------------------------------------------------
*/

Route::get('/pdf/categorias', [GeneradorController::class, 'imprimirCategorias'])
    ->name('pdf.categorias');

Route::get('/pdf/proveedores', [GeneradorController::class, 'imprimirProveedores'])
    ->name('pdf.proveedores');

Route::get('/pdf/inventario', [GeneradorController::class, 'imprimirInventario'])
    ->name('pdf.inventario');

Route::get('/pdf/ventas', [GeneradorController::class, 'imprimirVentas'])
    ->name('pdf.ventas');    
/*
|--------------------------------------------------------------------------
| Rutas para mostrar archivos de Storage
|--------------------------------------------------------------------------
*/

Route::get('/miniatura/{filename}', [AssetController::class, 'getImage'])
    ->name('imageVideo');

Route::get('/video-file/{filename}', [AssetController::class, 'getVideo'])
    ->name('fileVideo');
    Route::get('/correo-prueba', [CorreoController::class, 'enviarPrueba']);


/*
|--------------------------------------------------------------------------
| Ruta del carrusel
|--------------------------------------------------------------------------
*/

Route::get('/carrusel', function () {
    $categorias = Categoria::where('estado', 'Activo')
        ->whereNotNull('imagen')
        ->take(3)
        ->get();

    return view('carrusel.index', compact('categorias'));
})->name('carrusel.index');

/*
|--------------------------------------------------------------------------
| Rutas Resource
|--------------------------------------------------------------------------
*/

Route::resource('proveedores', ProveedorController::class);
Route::resource('productos', ProductoController::class);
Route::resource('categorias', CategoriaController::class);
Route::resource('asset', AssetController::class);
Route::resource('ventas', VentaController::class)->only(['index', 'create', 'store', 'show']);
Route::resource('pedidos-app', PedidoAppController::class)
    ->only(['index', 'show'])
    ->parameters(['pedidos-app' => 'pedidoApp']);
Route::patch('/pedidos-app/{pedidoApp}/estado', [PedidoAppController::class, 'actualizarEstado'])
    ->name('pedidos-app.estado');
