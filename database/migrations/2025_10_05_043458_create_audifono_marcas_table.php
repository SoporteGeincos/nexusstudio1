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
        Schema::create('audifono_marca', function (Blueprint $table) {
    $table->id();
    $table->string('nombre');       // Marca, ej: TEROS, JABRA
    $table->string('modelo');       // Modelo, ej: TE-N36
    $table->string('estado');       // Estado por defecto, ej: Nuevo
    $table->text('descripcion')->nullable();
    $table->timestamps();
});

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audifono_marcas');
    }
};
