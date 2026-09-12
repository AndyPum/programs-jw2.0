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
        Schema::create('midweek_programs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('congregation_id')->nullable()->constrained('congregations')->nullOnDelete();
            $table->date('week_start');
            $table->boolean('is_special')->default(false);
            $table->string('special_reason')->nullable();
            $table->string('chairman')->nullable();
            $table->string('opening_song')->nullable();
            $table->string('closing_song')->nullable();
            $table->string('prayer')->nullable();
            $table->json('payload');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('midweek_programs');
    }
};
