<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVlansTable extends Migration
{
    public function up()
    {
        Schema::create('vlans', function (Blueprint $table) {
            $table->id();
            $table->integer('vlan'); // número de VLAN
            $table->foreignId('oficina_id')->constrained('migracion_oficinas')->onDelete('cascade');
            $table->string('ip');
            $table->enum('dhcp', ['si', 'no'])->default('no');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('vlans');
    }
}
