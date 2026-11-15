<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Laravel\Sanctum\HasApiTokens;

class ClienteApp extends Authenticatable
{
    use HasApiTokens;

    protected $table = 'clientes_app';

    protected $primaryKey = 'id_cliente_app';

    public $timestamps = false;

    protected $fillable = [
        'nombre',
        'telefono',
        'correo',
        'contrasena',
        'estado',
        'fecha_registro',
        'fecha_borrado',
    ];

    protected $hidden = [
        'contrasena',
    ];

    public function getAuthPasswordName()
    {
        return 'contrasena';
    }

    public function pedidos()
    {
        return $this->hasMany(
            PedidoApp::class,
            'id_cliente_app',
            'id_cliente_app'
        );
    }
}
