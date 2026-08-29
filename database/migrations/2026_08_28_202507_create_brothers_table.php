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
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('congregation_id')->nullable()->constrained('congregations')->nullOnDelete();
            $table->integer('couple_id')->nullable();
            $table->string('name')->nullable();
            $table->integer('privilege')->default(0);
            $table->integer('genre')->nullable();
            $table->integer('age')->nullable();
            $table->boolean('marital_status')->nullable();
            $table->boolean('baptized')->nullable();
            $table->date('last_asignation')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('brothers');
    }
};