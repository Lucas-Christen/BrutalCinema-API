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
        // Capacidade não é armazenada: é fileiras x assentos_por_fileira
        Schema::create('salas', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 50)->unique();
            $table->unsignedTinyInteger('fileiras');
            $table->unsignedTinyInteger('assentos_por_fileira');
            $table->enum('tipo', ['2D', '3D', 'IMAX'])->default('2D');
            $table->boolean('ativo')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salas');
    }
};
