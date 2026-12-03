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
        // fim = início + duração do filme + intervalo de limpeza (calculado no controller)
        Schema::create('sessoes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('filme_id')->constrained('filmes')->restrictOnDelete();
            $table->foreignId('sala_id')->constrained('salas')->restrictOnDelete();
            $table->dateTime('inicio');
            $table->dateTime('fim');
            $table->decimal('preco', 8, 2);
            $table->enum('idioma', ['dublado', 'legendado']);
            $table->enum('status', ['agendada', 'cancelada'])->default('agendada');
            $table->timestamps();

            $table->index(['sala_id', 'inicio', 'fim']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sessoes');
    }
};
