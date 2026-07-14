<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Fiesta;
use Illuminate\Http\Request;

class FiestaController extends Controller
{
    public function show($id)
    {
        $fiesta = Fiesta::with('invitados')->find($id);

        if (!$fiesta) {
            return response()->json([
                'mensaje' => 'Fiesta no encontrada'
            ], 404);
        }

        return response()->json($fiesta);
    }
}