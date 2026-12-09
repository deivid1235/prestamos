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
        Schema::create('prestamos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cliente_id')->constrained('clientes');
            $table->foreignId('estado_civil_id')->constrained('estado_civils');
            $table->string('ocupacion', 100)->nullable();
            $table->decimal('ingreso_mensual', 12, 2)->nullable();
            $table->string('lugar_trabajo', 150)->nullable();
            $table->string('telefono', 20)->nullable();
            $table->string('nombre_aval', 150)->nullable();
            $table->decimal('monto', 12, 2);
            $table->string('formato_pago', 50)->nullable();
            $table->foreignId('tipo_interes_id')->constrained('tipo_interes');
            $table->decimal('tasa_interes', 8, 2)->nullable();
            $table->foreignId('plazo_prestamo_id')->constrained('plazo_prestamos');
            $table->string('proposito_prestamo', 255)->nullable();
            $table->date('fecha_inicio')->nullable();
            $table->date('fecha_primer_pago')->nullable();
            $table->date('fecha_vencimiento')->nullable();
            $table->foreignId('tipo_garantia_id')->constrained('tipo_garantias');
            $table->decimal('valor_estimado', 12, 2)->nullable();
            $table->text('nota')->nullable();
            $table->string('foto_garantia')->nullable();
            $table->string('dni_foto')->nullable();
            $table->string('foto_vivienda')->nullable();
            $table->string('recibo_luz')->nullable();
            $table->string('foto_adicional')->nullable();
            $table->boolean('estado')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('prestamos');
    }
};
