<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class BonusConjuntoTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $bonus = [
            ['conjunto_id' => 1, 'quantidade_pecas' => 3, 'habilidade_id' => 153, 'nivel_habilidade' => 1],
            ['conjunto_id' => 2, 'quantidade_pecas' => 2, 'habilidade_id' => 195, 'nivel_habilidade' => 1],
            ['conjunto_id' => 2, 'quantidade_pecas' => 3, 'habilidade_id' => 195, 'nivel_habilidade' => 2],

        ];

        DB::table('bonus_conjunto')->insert($bonus);
    }
}
