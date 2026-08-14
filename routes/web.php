<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\HolaController;
use App\Http\Controllers\Api\FiestaController;
use App\Http\Controllers\Api\InvitadoController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/hola', [HolaController::class, 'index']);

Route::get('/fiestas/{id}', [FiestaController::class, 'show']);

Route::get('/invitados/{id}', [FiestaController::class, 'show']);


