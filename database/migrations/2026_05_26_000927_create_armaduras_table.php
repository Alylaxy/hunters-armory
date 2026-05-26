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
            $table->id()->autoIncrement();
            $table->string('nome', 100);
            $table->integer('tipo');
            $table->integer('rank');
            $table->integer('defesa', unsigned: true);
            $table->integer('habilidade_1_id', unsigned: true)->nullable();
            $table->integer('nivel_habilidade_1', unsigned: true)->nullable();
            $table->integer('habilidade_2_id', unsigned: true)->nullable();
            $table->integer('nivel_habilidade_2', unsigned: true)->nullable();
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
