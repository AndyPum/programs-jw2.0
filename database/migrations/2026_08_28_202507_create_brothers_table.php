<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('brothers', function (Blueprint $table) {
            $table->id();
             $table->foreignId('congregation_id')->nullable()->constrained('congregations')->nullOnDelete();
            $table->string('name');
            $table->string('privilege');
            $table->integer('genre');
            $table->integer('age');
            $table->boolean('marital_status');
            $table->boolean('baptized');
            $table->date('last_asignation')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('brothers');
    }
};