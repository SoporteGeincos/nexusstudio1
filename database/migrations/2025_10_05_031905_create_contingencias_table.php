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
        Schema::create('contingencias', function (Blueprint $table) {
          $table->id();
            $table->string('nombre');
            $table->string('archivo'); // ruta del archivo
            $table->string('tipo_archivo'); // pdf, excel, word, etc.
            $table->text('descripcion')->nullable();
            $table->timestamps(); // created_at y updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contingencias');
    }
};
