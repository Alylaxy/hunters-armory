<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ConjuntosTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $conjuntos = [
            ['nome' => 'Essência de Glavenus'],
            ['nome' => 'Divindade de Alatreon'],
            ['nome' => 'Poder de Anjanath'],
            ['nome' => 'Fúria de Rathalos'],
            ['nome' => 'Resistência de Diablos'],
        ];

        DB::table('conjuntos')->insert($conjuntos);
    }
}
