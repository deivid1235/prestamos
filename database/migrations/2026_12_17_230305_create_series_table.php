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
        Schema::create('series', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sucursal_id')->constrained('sucursals')->cascadeOnUpdate()->restrictOnDelete();
            $table->foreignId('tipo_comprobante_id')->constrained('gestion_comprobantes')->cascadeOnUpdate()->restrictOnDelete();
            $table->string('serie', 10);
            $table->integer('correlativo_actual')->default(0);
            $table->string('estado', 20)->default('activo');
            $table->unique(['sucursal_id', 'tipo_comprobante_id', 'serie']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('series');
    }
};
