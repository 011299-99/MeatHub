<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proveedor extends Model
{
    protected $table = 'proveedores';

    protected $primaryKey = 'id_proveedor';

    public $timestamps = false;

    protected $fillable = [
        'nombre_proveedor',
        'nombre_contacto',
        'telefono',
        'correo',
        'direccion',
        'tipo_producto',
        'estado',
        'fecha_registro',
        'fecha_borrado',
    ];
}