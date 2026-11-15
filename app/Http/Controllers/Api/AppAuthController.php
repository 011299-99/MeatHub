<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ClienteApp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Laravel\Sanctum\PersonalAccessToken;

class AppAuthController extends Controller
{
    // DATOS DEL CLIENTE
    private function datosCliente(ClienteApp $cliente): array
    {
        return [
            'id_cliente_app' => $cliente->id_cliente_app,
            'nombre' => $cliente->nombre,
            'telefono' => $cliente->telefono,
            'correo' => $cliente->correo,
        ];
    }

    // VALIDAR QUE SEA UN CLIENTE AUTENTICADO
    private function clienteAutorizado(Request $request): ?ClienteApp
    {
        $cliente = $request->user();

        if (!($cliente instanceof ClienteApp)) {
            return null;
        }

        if (!($cliente->currentAccessToken() instanceof PersonalAccessToken)) {
            return null;
        }

        if (!$cliente->tokenCan('cliente')) {
            return null;
        }

        if (
            $cliente->estado !== 'Activo' ||
            $cliente->fecha_borrado !== null
        ) {
            return null;
        }

        return $cliente;
    }

    // ========================================
    // REGISTRO DE CLIENTES
    // ========================================

    public function registro(Request $request)
    {
        $request->merge([
            'correo' => strtolower(
                trim((string) $request->input('correo'))
            ),
        ]);

        $datos = $request->validate([
            'nombre' => 'required|string|max:140',
            'telefono' => 'required|string|max:25',
            'correo' => 'required|email|max:140|unique:clientes_app,correo',
            'contrasena' => [
                'required',
                'confirmed',
                Password::min(8)->letters()->numbers(),
            ],
        ]);

        $cliente = ClienteApp::create([
            'nombre' => trim($datos['nombre']),
            'telefono' => trim($datos['telefono']),
            'correo' => $datos['correo'],
            'contrasena' => Hash::make($datos['contrasena']),
            'estado' => 'Activo',
            'fecha_registro' => now(),
            'fecha_borrado' => null,
        ]);

        $token = $cliente->createToken(
            'android-carniceria',
            ['cliente'],
            now()->addDays(30)
        )->plainTextToken;

        return response()->json([
            'ok' => true,
            'mensaje' => 'Cuenta creada correctamente.',
            'data' => [
                'cliente' => $this->datosCliente($cliente),
                'token' => $token,
                'tipo_token' => 'Bearer',
            ],
        ], 201);
    }

    // ========================================
    // INICIO DE SESION
    // ========================================

    public function login(Request $request)
    {
        $request->merge([
            'correo' => strtolower(
                trim((string) $request->input('correo'))
            ),
        ]);

        $datos = $request->validate([
            'correo' => 'required|email',
            'contrasena' => 'required|string',
        ]);

        $cliente = ClienteApp::where(
            'correo',
            $datos['correo']
        )->first();

        if (
            !$cliente ||
            !$cliente->contrasena ||
            !Hash::check(
                $datos['contrasena'],
                $cliente->contrasena
            )
        ) {
            return response()->json([
                'ok' => false,
                'mensaje' => 'Correo o contraseña incorrectos.',
            ], 401);
        }

        if (
            $cliente->estado !== 'Activo' ||
            $cliente->fecha_borrado !== null
        ) {
            return response()->json([
                'ok' => false,
                'mensaje' => 'La cuenta está desactivada.',
            ], 403);
        }

        $token = $cliente->createToken(
            'android-carniceria',
            ['cliente'],
            now()->addDays(30)
        )->plainTextToken;

        return response()->json([
            'ok' => true,
            'mensaje' => 'Sesión iniciada correctamente.',
            'data' => [
                'cliente' => $this->datosCliente($cliente),
                'token' => $token,
                'tipo_token' => 'Bearer',
            ],
        ]);
    }

    // ========================================
    // CONSULTAR PERFIL
    // ========================================

    public function perfil(Request $request)
    {
        $cliente = $this->clienteAutorizado($request);

        if (!$cliente) {
            return response()->json([
                'ok' => false,
                'mensaje' => 'Acceso no autorizado.',
            ], 403);
        }

        return response()->json([
            'ok' => true,
            'data' => [
                'cliente' => $this->datosCliente($cliente),
            ],
        ]);
    }

    // ========================================
    // CERRAR SESION
    // ========================================

    public function logout(Request $request)
    {
        $cliente = $this->clienteAutorizado($request);

        if (!$cliente) {
            return response()->json([
                'ok' => false,
                'mensaje' => 'Acceso no autorizado.',
            ], 403);
        }

        $cliente->currentAccessToken()->delete();

        return response()->json([
            'ok' => true,
            'mensaje' => 'Sesión cerrada correctamente.',
        ]);
    }
}
