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
        Schema::create('usuarios', function (Blueprint $table) {
           $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->cascadeOnDelete();
            $table->foreignId('tipo_documento_id')->constrained('tipo_documentos')->restrictOnDelete();
            $table->string('numero_documento', 20)->unique();
            $table->string('nombre', 100);
            $table->string('apellidos', 150);
            $table->date('fecha_nacimiento')->nullable();
            $table->string('correo_personal', 150)->nullable();
            $table->string('celular', 20)->nullable();
            $table->string('direccion', 255)->nullable();
            $table->date('fecha_contratacion')->nullable();
            $table->date('fecha_vencimiento_contrato')->nullable();
            $table->foreignId('sucursal_id')->constrained('sucursals')->restrictOnDelete();
            $table->foreignId('rol_id')->constrained('roles')->restrictOnDelete();
            $table->string('usuario', 50)->unique();
            $table->string('estado', 20)->default('activo');
            $table->string('foto', 255)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('usuarios');
    }
};
