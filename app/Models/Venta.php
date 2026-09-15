<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    protected $table = 'ventas';

    protected $primaryKey = 'id_venta';

    public $timestamps = false;

    protected $fillable = [
        'id_empleado',
        'id_cliente',
        'fecha_venta',
        'subtotal',
        'descuento',
        'total',
        'metodo_pago',
        'estado',
        'observaciones',
    ];

    public function detalles()
    {
        return $this->hasMany(DetalleVenta::class, 'id_venta', 'id_venta');
    }

    public function empleado()
    {
        return $this->belongsTo(Usuario::class, 'id_empleado', 'id_usuario');
    }

    public function cliente()
    {
        return $this->belongsTo(Usuario::class, 'id_cliente', 'id_usuario');
    }
}