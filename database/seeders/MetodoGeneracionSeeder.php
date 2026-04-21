<?php

namespace Database\Seeders;

use App\Models\MetodoGeneracion;
use Illuminate\Database\Seeder;

class MetodoGeneracionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $metodos = [
            [
                'nombre' => 'Congruencial aditivo',
                'descripcion' => 'Generador pseudoaleatorio basado en la recurrencia Vi+1 = (Vi + Vi-k) mod m.',
                'activo' => true,
            ],
            [
                'nombre' => 'Congruencial multiplicativo',
                'descripcion' => 'Generador pseudoaleatorio basado en la recurrencia Vi+1 = (a * Vi) mod m.',
                'activo' => true,
            ],
            [
                'nombre' => 'Congruencial mixto',
                'descripcion' => 'Generador pseudoaleatorio basado en la recurrencia Vi+1 = (a * Vi + c) mod m.',
                'activo' => true,
            ],
            [
                'nombre' => 'Von Neumann',
                'descripcion' => 'Método de cuadrados medios para la generación de números pseudoaleatorios.',
                'activo' => true,
            ],
            [
                'nombre' => 'Fibonacci',
                'descripcion' => 'Método pseudoaleatorio basado en suma de términos anteriores con parámetro de control.',
                'activo' => true,
            ],
        ];

        foreach ($metodos as $metodo) {
            MetodoGeneracion::updateOrCreate(
                ['nombre' => $metodo['nombre']],
                [
                    'descripcion' => $metodo['descripcion'],
                    'activo' => $metodo['activo'],
                ]
            );
        }
    }
}
