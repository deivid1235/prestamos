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
        Schema::create('plazo_prestamos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre', 100);
            $table->integer('cantidad');
            $table->foreignId('unidad_id')->constrained('unidads')->onDelete('restrict')->onUpdate('cascade');
            $table->boolean('estado')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plazo_prestamos');
    }
};
