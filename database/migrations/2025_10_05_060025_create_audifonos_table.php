<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('audifonos', function (Blueprint $table) {
            $table->id();
            $table->string('codigo')->unique(); // Ej: 609ADF-001

            // FK hacia migracion_oficinas
            $table->foreignId('oficina_id')
                  ->constrained('migracion_oficinas')
                  ->onDelete('cascade');

            // FK hacia audifono_marca
            $table->foreignId('audifono_marca_id')
                  ->constrained('audifono_marca')
                  ->onDelete('cascade');

            // FK hacia audifono_estado
            $table->foreignId('audifono_estado_id')
                  ->constrained('audifono_estado')
                  ->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('audifonos');
    }
};
