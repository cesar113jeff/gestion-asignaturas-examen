<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Asignatura;

class AsignaturaSeeder extends Seeder
{
    public function run(): void
    {
        Asignatura::create([
            'nombre' => 'Matemáticas',
            'nivel' => 'Básico'
        ]);

        Asignatura::create([
            'nombre' => 'Física',
            'nivel' => 'Intermedio'
        ]);

        Asignatura::create([
            'nombre' => 'Química',
            'nivel' => 'Avanzado'
        ]);
    }
}