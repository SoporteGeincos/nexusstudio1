<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('proveedores_telefonias', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->string('contacto');
            $table->string('celular');
            $table->string('telefono')->nullable(); // no es necesario llenar
            $table->string('celulares_alternos')->nullable();
            $table->string('correo');
            $table->string('correos_alternos')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proveedores_telefonias');
    }
};
