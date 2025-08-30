<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Categoria;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            ['nombre' => 'Frutas', 'descripcion' => 'Frutas frescas'],
            ['nombre' => 'Verduras', 'descripcion' => 'Verduras frescas'],
            ['nombre' => 'Bebidas', 'descripcion' => 'Bebidas y refrescos'],
            ['nombre' => 'Lácteos', 'descripcion' => 'Productos lácteos'],
            ['nombre' => 'Carnes', 'descripcion' => 'Carnes y embutidos'],
            ['nombre' => 'Panadería', 'descripcion' => 'Pan y productos de panadería'],
            ['nombre' => 'Limpieza', 'descripcion' => 'Productos de limpieza'],
            ['nombre' => 'Abarrotes', 'descripcion' => 'Productos secos y enlatados']
        ];

        foreach ($categorias as $categoria) {
            Categoria::create($categoria);
        }
    }
}
