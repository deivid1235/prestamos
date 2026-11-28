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
        Schema::create('clientes', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100);
            $table->string('apellidos', 100);
            $table->foreignId('tipodocumento_id')->constrained('tipo_documentos');
            $table->string('numero_documento', 20)->unique();
            $table->string('nacionalidad', 100);
            $table->date('fecha_nacimiento');
            $table->foreignId('genero_id') ->constrained('generos');
            $table->foreignId('estado_civil_id')->constrained('estado_civils');
            $table->foreignId('tipo_cliente_id')->constrained('tipo_clientes');
            $table->string('ocupacion', 100)->nullable();
            $table->string('empresa', 150)->nullable();
            $table->string('cargo', 100)->nullable();
            $table->string('telefono_trabajo', 20)->nullable();
            $table->decimal('ingreso_mensual', 12, 2)->nullable();
            $table->decimal('gastos_mensuales', 12, 2)->nullable();
            $table->decimal('capacidad_pago', 12, 2)->nullable();
            $table->decimal('deudas', 12, 2)->nullable();
            $table->string('banco_principal', 100)->nullable();
            $table->string('numero_cuenta', 30)->nullable();
            $table->foreignId('nivel_riesgo_id')->nullable()->constrained('nivel_riesgos');
            $table->integer('score_financiero')->nullable();
            $table->string('direccion_completa', 255)->nullable();
            $table->string('distrito', 100)->nullable();
            $table->string('ciudad', 100)->nullable();
            $table->string('codigo_postal', 15)->nullable();
            $table->string('telefono_personal', 20);
            $table->string('correo_electronico', 150)->nullable();
            $table->string('foto', 255)->nullable();
            $table->string('foto_dni', 255)->nullable();
            $table->string('codigo_qr', 255)->nullable();
            $table->text('nota')->nullable();
            $table->boolean('estado')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clientes');
    }
};
