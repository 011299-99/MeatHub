<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ClienteApp;
use App\Models\DetallePedidoApp;
use App\Models\PedidoApp;
use App\Models\Producto;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Laravel\Sanctum\PersonalAccessToken;

class AppPedidoController extends Controller
{
    // ========================================
    // PEDIDOS DE INVITADOS
    // ========================================

    public function storeInvitado(Request $request): JsonResponse
    {
        return $this->guardarPedido(
            $request,
            false,
            null
        );
    }

    // ========================================
    // PEDIDOS DE CLIENTES REGISTRADOS
    // ========================================

    public function storeCliente(Request $request): JsonResponse
    {
        $cliente = $request->user();

        if (
            !($cliente instanceof ClienteApp) ||
            !($cliente->currentAccessToken() instanceof PersonalAccessToken) ||
            !$cliente->tokenCan('cliente') ||
            $cliente->estado !== 'Activo' ||
            $cliente->fecha_borrado !== null
        ) {
            return response()->json([
                'ok' => false,
                'mensaje' => 'No tienes permiso para registrar pedidos.',
            ], 403);
        }

        return $this->guardarPedido(
            $request,
            true,
            $cliente
        );
    }

    // ========================================
    // FUNCION GENERAL PARA CREAR PEDIDOS
    // ========================================

