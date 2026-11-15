<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PagoPedidoApp extends Model
{
    protected $table = 'pagos_pedidos_app';

    protected $primaryKey = 'id_pago_pedido_app';

    public $timestamps = false;

    protected $fillable = [
        'id_pedido_app',
        'proveedor_pago',
        'metodo_pago',
        'referencia',
        'monto',
        'estado',
        'respuesta_pago',
        'fecha_pago',
        'fecha_registro',
    ];

    protected $casts = [
        'respuesta_pago' => 'array',
    ];

    public function pedido()
    {
        return $this->belongsTo(PedidoApp::class, 'id_pedido_app', 'id_pedido_app');
    }
}
