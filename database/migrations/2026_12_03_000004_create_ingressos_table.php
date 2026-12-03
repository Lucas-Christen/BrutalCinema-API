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
        // Assento = (fileira, numero). O UNIQUE impede vender o mesmo assento duas vezes na sessão.
        Schema::create('ingressos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sessao_id')->constrained('sessoes')->restrictOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->char('fileira', 1);
            $table->unsignedTinyInteger('numero');
            $table->string('nome_cliente', 100);
            $table->char('cpf_cliente', 11);
            $table->enum('tipo', ['inteira', 'meia'])->default('inteira');
            $table->decimal('valor_pago', 8, 2);
            $table->timestamps();

            $table->unique(['sessao_id', 'fileira', 'numero']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ingressos');
    }
};
