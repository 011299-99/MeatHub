<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetallePedidoApp extends Model
{
    protected $table = 'detalle_pedidos_app';

    protected $primaryKey = 'id_detalle_pedido_app';

    public $timestamps = false;

    protected $fillable = [
        'id_pedido_app',
        'id_producto',
        'nombre_producto',
        'cantidad_kg',
        'precio_unitario',
        'subtotal',
        'observaciones',
    ];

    public function pedido()
    {
        return $this->belongsTo(PedidoApp::class, 'id_pedido_app', 'id_pedido_app');
    }

    public function producto()
    {
        return $this->belongsTo(Producto::class, 'id_producto', 'id_producto');
    }
}
