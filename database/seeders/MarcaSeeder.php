<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Marca;

class MarcaSeeder extends Seeder
{
    public function run(): void
    {
        $marcas = [
            ['nombre' => 'Coca Cola'],
            ['nombre' => 'Pepsi'],
            ['nombre' => 'Nestlé'],
            ['nombre' => 'Danone'],
            ['nombre' => 'Lays'],
            ['nombre' => 'Maggi'],
            ['nombre' => 'Colun'],
            ['nombre' => 'Soprole'],
            ['nombre' => 'Fanta'],
            ['nombre' => 'Sprite'],
            ['nombre' => 'Sin Marca']
        ];

        foreach ($marcas as $marca) {
            Marca::create($marca);
        }
    }
}