<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Fiesta;
use App\Models\Invitado;
use Illuminate\Http\Request;

class InvitadoController extends Controller
{
    public function store(Request $request, $fiesta_id)
    {
        // Validar datos
        $datos = $request->validate([
            'nombre' => 'required|string|max:255',
            'telefono' => 'nullable|string|max:20',
            'correo' => 'nullable|email',
            'asistira' => 'boolean'
        ]);

        // Verificar que exista la fiesta
        $fiesta = Fiesta::find($fiesta_id);

        if (!$fiesta) {
            return response()->json([
                'mensaje' => 'Fiesta no encontrada'
            ], 404);
        }


        // Crear invitado
        $invitado = $fiesta->invitados()->create($datos);


        return response()->json([
            'mensaje' => 'Invitado registrado correctamente',
            'invitado' => $invitado
        ], 201);
    }
}