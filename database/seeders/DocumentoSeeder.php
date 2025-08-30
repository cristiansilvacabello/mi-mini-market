<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Documento;

class DocumentoSeeder extends Seeder
{
    public function run(): void
    {
        $documentos = [
            ['tipo_documento' => 'RUT'],
            ['tipo_documento' => 'DNI'],
            ['tipo_documento' => 'CI'],
            ['tipo_documento' => 'Pasaporte'],
            ['tipo_documento' => 'Otro']
        ];

        foreach ($documentos as $documento) {
            Documento::create($documento);
        }
    }
}