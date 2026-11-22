<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Producto;

class AppCatalogoController extends Controller
{
    // ========================================
    // IMAGENES DE LOS 26 PRODUCTOS
    // ========================================

    private function imagenProducto(
        Producto $producto
    ): ?string {

        // Relacion entre los ID de MySQL
        // y las fotografias de public/img/productos.

        $imagenes = [
            1  => 'bistec_de_res.jpg',
            2  => 'carne_molida_de_res.jpg',
            3  => 'diezmillo_de_res.jpg',
            4  => 'arrachera_marinada.jpg',
            5  => 'rib_eye.jpg',
            6  => 'new_york_steak.jpg',
            7  => 'chuleta_de_cerdo.jpg',
            8  => 'costilla_de_cerdo.jpg',
            9  => 'pierna_de_cerdo.jpg',

            // Lomo de cerdo
            10 => 'producto_generico.jpg',

            11 => 'pechuga_de_pollo.jpg',
            12 => 'muslos_de_pollo.jpg',
            13 => 'pollo_entero.jpg',
            14 => 'chorizo.jpg',
            15 => 'tocino.jpg',
            16 => 'salchicha_parrillera.jpg',
            17 => 'alitas_marinadas.jpg',

            // Costilla adobada
            18 => 'producto_generico.jpg',

            // Higado de res
            19 => 'producto_generico.jpg',

            // Molleja de pollo
            20 => 'producto_generico.jpg',

            // Hamburguesa congelada
            21 => 'producto_generico.jpg',

            // Nuggets de pollo
            22 => 'producto_generico.jpg',

            // Paquete parrillero familiar
            23 => 'producto_generico.jpg',

            24 => 'paquete_economico_semanal.jpg',

            // Carbon para asador
            25 => 'producto_generico.jpg',

            // Salsa para carne asada
            26 => 'producto_generico.jpg',
        ];

        $id = (int) $producto->id_producto;

        $archivo = $imagenes[$id]
            ?? 'producto_generico.jpg';

        // ====================================
        // IMAGEN LOCAL DEL PRODUCTO
        // ====================================

        if ($archivo !== 'producto_generico.jpg') {

            $url = $this->imagenPublica(
                'productos',
                $archivo
            );

            if ($url !== null) {
                return $url;
            }
        }

        // ====================================
        // CONSERVAR IMAGENES SUBIDAS EN WEB
        // ====================================

        if (!empty($producto->imagen)) {

            $imagenGuardada = basename(
                (string) $producto->imagen
            );

            $ruta = public_path(
                'uploads/productos/' . $imagenGuardada
            );

            if (is_file($ruta)) {

                return $this->urlPublica(
                    'uploads/productos/' .
                    $imagenGuardada
                );
            }
        }

        // ====================================
        // IMAGEN GENERICA
        // ====================================

        return $this->imagenPublica(
            'productos',
            'producto_generico.jpg'
        );
    }

    // ========================================
    // IMAGENES DE CATEGORIAS
    // ========================================

    private function imagenCategoria(
        Categoria $categoria
    ): ?string {

        $nombre = mb_strtolower(
            (string) $categoria->nombre_categoria,
            'UTF-8'
        );

        if (str_contains($nombre, 'pollo')) {

            $archivo = 'pollo.jpg';

        } elseif (str_contains($nombre, 'cerdo')) {

            $archivo = 'cerdo.jpg';

        } elseif (
            str_contains($nombre, 'res') ||
            str_contains($nombre, 'bovino')
        ) {

            $archivo = 'res.jpg';

        } else {

            $archivo = 'otros.jpg';
        }

        $url = $this->imagenPublica(
            'categorias',
            $archivo
        );

        if ($url !== null) {
            return $url;
        }

        // Conservar la imagen anterior
        // si ya estaba subida desde Laravel.

        if (!empty($categoria->imagen)) {

            $imagenGuardada = basename(
                (string) $categoria->imagen
            );

            $ruta = public_path(
                'uploads/categorias/' . $imagenGuardada
            );

            if (is_file($ruta)) {

                return $this->urlPublica(
                    'uploads/categorias/' .
                    $imagenGuardada
                );
            }
        }

        return null;
    }

    // ========================================
    // GENERAR URL DE IMAGEN LOCAL
    // ========================================

