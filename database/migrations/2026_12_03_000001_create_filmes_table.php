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
        Schema::create('filmes', function (Blueprint $table) {
            $table->id();
            $table->string('titulo', 150);
            $table->text('sinopse')->nullable();
            $table->unsignedSmallInteger('duracao_min');
            $table->enum('classificacao', ['L', '10', '12', '14', '16', '18']);
            $table->string('genero', 50);
            $table->unsignedSmallInteger('ano_lancamento')->nullable();
            $table->boolean('ativo')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('filmes');
    }
};
