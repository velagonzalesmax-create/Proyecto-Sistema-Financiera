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
            if (!Schema::hasColumn('pagos_recurrentes', 'notificado')) {
                $table->boolean('notificado')->default(false)->after('estado');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pagos_recurrentes', function (Blueprint $table) {
            if (Schema::hasColumn('pagos_recurrentes', 'notificado')) {
                $table->dropColumn('notificado');
            }
        });
    }
};