    private function guardarPedido(
        Request $request,
        bool $registrado,
        ?ClienteApp $clienteRegistrado
    ): JsonResponse {

        // ====================================
        // VALIDAR DATOS
        // ====================================

        $datos = $request->validate([

            'cliente' => 'required|array',

            'cliente.nombre' =>
                'required|string|max:140',

            'cliente.telefono' =>
                'required|string|max:25',

            'cliente.correo' =>
                'required|email|max:140',

            'cliente.tipo_entrega' =>
                'required|in:Recoger en tienda,Entrega a domicilio',

            'cliente.direccion_entrega' =>
                'nullable|string|max:600',

            'cliente.fecha_entrega' =>
                'nullable|date',

            'cliente.horario_entrega' =>
                'nullable|string|max:60',

            'cliente.notas' =>
                'nullable|string|max:800',

            // Eleccion del anticipo
            'pagar_anticipo' =>
                'sometimes|boolean',

            // Indica que Android puede continuar
            // con el proceso de Mercado Pago.
            'flujo_pago' =>
                'sometimes|in:mercadopago',

            // Consentimiento de WhatsApp
            'cliente.whatsapp_autorizado' =>
                'sometimes|boolean',

            // Productos
            'productos' =>
                'required|array|min:1',

            'productos.*.id_producto' =>
                'required|integer|distinct|exists:productos,id_producto',

            'productos.*.cantidad_kg' =>
                'required|numeric|min:0.01',

            'productos.*.observaciones' =>
                'nullable|string|max:400',
        ]);

        // ====================================
        // REGLAS DE ANTICIPO
        // ====================================

        // Invitado:
        // siempre debe pagar anticipo.
        //
        // Registrado:
        // decide si quiere pagarlo.

        $pagarAnticipo = !$registrado
            || (bool) ($datos['pagar_anticipo'] ?? false);

        // Para evitar que la version anterior
        // de Android muestre un pedido pendiente
        // como si ya estuviera confirmado,
        // se exige indicar el nuevo flujo de pago.

        if (
            $pagarAnticipo &&
            ($datos['flujo_pago'] ?? null) !== 'mercadopago'
        ) {
            return response()->json([
                'ok' => false,
                'mensaje' =>
                    'Este pedido necesita el nuevo proceso '
                    . 'de pago con Mercado Pago. '
                    . 'Actualiza la aplicación para continuar.',
            ], 422);
        }

        // ====================================
        // TIPO DE ENTREGA
        // ====================================

        $contacto = $datos['cliente'];

        $tipoEntrega = $contacto['tipo_entrega'];

        $direccion = trim(
            (string) (
                $contacto['direccion_entrega'] ?? ''
            )
        );

        if (
            $tipoEntrega === 'Entrega a domicilio' &&
            $direccion === ''
        ) {
            return response()->json([
                'ok' => false,
                'mensaje' =>
                    'Debes escribir la dirección de entrega.',
            ], 422);
        }

        // ====================================
        // CONSENTIMIENTO WHATSAPP
        // ====================================

        $whatsappAutorizado = (bool) (
            $contacto['whatsapp_autorizado'] ?? false
        );

        // ====================================
        // INICIAR TRANSACCION
        // ====================================

        try {

            DB::beginTransaction();

            // ====================================
            // IDENTIFICAR CLIENTE
            // ====================================

            if ($registrado) {

                // La identidad verdadera se obtiene
                // del token de Laravel Sanctum.

                $cliente = $clienteRegistrado;

                $nombre = $cliente->nombre;
                $telefono = $cliente->telefono;
                $correo = $cliente->correo;

            } else {

                $nombre = trim(
                    $contacto['nombre']
                );

                $telefono = trim(
                    $contacto['telefono']
                );

                $correo = strtolower(
                    trim($contacto['correo'])
                );

                $cliente = ClienteApp::where(
                    'correo',
                    $correo
                )
                    ->lockForUpdate()
                    ->first();

                // Un invitado no puede utilizar
                // una cuenta que tiene contraseña.

                if (
                    $cliente &&
                    !empty($cliente->contrasena)
                ) {

                    DB::rollBack();

                    return response()->json([
                        'ok' => false,
                        'mensaje' =>
                            'Este correo ya tiene una cuenta. '
                            . 'Inicia sesión para hacer tu pedido.',
                    ], 409);
                }

                if (!$cliente) {

                    $cliente = ClienteApp::create([
                        'nombre' => $nombre,
                        'telefono' => $telefono,
                        'correo' => $correo,
                        'estado' => 'Activo',
                        'fecha_registro' => now(),
                        'fecha_borrado' => null,
                    ]);

                } else {

                    $cliente->update([
                        'nombre' => $nombre,
                        'telefono' => $telefono,
                        'estado' => 'Activo',
                        'fecha_borrado' => null,
                    ]);
                }
            }

            // ====================================
            // VALIDAR PRODUCTOS
            // ====================================

            $subtotal = 0;
            $detalles = [];

            $productosSolicitados = collect(
                $datos['productos']
            )
                ->sortBy('id_producto')
                ->values();

            foreach ($productosSolicitados as $item) {

                $producto = Producto::where(
                    'id_producto',
                    $item['id_producto']
                )
                    ->where('estado', 'Disponible')
                    ->lockForUpdate()
                    ->first();

                if (!$producto) {

                    DB::rollBack();

                    return response()->json([
                        'ok' => false,
                        'mensaje' =>
                            'Uno de los productos ya no está disponible.',
                    ], 422);
                }

                $cantidad = (float) (
                    $item['cantidad_kg']
                );

                // Máximo tres decimales

                if (
                    abs(
                        $cantidad * 1000 -
                        round($cantidad * 1000)
                    ) > 0.00001
                ) {

                    DB::rollBack();

                    return response()->json([
                        'ok' => false,
                        'mensaje' =>
                            'Las cantidades permiten máximo tres decimales.',
                    ], 422);
                }

                // ====================================
                // REVISAR UNIDAD DE MEDIDA
                // ====================================

                $unidad = strtolower(
                    trim(
                        (string) $producto->unidad_medida
                    )
                );

                $porMedida =
                    in_array(
                        $unidad,
                        ['kg', 'g', 'l', 'ml'],
                        true
                    ) ||
                    str_starts_with(
                        $unidad,
                        'kilo'
                    ) ||
                    str_starts_with(
                        $unidad,
                        'gram'
                    ) ||
                    str_starts_with(
                        $unidad,
                        'litro'
                    ) ||
                    str_starts_with(
                        $unidad,
                        'mililit'
                    );

                if (
                    !$porMedida &&
                    floor($cantidad) != $cantidad
                ) {

                    DB::rollBack();

                    return response()->json([
                        'ok' => false,
                        'mensaje' =>
                            'Este producto se vende por unidades enteras.',
                    ], 422);
                }

                // ====================================
                // VALIDAR EXISTENCIAS
                // ====================================

                $stock = (float) (
                    $producto->stock_kg
                );

                $nombreProducto =
                    $producto->nombre_producto
                    ?? $producto->nombre
                    ?? 'Producto';

                if ($cantidad > $stock) {

                    DB::rollBack();

                    return response()->json([
                        'ok' => false,
                        'mensaje' =>
                            'No hay stock suficiente para '
                            . $nombreProducto . '.',
                    ], 422);
                }

                // ====================================
                // CALCULAR IMPORTE
                // ====================================

                $precio = (float) (
                    $producto->precio_kg
                );

                $importe = round(
                    $cantidad * $precio,
                    2
                );

                $subtotal += $importe;

                $detalles[] = [
                    'id_producto' =>
                        $producto->id_producto,

                    'nombre_producto' =>
                        $nombreProducto,

                    'cantidad_kg' =>
                        $cantidad,

                    'precio_unitario' =>
                        $precio,

                    'subtotal' =>
                        $importe,

                    'observaciones' =>
                        $item['observaciones'] ?? null,
                ];
            }

            // ====================================
            // CALCULAR TOTALES
            // ====================================

            $subtotal = round(
                $subtotal,
                2
            );

            $total = $subtotal;

            $porcentajeAnticipo = 30;

            $anticipoCalculado = round(
                $total * 0.30,
                2
            );

            // Si no eligio pagar anticipo,
            // no se requiere un cobro inicial.

            $anticipo = $pagarAnticipo
                ? $anticipoCalculado
                : 0;

            // El restante previsto despues de
            // realizar el anticipo.

            $restante = round(
                $total - $anticipo,
                2
            );

            // Todavia no ha llegado ningun pago.

            $anticipoPagado = 0;

            // Mientras no se pague,
            // la cantidad adeudada es el total.

            $saldoPendiente = $total;

            // ====================================
            // DETERMINAR ESTADO INICIAL
            // ====================================

            if ($pagarAnticipo) {

                $estadoPedido =
                    PedidoApp::ESTADO_PENDIENTE_PAGO;

            } else {

                $estadoPedido =
                    PedidoApp::ESTADO_RECIBIDO;
            }

            // ====================================
            // GENERAR FOLIO Y CODIGO PRIVADO
            // ====================================

            $folio =
                'PED-APP-' .
                now()->format('YmdHis') .
                '-' .
                strtoupper(Str::random(6));

            $tokenSeguimiento = Str::random(64);

            // ====================================
            // GUARDAR PEDIDO
            // ====================================

            $pedido = PedidoApp::create([

                'id_cliente_app' =>
                    $cliente->id_cliente_app,

                'folio' => $folio,

                'tipo_cliente' =>
                    $registrado ? 'Registrado' : 'Invitado',

                'nombre_cliente' => $nombre,
                'telefono_cliente' => $telefono,
                'correo_cliente' => $correo,

                'tipo_entrega' => $tipoEntrega,

                'direccion_entrega' =>
                    $tipoEntrega === 'Entrega a domicilio'
                        ? $direccion
                        : null,

                'fecha_entrega' =>
                    $contacto['fecha_entrega'] ?? null,

                'horario_entrega' =>
                    $contacto['horario_entrega'] ?? null,

                'notas_cliente' =>
                    $contacto['notas'] ?? null,

                // IMPORTES
                'subtotal' => $subtotal,

                'porcentaje_anticipo' =>
                    $porcentajeAnticipo,

                'anticipo' => $anticipo,

                'restante' => $restante,

                'total' => $total,

                // CONTROL DE PAGO
                'anticipo_elegido' => $pagarAnticipo,

                'anticipo_pagado' => $anticipoPagado,

                'saldo_pendiente' => $saldoPendiente,

                'metodo_anticipo' =>
                    $pagarAnticipo
                        ? 'Mercado Pago'
                        : 'Pendiente',

                'referencia_pago' => null,

                'estado_pago' => 'Pendiente',

                'proveedor_pago' =>
                    $pagarAnticipo
                        ? 'Mercado Pago'
                        : null,

                'pago_externo_id' => null,

                'pago_verificado_en' => null,

                // ESTADO DEL PEDIDO
                'estado_pedido' => $estadoPedido,

                'fecha_actualizacion_estado' =>
                    now(),

                // SEGUIMIENTO
                'token_seguimiento' =>
                    $tokenSeguimiento,

                // WHATSAPP
                'whatsapp_autorizado' =>
                    $whatsappAutorizado,

                'whatsapp_autorizado_en' =>
                    $whatsappAutorizado
                        ? now()
                        : null,

                // FECHAS
                'fecha_pedido' => now(),

                'fecha_borrado' => null,
            ]);

            // ====================================
            // GUARDAR PRODUCTOS DEL PEDIDO
            // ====================================

            foreach ($detalles as $detalle) {

                DetallePedidoApp::create([

                    'id_pedido_app' =>
                        $pedido->id_pedido_app,

                    'id_producto' =>
                        $detalle['id_producto'],

                    'nombre_producto' =>
                        $detalle['nombre_producto'],

                    'cantidad_kg' =>
                        $detalle['cantidad_kg'],

                    'precio_unitario' =>
                        $detalle['precio_unitario'],

                    'subtotal' =>
                        $detalle['subtotal'],

                    'observaciones' =>
                        $detalle['observaciones'],
                ]);
            }

            // ====================================
            // REGISTRAR AVISO DE CORREO SIN ENVIARLO
            // ====================================

            // Se guarda en la misma transaccion que el pedido.
            // El envio por Gmail se realizara por separado
            // mediante: php artisan pedidos:enviar-correos
            // Esto evita que Android espere al servidor SMTP.

            DB::table('avisos_correo_pedidos')->insertOrIgnore([
                'id_pedido_app' => (int) $pedido->id_pedido_app,
                'tipo' => $pagarAnticipo
                    ? 'pendiente'
                    : 'confirmacion',
                'estado' => 'pendiente',
                'intentos' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::commit();

            // ====================================
            // RESPUESTA PARA ANDROID
            // ====================================

            $respuesta = [
                'id_pedido_app' =>
                    $pedido->id_pedido_app,

                'folio' => $pedido->folio,

                'tipo_cliente' =>
                    $pedido->tipo_cliente,

                'tipo_entrega' =>
                    $pedido->tipo_entrega,

                'subtotal' =>
                    (float) $pedido->subtotal,

                'porcentaje_anticipo' =>
                    (float) $pedido->porcentaje_anticipo,

                'anticipo' =>
                    (float) $pedido->anticipo,

                'anticipo_elegido' =>
                    (bool) $pedido->anticipo_elegido,

                'anticipo_pagado' =>
                    (float) $pedido->anticipo_pagado,

                'restante' =>
                    (float) $pedido->restante,

                'saldo_pendiente' =>
                    (float) $pedido->saldo_pendiente,

                'total' =>
                    (float) $pedido->total,

                'estado_pago' =>
                    $pedido->estado_pago,

                'estado_pedido' =>
                    $pedido->estado_pedido,

                'pago_requerido' => $pagarAnticipo,
            ];

            // El invitado necesita este codigo
            // para iniciar el pago y consultar
            // posteriormente su pedido.
            //
            // Debe guardarse de forma privada
            // dentro de la aplicacion.

            if (!$registrado) {

                $respuesta['token_seguimiento'] =
                    $tokenSeguimiento;
            }

            return response()->json([
                'ok' => true,

                'mensaje' => $pagarAnticipo
                    ? 'Pedido pendiente de anticipo. '
                      . 'Continúa con Mercado Pago.'
                    : 'Pedido recibido correctamente.',

                'data' => $respuesta,

            ], $pagarAnticipo ? 202 : 201);

        } catch (\Throwable $e) {

            DB::rollBack();

            Log::error(
                'Error al crear pedido de la aplicación',
                [
                    'mensaje' => $e->getMessage(),
                ]
            );

            return response()->json([
                'ok' => false,
                'mensaje' =>
                    'No se pudo registrar el pedido.',
            ], 500);
        }
    }

    // ========================================
    // HISTORIAL DEL CLIENTE REGISTRADO
    // ========================================

    public function misPedidos(Request $request): JsonResponse
    {
        $cliente = $this->clienteRegistradoAutorizado($request);

        if (!$cliente) {
            return response()->json([
                'ok' => false,
                'mensaje' => 'No tienes permiso para consultar estos pedidos.',
            ], 403);
        }

        $datos = $request->validate([
            'page' => 'sometimes|integer|min:1',
            'por_pagina' => 'sometimes|integer|min:1|max:30',
        ]);

        $porPagina = (int) ($datos['por_pagina'] ?? 10);

        // La identidad se obtiene de Sanctum, no del correo
        // ni de un ID enviado por Android. Los pedidos de
        // invitados no se mezclan aunque compartan correo.
        $pagina = PedidoApp::query()
            ->where('id_cliente_app', $cliente->id_cliente_app)
            ->where('tipo_cliente', 'Registrado')
            ->whereNull('fecha_borrado')
            ->withCount('detalles')
            ->orderByDesc('fecha_pedido')
            ->orderByDesc('id_pedido_app')
            ->paginate($porPagina);

        $pedidos = $pagina->getCollection()
            ->map(fn (PedidoApp $pedido) =>
                $this->datosPedidoParaAndroid($pedido)
            )
            ->values()
            ->all();

        return response()->json([
            'ok' => true,
            'mensaje' => 'Historial consultado correctamente.',
            'data' => [
                'pedidos' => $pedidos,
                'paginacion' => [
                    'pagina_actual' => $pagina->currentPage(),
                    'total_paginas' => $pagina->lastPage(),
                    'por_pagina' => $pagina->perPage(),
                    'total_registros' => $pagina->total(),
                    'hay_mas' => $pagina->hasMorePages(),
                ],
            ],
        ])->header('Cache-Control', 'private, no-store');
    }

    // ========================================
    // DETALLE DEL PEDIDO DEL CLIENTE
    // ========================================

    public function detalleCliente(
        Request $request,
        int $id
    ): JsonResponse {
        $cliente = $this->clienteRegistradoAutorizado($request);

        if (!$cliente) {
            return response()->json([
                'ok' => false,
                'mensaje' => 'No tienes permiso para consultar este pedido.',
            ], 403);
        }

        $pedido = PedidoApp::query()
            ->where('id_pedido_app', $id)
            ->where('id_cliente_app', $cliente->id_cliente_app)
            ->where('tipo_cliente', 'Registrado')
            ->whereNull('fecha_borrado')
            ->with('detalles')
            ->first();

        if (!$pedido) {
            return response()->json([
                'ok' => false,
                'mensaje' => 'Pedido no encontrado.',
            ], 404);
        }

        $respuesta = $this->datosPedidoParaAndroid($pedido);

        // Los datos del detalle son una fotografía del pedido
        // original; no se calculan con precios actuales.
        $respuesta['productos'] = $pedido->detalles
            ->map(fn (DetallePedidoApp $detalle) => [
                'id_producto' => (int) $detalle->id_producto,
                'nombre_producto' => (string) ($detalle->nombre_producto ?? 'Producto'),
                'cantidad_kg' => (float) $detalle->cantidad_kg,
                'precio_unitario' => (float) $detalle->precio_unitario,
                'subtotal' => (float) $detalle->subtotal,
                'observaciones' => $detalle->observaciones,
            ])
            ->values()
            ->all();

        return response()->json([
            'ok' => true,
            'mensaje' => 'Detalle consultado correctamente.',
            'data' => $respuesta,
        ])->header('Cache-Control', 'private, no-store');
    }

    // ========================================
    // CLIENTE ACTIVO CON TOKEN SANCTUM VALIDO
    // ========================================

    private function clienteRegistradoAutorizado(
        Request $request
    ): ?ClienteApp {
        $cliente = $request->user();

        if (
            !($cliente instanceof ClienteApp) ||
            !($cliente->currentAccessToken() instanceof PersonalAccessToken) ||
            !$cliente->tokenCan('cliente') ||
            $cliente->estado !== 'Activo' ||
            $cliente->fecha_borrado !== null
        ) {
            return null;
        }

        return $cliente;
    }

    // ========================================
    // CAMPOS PUBLICOS DEL HISTORIAL
    // ========================================

    private function datosPedidoParaAndroid(
        PedidoApp $pedido
    ): array {
        // No devolver token_seguimiento, contraseñas ni
        // identificadores internos de Mercado Pago.
        $cantidadProductos = $pedido->relationLoaded('detalles')
            ? $pedido->detalles->count()
            : (int) ($pedido->detalles_count ?? 0);

        return [
            'id_pedido_app' => (int) $pedido->id_pedido_app,
            'folio' => $pedido->folio,
            'fecha_pedido' => $pedido->fecha_pedido
                ? (string) $pedido->fecha_pedido
                : null,
            'fecha_entrega' => $pedido->fecha_entrega
                ? (string) $pedido->fecha_entrega
                : null,
            'horario_entrega' => $pedido->horario_entrega,
            'tipo_entrega' => $pedido->tipo_entrega,
            'direccion_entrega' => $pedido->direccion_entrega,
            'notas_cliente' => $pedido->notas_cliente,
            'cantidad_productos' => $cantidadProductos,
            'subtotal' => (float) $pedido->subtotal,
            'porcentaje_anticipo' => (float) $pedido->porcentaje_anticipo,
            'anticipo' => (float) $pedido->anticipo,
            'anticipo_elegido' => (bool) $pedido->anticipo_elegido,
            'anticipo_pagado' => (float) $pedido->anticipo_pagado,
            'restante' => (float) $pedido->restante,
            'saldo_pendiente' => (float) $pedido->saldo_pendiente,
            'total' => (float) $pedido->total,
            'estado_pago' => $pedido->estado_pago,
            'estado_pedido' => $pedido->estado_pedido,
            'pago_requerido' =>
                (bool) $pedido->anticipo_elegido &&
                $pedido->estado_pedido === PedidoApp::ESTADO_PENDIENTE_PAGO,
            'pago_verificado_en' => $pedido->pago_verificado_en
                ? (string) $pedido->pago_verificado_en
                : null,
            'fecha_actualizacion_estado' => $pedido->fecha_actualizacion_estado
                ? (string) $pedido->fecha_actualizacion_estado
                : null,
        ];
    }

    // ========================================
    // SEGUIMIENTO SEGURO DE INVITADOS
    // ========================================

    public function detalleInvitado(Request $request): JsonResponse
    {
        // El folio por si solo NO permite consultar el pedido.
        // El invitado debe conocer el token privado de 64 caracteres.
        $datos = $request->validate([
            'folio' => 'required|string|max:40',
            'token_seguimiento' => 'required|string|size:64',
        ]);

        $pedido = PedidoApp::query()
            ->where('folio', $datos['folio'])
            ->where('token_seguimiento', $datos['token_seguimiento'])
            ->where('tipo_cliente', 'Invitado')
            ->whereNull('fecha_borrado')
            ->with('detalles')
            ->first();

        if (!$pedido) {
            return response()->json([
                'ok' => false,
                'mensaje' => 'Pedido no encontrado o acceso incorrecto.',
            ], 404);
        }

        // Reutilizar los mismos campos del historial de registrados,
        // sin devolver el token privado, claves ni referencias de cobro.
        $respuesta = $this->datosPedidoParaAndroid($pedido);

        $respuesta['productos'] = $pedido->detalles
            ->map(fn (DetallePedidoApp $detalle) => [
                'id_producto' => (int) $detalle->id_producto,
                'nombre_producto' => (string) ($detalle->nombre_producto ?? 'Producto'),
                'cantidad_kg' => (float) $detalle->cantidad_kg,
                'precio_unitario' => (float) $detalle->precio_unitario,
                'subtotal' => (float) $detalle->subtotal,
                'observaciones' => $detalle->observaciones,
            ])
            ->values()
            ->all();

        return response()->json([
            'ok' => true,
            'mensaje' => 'Seguimiento consultado correctamente.',
            'data' => $respuesta,
        ])
            ->header('Cache-Control', 'private, no-store, max-age=0')
            ->header('Pragma', 'no-cache');
    }

    // ========================================
    // CONSULTAR PEDIDO POR FOLIO
    // ========================================

    public function consultar(
        Request $request,
        string $folio
    ): JsonResponse {

        // No revelar pedidos utilizando
        // solamente el folio.
        //
        // El seguimiento de invitados tendrá
        // una ruta con verificación privada.

        return response()->json([
            'ok' => false,
            'mensaje' =>
                'El seguimiento público todavía '
                . 'no está disponible.',
        ], 403);
    }
}
