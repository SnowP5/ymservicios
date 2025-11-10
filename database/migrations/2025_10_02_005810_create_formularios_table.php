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
        Schema::create('formularios', function (Blueprint $table) {
            $table->id();
            $table->datetime('fecha_servicio'); // Fecha
            $table->string('correo'); // Correo electrónico
            $table->string('tipo_servicio'); // Tipo de servicio
            $table->string('telefono_cliente', 20)->nullable(); // Número de teléfono
            $table->string('nombre_cliente')->nullable(); // Nombre del cliente
            $table->string('forma_pago')->nullable(); // Forma de pago
            $table->decimal('valor_servicio', 10, 2)->nullable(); // Valor del servicio
            $table->string('deuda_con_cliente')->nullable(); // ¿Le debes al cliente?
            $table->decimal('valor_dc', 10, 2)->nullable(); // Valor DC
            $table->string('cliente_te_debe')->nullable(); // ¿El cliente te debe?
            $table->decimal('valor_cd', 10, 2)->nullable(); // Valor CD
            $table->foreignId('cliente_id')->nullable()->constrained('clients'); // Relación con tabla clients
            $table->string('comprobante_pago')->nullable(); // Comprobante de pago (ruta del archivo si lo subes)
            $table->text('observaciones')->nullable(); // Observaciones generales
            $table->decimal('multa',10,2)->nullable(); // multas
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('formularios');
    }
};
