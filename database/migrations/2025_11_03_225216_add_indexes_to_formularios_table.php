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
        Schema::table('formularios', function (Blueprint $table) {
            $table->index('fecha_servicio');
            $table->index('correo');
            $table->index('forma_pago');
            $table->index('tipo_servicio');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('formularios', function (Blueprint $table) {
            $table->dropIndex(['fecha_servicio']);
            $table->dropIndex(['correo']);
            $table->dropIndex(['forma_pago']);
            $table->dropIndex(['tipo_servicio']);
        });
    }
};
