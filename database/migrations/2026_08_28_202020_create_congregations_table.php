<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('congregations', function (Blueprint $table) {
            // Establece congregation_id como clave primaria autoincrementable
            $table->id();
            
            // En caso de que 'name' y 'city' sean texto (corrigiendo el tipo INT de la consulta SQL original)
            $table->string('name');
            $table->string('city');
            
            // Si 'city' o 'name' son IDs numéricos que hacen referencia a otra tabla, usa:
            // $table->integer('name');
            // $table->integer('city');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('congregations');
    }
};