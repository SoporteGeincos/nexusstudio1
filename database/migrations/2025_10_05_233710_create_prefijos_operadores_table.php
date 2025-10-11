<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('prefijos_operadores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('operador_id')->constrained('proveedores_telefonias')->onDelete('cascade');
            $table->string('prefijo', 11); // máximo 11 dígitos
            $table->string('ejemplo', 11)->nullable(); // ejemplo de número, hasta 11 dígitos
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('prefijos_operadores');
    }
};
