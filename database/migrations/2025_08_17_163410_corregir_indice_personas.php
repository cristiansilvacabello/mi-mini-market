<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Eliminar la foreign key
        DB::statement('ALTER TABLE personas DROP FOREIGN KEY personas_documento_id_foreign');

        // 2. Eliminar índice único sobre documento_id
        DB::statement('ALTER TABLE personas DROP INDEX personas_documento_id_unique');

        // 3. Crear índice único compuesto documento_id + numero_documento
        DB::statement('ALTER TABLE personas ADD CONSTRAINT unique_documento_numero UNIQUE (documento_id, numero_documento)');

        // 4. Volver a crear la foreign key
        DB::statement('ALTER TABLE personas ADD CONSTRAINT personas_documento_id_foreign FOREIGN KEY (documento_id) REFERENCES documentos(id) ON DELETE CASCADE');
    }

    public function down(): void
    {
        // Revertir cambios
        DB::statement('ALTER TABLE personas DROP FOREIGN KEY personas_documento_id_foreign');
        DB::statement('ALTER TABLE personas DROP INDEX unique_documento_numero');
        DB::statement('ALTER TABLE personas ADD UNIQUE INDEX personas_documento_id_unique (documento_id)');
        DB::statement('ALTER TABLE personas ADD CONSTRAINT personas_documento_id_foreign FOREIGN KEY (documento_id) REFERENCES documentos(id) ON DELETE CASCADE');
    }
};
