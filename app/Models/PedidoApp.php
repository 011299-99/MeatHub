<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PedidoApp extends Model
{
    // ========================================
    // CONFIGURACION DEL MODELO
    // ========================================

    protected $table = 'pedidos_app';

    protected $primaryKey = 'id_pedido_app';

    public $timestamps = false;

    // ========================================
    // CAMPOS PERMITIDOS
    // ========================================

    protected $fillable = [

        // IDENTIFICACION DEL PEDIDO
        'id_cliente_app',
        'folio',
        'tipo_cliente',

        // DATOS DEL CLIENTE
        'nombre_cliente',
        'telefono_cliente',
        'correo_cliente',

        // DATOS DE ENTREGA
        'direccion_entrega',
        'tipo_entrega',
        'fecha_entrega',
        'horario_entrega',
        'notas_cliente',

        // TOTALES DEL PEDIDO
        'subtotal',
        'porcentaje_anticipo',
        'anticipo',
        'restante',
        'total',

        // INFORMACION DEL PAGO ORIGINAL
        'metodo_anticipo',
        'referencia_pago',
        'estado_pago',

        // NUEVOS CAMPOS DE ANTICIPO
        'anticipo_elegido',
        'anticipo_pagado',
        'saldo_pendiente',

        // PAGO EN LINEA
        'proveedor_pago',
        'pago_externo_id',
        'pago_verificado_en',

        // ESTADO Y SEGUIMIENTO
        'estado_pedido',
        'token_seguimiento',
        'fecha_actualizacion_estado',

        // NOTIFICACIONES DE WHATSAPP
        'whatsapp_autorizado',
        'whatsapp_autorizado_en',

        // FECHAS DEL PEDIDO
        'fecha_pedido',
        'fecha_borrado',
    ];

    // ========================================
    // CAMPOS QUE NO SE EXPONEN
    // AUTOMATICAMENTE EN JSON
    // ========================================

    protected $hidden = [
        'token_seguimiento',
    ];

    // ========================================
    // TIPOS DE DATOS
    // ========================================

    protected $casts = [

        // NUMEROS Y TOTALES
        'subtotal' => 'decimal:2',
        'porcentaje_anticipo' => 'decimal:2',
        'anticipo' => 'decimal:2',
        'restante' => 'decimal:2',
        'total' => 'decimal:2',

        // ANTICIPO
        'anticipo_elegido' => 'boolean',
        'anticipo_pagado' => 'decimal:2',
        'saldo_pendiente' => 'decimal:2',

        // WHATSAPP
        'whatsapp_autorizado' => 'boolean',

        // FECHAS
        'fecha_entrega' => 'date',
        'fecha_pedido' => 'datetime',
        'fecha_borrado' => 'datetime',
        'pago_verificado_en' => 'datetime',
        'fecha_actualizacion_estado' => 'datetime',
        'whatsapp_autorizado_en' => 'datetime',
    ];

    // ========================================
    // ESTADOS DISPONIBLES DEL PEDIDO
    // ========================================

    public const ESTADO_PENDIENTE_PAGO = 'Pendiente de pago';

    public const ESTADO_RECIBIDO = 'Recibido';

    public const ESTADO_PREPARACION = 'En preparación';

    public const ESTADO_ENVIADO = 'Pedido enviado';

    public const ESTADO_LISTO_RECOGER = 'Listo para recoger';

    public const ESTADO_ENTREGADO = 'Entregado';

    public const ESTADO_CANCELADO = 'Cancelado';

    // ========================================
    // IDENTIFICAR TIPO DE ENTREGA
    // ========================================

    public function esDomicilio(): bool
    {
        return $this->tipo_entrega === 'Entrega a domicilio';
    }

    public function esRecogerEnTienda(): bool
    {
        return $this->tipo_entrega === 'Recoger en tienda';
    }

    // ========================================
    // OBTENER ESTADOS SEGUN TIPO DE ENTREGA
    // ========================================

    public function estadosDisponibles(): array
    {
        if ($this->esDomicilio()) {

            return [
                self::ESTADO_RECIBIDO,
                self::ESTADO_PREPARACION,
                self::ESTADO_ENVIADO,
                self::ESTADO_ENTREGADO,
                self::ESTADO_CANCELADO,
            ];
        }

        if ($this->esRecogerEnTienda()) {

            return [
                self::ESTADO_RECIBIDO,
                self::ESTADO_PREPARACION,
                self::ESTADO_LISTO_RECOGER,
                self::ESTADO_ENTREGADO,
                self::ESTADO_CANCELADO,
            ];
        }

        return [
            self::ESTADO_RECIBIDO,
            self::ESTADO_PREPARACION,
            self::ESTADO_ENTREGADO,
            self::ESTADO_CANCELADO,
        ];
    }

    // ========================================
    // RELACION CON EL CLIENTE
    // ========================================

    public function cliente()
    {
        return $this->belongsTo(
            ClienteApp::class,
            'id_cliente_app',
            'id_cliente_app'
        );
    }

    // ========================================
    // RELACION CON LOS PRODUCTOS DEL PEDIDO
    // ========================================

    public function detalles()
    {
        return $this->hasMany(
            DetallePedidoApp::class,
            'id_pedido_app',
            'id_pedido_app'
        );
    }

    // ========================================
    // RELACION CON LOS PAGOS
    // ========================================

    public function pagos()
    {
        return $this->hasMany(
            PagoPedidoApp::class,
            'id_pedido_app',
            'id_pedido_app'
        );
    }
}
