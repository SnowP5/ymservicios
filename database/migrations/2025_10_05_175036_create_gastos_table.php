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
        Schema::create('gastos', function (Blueprint $table) {
            $table->id();
            $table->string('n_factura')->nullable(); // NUMERO DE FACTURA
            $table->string('empresa')->nullable(); // EMPRESA
            $table->foreignId('concepto_id')->constrained('conceptos'); // Relación con tabla clients
            $table->text('descripcion')->nullable(); // Observaciones
            $table->decimal('valor', 10, 2); // Valor
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gastos');
    }
};
