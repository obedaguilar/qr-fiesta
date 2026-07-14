<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Fiesta;

class FiestaSeeder extends Seeder
{
    public function run(): void
    {
        Fiesta::create([
            'nombre' => 'Cumpleaños de Obed',
            'fecha' => '2026-08-15',
            'direccion' => 'Salón Las Palmas Puebla'
        ]);
    }
}