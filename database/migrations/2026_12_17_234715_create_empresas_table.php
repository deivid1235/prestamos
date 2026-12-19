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
        Schema::create('empresas', function (Blueprint $table) {
            $table->id();
            $table->string('ruc', 11)->unique();
            $table->string('razon_social', 255);
            $table->string('nombre_comercial', 255)->nullable();
            $table->string('direccion', 255)->nullable();
            $table->string('departamento', 100)->nullable();
            $table->string('provincia', 100)->nullable();
            $table->string('distrito', 100)->nullable();
            $table->string('telefono', 20)->nullable();
            $table->string('celular', 20)->nullable();
            $table->string('correo', 150)->nullable();
            $table->string('sitio_web', 255)->nullable();
            $table->string('logo', 255)->nullable();
            $table->string('rubrica', 255)->nullable();
            $table->string('titulo_web', 255)->nullable();
            $table->string('banco', 100)->nullable();
            $table->string('cuenta_bancaria', 50)->nullable();
            $table->string('cuenta_interbancaria', 30)->nullable();
            $table->string('cuenta_detraccion', 30)->nullable();
            $table->string('yape_numero', 20)->nullable();
            $table->string('yape_titular', 150)->nullable();
            $table->string('yape_qr', 255)->nullable();
            $table->enum('estado', ['activo', 'inactivo'])->default('activo');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('empresas');
    }
};
