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
    Schema::create('subjects', function (Blueprint $table) {
        $table->id();
        $table->foreignId('exam_id')->constrained()->cascadeOnDelete();
        $table->string('name');
        $table->json('days_of_week')->nullable(); // Usado se for aula recorrente
        $table->date('specific_date')->nullable(); // Usado se for prova/entrega única
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('subjects');
    }
};
