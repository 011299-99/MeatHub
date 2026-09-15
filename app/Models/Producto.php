<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    protected $table = 'productos';

    protected $primaryKey = 'id_producto';

    public $timestamps = false;

    protected $fillable = [
        'id_categoria',
        'id_proveedor',
        'nombre_producto',
        'descripcion',
        'precio_kg',
        'stock_kg',
        'stock_minimo',
        'unidad_medida',
        'imagen',
        'estado',
        'fecha_registro',
        'fecha_borrado',
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class, 'id_categoria', 'id_categoria');
    }

    public function proveedor()
    {
        return $this->belongsTo(Proveedor::class, 'id_proveedor', 'id_proveedor');
    }
}