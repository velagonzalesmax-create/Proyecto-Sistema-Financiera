<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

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
            } else {
                $table->string('frecuencia', 50)->default('mensual')->change();
            }

            if (Schema::hasColumn('pagos_recurrentes', 'estado')) {
                $table->string('estado', 50)->default('pendiente')->change();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pagos_recurrentes', function (Blueprint $table) {
            if (Schema::hasColumn('pagos_recurrentes', 'frecuencia')) {
                // Revert changes if needed
            }
        });
    }
};
