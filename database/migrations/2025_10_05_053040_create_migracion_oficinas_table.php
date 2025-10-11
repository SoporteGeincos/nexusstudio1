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
        Schema::create('migracion_oficinas', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('estado'); // activo, pendiente, finalizado, etc.
            $table->text('descripcion')->nullable();
            $table->integer('piso');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('migracion_oficinas');
    }
};
