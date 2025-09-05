<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Cambia la columna isbn para que acepte NULL.
        // Usamos SQL directo para evitar la dependencia de doctrine/dbal.
        if (Schema::hasTable('books')) {
            DB::statement("ALTER TABLE `books` MODIFY `isbn` VARCHAR(255) NULL;");
        }
    }

    public function down()
    {
        // Volver a NOT NULL sin valor por defecto puede fallar si existen filas sin ISBN.
        // Establecemos default vacío y NOT NULL para revertir de forma segura.
        if (Schema::hasTable('books')) {
            DB::statement("ALTER TABLE `books` MODIFY `isbn` VARCHAR(255) NOT NULL DEFAULT '';");
        }
    }
};
