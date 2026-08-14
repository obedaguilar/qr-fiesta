<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Invitado;
use Illuminate\Http\Request;

class InvitadoController extends Controller
{
    public function store(Request $request)
    {
        // Validar datos
        $datos = $request->validate([
            'nombre' => 'required|string|max:255',
            'telefono' => 'nullable|string|max:20',
            'correo' => 'nullable|email|unique:invitados,correo',
            'asistira' => 'boolean'
        ]);

        // Crear invitado
        $invitado = Invitado::create([
            'nombre' => $datos['nombre'],
            'telefono' => $datos['telefono'] ?? null,
            'correo' => $datos['correo'] ?? null,
            'asistira' => $datos['asistira'] ?? false,
            'fiesta_id' => 1
        ]);

        // Respuesta

        return response()->json([
            'mensaje' => 'Invitado registrado correctamente',
            'invitado' => $invitado
        ], 201);
    }
}