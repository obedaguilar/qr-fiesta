<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HolaController extends Controller
{
    public function index()
    {
        return response()-> json([
            "mensaje" => "Hola desde un controller"
        ]);
    }
}
