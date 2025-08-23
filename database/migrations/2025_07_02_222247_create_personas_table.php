<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('personas', function (Blueprint $table) {
            // 1. Eliminar índice único sobre documento_id si existe
            $sm = Schema::getConnection()->getDoctrineSchemaManager();
            $indexes = $sm->listTableIndexes('personas');
            if (isset($indexes['personas_documento_id_unique'])) {
                $table->dropUnique('personas_documento_id_unique');
            }

            // 2. Crear índice único compuesto documento_id + numero_documento
            $table->unique(['documento_id', 'numero_documento'], 'unique_documento_numero');
        });
    }

    public function down(): void
    {
        Schema::table('personas', function (Blueprint $table) {
            $table->dropUnique('unique_documento_numero');
            $table->unique('documento_id', 'personas_documento_id_unique');
        });
    }
};
