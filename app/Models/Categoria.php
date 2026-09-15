<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Categoria extends Model
{
    protected $table = 'categorias';

    protected $primaryKey = 'id_categoria';

    public $timestamps = false;

    protected $fillable = [
        'nombre_categoria',
        'descripcion',
        'imagen',
        'video',
        'estado',
        'fecha_creacion',
        'fecha_borrado',
    ];
}