<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Invitado;

class InvitadoSeeder extends Seeder
{
    public function run(): void
    {
        $invitados = [
            [
                'nombre' => 'Juan Pérez',
                'telefono' => '2221112233',
                'correo' => 'juan@gmail.com',
                'asistira' => true
            ],
            [
                'nombre' => 'María López',
                'telefono' => '2223334455',
                'correo' => 'maria@gmail.com',
                'asistira' => true
            ],
            [
                'nombre' => 'Carlos García',
                'telefono' => '2225556677',
                'correo' => 'carlos@gmail.com',
                'asistira' => false
            ],
            [
                'nombre' => 'Ana Torres',
                'telefono' => '2227778899',
                'correo' => 'ana@gmail.com',
                'asistira' => true
            ]
        ];

        foreach ($invitados as $invitado) {

            Invitado::create([
                'fiesta_id' => 1,
                'nombre' => $invitado['nombre'],
                'telefono' => $invitado['telefono'],
                'correo' => $invitado['correo'],
                'asistira' => $invitado['asistira']
            ]);

        }
    }
}