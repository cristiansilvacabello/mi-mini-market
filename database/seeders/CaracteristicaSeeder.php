<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Caracteristica;

class CaracteristicaSeeder extends Seeder
{
    public function run(): void
    {
        $caracteristicas = [
            ['nombre' => 'Kilogramo', 'descripcion' => 'Unidad de peso'],
            ['nombre' => 'Gramo', 'descripcion' => 'Unidad de peso'],
            ['nombre' => 'Litro', 'descripcion' => 'Unidad de volumen'],
            ['nombre' => 'Mililitro', 'descripcion' => 'Unidad de volumen'],
            ['nombre' => 'Unidad', 'descripcion' => 'Pieza individual'],
            ['nombre' => 'Paquete', 'descripcion' => 'Conjunto de productos'],
            ['nombre' => 'Caja', 'descripcion' => 'Contenedor'],
            ['nombre' => 'Botella', 'descripcion' => 'Envase de vidrio o plástico'],
            ['nombre' => 'Lata', 'descripcion' => 'Envase metálico'],
            ['nombre' => 'Bolsa', 'descripcion' => 'Envase flexible']
        ];

        foreach ($caracteristicas as $caracteristica) {
            Caracteristica::create($caracteristica);
        }
    }
}