    private function imagenPublica(
        string $carpeta,
        string $archivo
    ): ?string {

        $ruta = public_path(
            'img/' . $carpeta . '/' . $archivo
        );

        if (!is_file($ruta)) {
            return null;
        }

        return $this->urlPublica(
            'img/' . $carpeta . '/' . $archivo
        );
    }

    // ========================================
    // URL ACCESIBLE DESDE ANDROID
    // ========================================

    private function urlPublica(
        string $ruta
    ): string {

        // Utilizar el dominio o IP con que
        // Android se conecta al servidor.
        //
        // Emulador: 10.0.2.2
        // Celular: IP de la computadora
        // Produccion: dominio HTTPS

        $base = request()
            ->getSchemeAndHttpHost();

        $partes = explode('/', $ruta);

        $rutaCodificada = implode(
            '/',
            array_map(
                'rawurlencode',
                $partes
            )
        );

        return rtrim($base, '/')
            . '/'
            . $rutaCodificada;
    }

    // ========================================
    // OBTENER CATALOGO COMPLETO
    // ========================================

    public function index()
    {
        // ====================================
        // CATEGORIAS ACTIVAS
        // ====================================

        $categorias = Categoria::query()
            ->where('estado', 'Activo')
            ->orderBy('nombre_categoria')
            ->get()
            ->map(function ($categoria) {

                return [
                    'id_categoria' =>
                        $categoria->id_categoria,

                    'nombre' =>
                        $categoria->nombre_categoria,

                    'descripcion' =>
                        $categoria->descripcion,

                    'imagen_url' =>
                        $this->imagenCategoria($categoria),
                ];
            });

        // ====================================
        // PRODUCTOS DISPONIBLES
        // ====================================

        $productos = Producto::with('categoria')
            ->where('estado', 'Disponible')
            ->where('stock_kg', '>', 0)
            ->orderBy('nombre_producto')
            ->get()
            ->map(function ($producto) {

                return [
                    'id_producto' =>
                        $producto->id_producto,

                    'id_categoria' =>
                        $producto->id_categoria,

                    'categoria' =>
                        $producto->categoria
                            ->nombre_categoria
                            ?? 'Sin categoria',

                    'nombre' =>
                        $producto->nombre_producto,

                    'descripcion' =>
                        $producto->descripcion,

                    'precio' =>
                        (float) $producto->precio_kg,

                    'stock' =>
                        (float) $producto->stock_kg,

                    'stock_minimo' =>
                        (float) $producto->stock_minimo,

                    'unidad_medida' =>
                        $producto->unidad_medida,

                    'imagen_url' =>
                        $this->imagenProducto($producto),
                ];
            });

        // ====================================
        // RESPUESTA PARA ANDROID
        // ====================================

        return response()->json([
            'ok' => true,

            'mensaje' =>
                'Catalogo cargado correctamente.',

            'data' => [
                'categorias' => $categorias,
                'productos' => $productos,
            ],
        ]);
    }

    // ========================================
    // DETALLE INDIVIDUAL DE PRODUCTO
    // ========================================

    public function producto(Producto $producto)
    {
        if (
            $producto->estado !== 'Disponible'
        ) {

            return response()->json([
                'ok' => false,
                'mensaje' =>
                    'Producto no disponible.',
            ], 404);
        }

        $producto->load(
            'categoria',
            'proveedor'
        );

        return response()->json([
            'ok' => true,

            'data' => [
                'id_producto' =>
                    $producto->id_producto,

                'id_categoria' =>
                    $producto->id_categoria,

                'categoria' =>
                    $producto->categoria
                        ->nombre_categoria
                        ?? 'Sin categoria',

                'proveedor' =>
                    $producto->proveedor
                        ->nombre_proveedor
                        ?? 'Sin proveedor',

                'nombre' =>
                    $producto->nombre_producto,

                'descripcion' =>
                    $producto->descripcion,

                'precio' =>
                    (float) $producto->precio_kg,

                'stock' =>
                    (float) $producto->stock_kg,

                'stock_minimo' =>
                    (float) $producto->stock_minimo,

                'unidad_medida' =>
                    $producto->unidad_medida,

                'imagen_url' =>
                    $this->imagenProducto($producto),
            ],
        ]);
    }
}
