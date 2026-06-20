<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('habilidades', function (Blueprint $table) {
            $table->unsignedInteger('secret_habilidade_id')->nullable()->after('max_lvl');
        });
    }

    public function down()
    {
        Schema::table('habilidades', function (Blueprint $table) {
            $table->dropColumn('secret_habilidade_id');
        });
    }
};
