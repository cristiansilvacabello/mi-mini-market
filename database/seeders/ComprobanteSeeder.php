<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Comprobante;

class ComprobanteSeeder extends Seeder
{
    public function run(): void
    {
        $comprobantes = [
            ['tipo_comprobante' => 'Boleta'],
            ['tipo_comprobante' => 'Factura'],
            ['tipo_comprobante' => 'Nota de Crédito'],
            ['tipo_comprobante' => 'Nota de Débito']
        ];

        foreach ($comprobantes as $comprobante) {
            Comprobante::create($comprobante);
        }
    }
}