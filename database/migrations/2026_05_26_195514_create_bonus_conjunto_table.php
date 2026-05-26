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
        Schema::create('bonus_conjunto', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conjunto_id')->constrained('conjuntos')->onDelete('cascade');
            $table->integer('quantidade_pecas');
            $table->foreignId('habilidade_id')->constrained('habilidades')->onDelete('cascade');
            $table->integer('nivel_habilidade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bonus_conjunto', function (Blueprint $table) {
            $table->dropForeign(['conjunto_id']);
            $table->dropForeign(['habilidade_id']);
        });
        Schema::dropIfExists('bonus_conjunto');
    }
};
