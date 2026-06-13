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
        Schema::create('armaduras', function (Blueprint $table) {
            $table->id(); // O autoIncrement() já é implícito no id()
            $table->string('nome', 100)->comment('Nome da armadura');
            $table->integer('tipo')->comment('1=Capacete, 2=Peitoral, 3=Braços, 4=Cintura, 5=Perneiras 6=Amuleto');
            $table->integer('rank')->comment('1=Baixo, 2=Alto, 3=Master');
            $table->integer('defesa', unsigned: true)->nullable()->comment('Defesa da armadura');

            // Níveis das habilidades
            $table->integer('nivel_habilidade_1', unsigned: true)->nullable()->comment('Nível da primeira habilidade');
            $table->integer('nivel_habilidade_2', unsigned: true)->nullable()->comment('Nível da segunda habilidade');

            // Cria as colunas, os índices e as Foreign Keys de uma vez só
            $table->foreignId('habilidade_1_id')
                ->nullable()
                ->index() // Adiciona o índice aqui
                ->constrained('habilidades')
                ->onDelete('set null')
                ->comment('ID da primeira habilidade');

            $table->foreignId('habilidade_2_id')
                ->nullable()
                ->index() // Adiciona o índice aqui
                ->constrained('habilidades')
                ->onDelete('set null')
                ->comment('ID da segunda habilidade');

            // Índices adicionais para otimização do CSP
            $table->index('tipo');
            $table->index('rank');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('armaduras');
    }
};
