<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('pagos_recurrentes', function (Blueprint $table) {
            if (!Schema::hasColumn('pagos_recurrentes', 'frecuencia')) {
                $table->string('frecuencia', 50)->default('mensual')->after('monto');
            }
            if (!Schema::hasColumn('pagos_recurrentes', 'notificado')) {
                $table->boolean('notificado')->default(false)->after('estado');
            }
        });

        // Asegurar que las columnas en MySQL permitan cualquier valor sin restricciones de enum
        try {
            DB::statement("ALTER TABLE pagos_recurrentes MODIFY frecuencia VARCHAR(50) DEFAULT 'mensual'");
        } catch (\Throwable $e) {
            // Ignorar si el motor no es MySQL o la columna aún no está creada
        }

        try {
            DB::statement("ALTER TABLE pagos_recurrentes MODIFY estado VARCHAR(50) DEFAULT 'pendiente'");
        } catch (\Throwable $e) {
            // Ignorar si el motor no es MySQL
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pagos_recurrentes', function (Blueprint $table) {
            //
        });
    }
};
