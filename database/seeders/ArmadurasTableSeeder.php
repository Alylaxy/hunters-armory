<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ArmadurasTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $armaduras = [
            [
                'nome' => 'Elmo de Glavenus Ácido Alpha +',
                'tipo' => 1,
                'rank' => 3,
                'defesa' => 150,
                'habilidade_1_id' => 91, //Maximum Might/Poder Máximo
                'nivel_habilidade_1' => 2,
                'habilidade_2_id' => 104, //Effluvia Resistance/Resistência a Eflúvia
                'nivel_habilidade_2' => 2
            ],
            [
                'nome' => 'Peitoral de Glavenus Ácido Alpha +',
                'tipo' => 2,
                'rank' => 3,
                'defesa' => 150,
                'habilidade_1_id' => 47, //Handicraft/Artesanato
                'nivel_habilidade_1' => 2,
                'habilidade_2_id' => 69, //Stamina Surge/Surto de Vigor
                'nivel_habilidade_2' => 1
            ],
            [
                'nome' => 'Braçadeiras de Glavenus Ácido Alpha +',
                'tipo' => 3,
                'rank' => 3,
                'defesa' => 150,
                'habilidade_1_id' => 4, //Stun Resistance/Resistência a Atordoamento
                'nivel_habilidade_1' => 2,
                'habilidade_2_id' => 47, //Handicraft/Artesanato
                'nivel_habilidade_2' => 1
            ],
            [
                'nome' => 'Cinturão de Glavenus Ácido Alpha +',
                'tipo' => 4,
                'rank' => 3,
                'defesa' => 150,
                'habilidade_1_id' => 47, //Handicraft/Artesanato
                'nivel_habilidade_1' => 2,
                'habilidade_2_id' => 8, //Iron Skin/Pele de Ferro
                'nivel_habilidade_2' => 2
            ],
            [
                'nome' => 'Grevas de Glavenus Ácido Alpha +',
                'tipo' => 5,
                'rank' => 3,
                'defesa' => 150,
                'habilidade_1_id' => 91, //Maximum Might/Poder Máximo
                'nivel_habilidade_1' => 2,
                'habilidade_2_id' => 69, //Stamina Surge/Surto de Vigor
                'nivel_habilidade_2' => 1
            ],
            [
                'nome' => 'Elmo de Glavenus Ácido Beta +',
                'tipo' => 1,
                'rank' => 3,
                'defesa' => 150,
                'habilidade_1_id' => 91, //Maximum Might/Poder Máximo
                'nivel_habilidade_1' => 1,
                'habilidade_2_id' => 104, //Effluvia Resistance/Resistência a Eflúvia
                'nivel_habilidade_2' => 2
            ],
            [
                'nome' => 'Peitoral de Glavenus Ácido Beta +',
                'tipo' => 2,
                'rank' => 3,
                'defesa' => 150,
                'habilidade_1_id' => 47, //Handicraft/Artesanato
                'nivel_habilidade_1' => 1,
                'habilidade_2_id' => 69, //Stamina Surge/Surto de Vigor
                'nivel_habilidade_2' => 1
            ],
            [
                'nome' => 'Braçadeiras de Glavenus Ácido Beta +',
                'tipo' => 3,
                'rank' => 3,
                'defesa' => 150,
                'habilidade_1_id' => 4, //Stun Resistance/Resistência a Atordoamento
                'nivel_habilidade_1' => 2,
                'habilidade_2_id' => null, //Sem segunda habilidade
                'nivel_habilidade_2' => null
            ],
            [
                'nome' => 'Cinturão de Glavenus Ácido Beta +',
                'tipo' => 4,
                'rank' => 3,
                'defesa' => 150,
                'habilidade_1_id' => 47, //Handicraft/Artesanato
                'nivel_habilidade_1' => 2,
                'habilidade_2_id' => null, //Sem segunda habilidade
                'nivel_habilidade_2' => null
            ],
            [
                'nome' => 'Grevas de Glavenus Ácido Beta +',
                'tipo' => 5,
                'rank' => 3,
                'defesa' => 150,
                'habilidade_1_id' => 91, //Maximum Might/Poder Máximo
                'nivel_habilidade_1' => 1,
                'habilidade_2_id' => null, //Sem segunda habilidade
                'nivel_habilidade_2' => null
            ],
            [
                'nome' => 'Elmo de Alatreon Alpha +',
                'tipo' => 1,
                'rank' => 3,
                'defesa' => 160,
                'habilidade_1_id' => 59, //Resentment/Indignação
                'nivel_habilidade_1' => 3,
                'habilidade_2_id' => 42, //Critical Eye/Olho Crítico
                'nivel_habilidade_2' => 2
            ],
            [
                'nome' => 'Peitoral de Alatreon Alpha +',
                'tipo' => 2,
                'rank' => 3,
                'defesa' => 160,
                'habilidade_1_id' => 17, //Health Boost/Reforço de Vida
                'nivel_habilidade_1' => 3,
                'habilidade_2_id' => 59, //Resentment/Indignação
                'nivel_habilidade_2' => 2
            ],
            [
                'nome' => 'Braçadeiras de Alatreon Alpha +',
                'tipo' => 3,
                'rank' => 3,
                'defesa' => 160,
                'habilidade_1_id' => 15, //Attack Boost/Reforço de Ataque
                'nivel_habilidade_1' => 3,
                'habilidade_2_id' => 46, //Power Prolonger/Prolongar de Poder
                'nivel_habilidade_2' => 3
            ],
            [
                'nome' => 'Cinturão de Alatreon Alpha +',
                'tipo' => 4,
                'rank' => 3,
                'defesa' => 160,
                'habilidade_1_id' => 15, //Attack Boost/Reforço de Ataque
                'nivel_habilidade_1' => 4,
                'habilidade_2_id' => 23, //Dragon Resistance/Resistência a Dragão
                'nivel_habilidade_2' => 3
            ],
            [
                'nome' => 'Grevas de Alatreon Alpha +',
                'tipo' => 5,
                'rank' => 3,
                'defesa' => 160,
                'habilidade_1_id' => 16, //Defense Boost/Reforço de Defesa
                'nivel_habilidade_1' => 3,
                'habilidade_2_id' => 29, //Dragon Attack/Ataque de Dragão
                'nivel_habilidade_2' => 4
            ],
            [
                'nome' => 'Elmo de Alatreon Beta +',
                'tipo' => 1,
                'rank' => 3,
                'defesa' => 160,
                'habilidade_1_id' => 59, //Resentment/Indignação
                'nivel_habilidade_1' => 3,
                'habilidade_2_id' => 42, //Critical Eye/Olho Crítico
                'nivel_habilidade_2' => 1
            ],
            [
                'nome' => 'Peitoral de Alatreon Beta +',
                'tipo' => 2,
                'rank' => 3,
                'defesa' => 160,
                'habilidade_1_id' => 17, //Health Boost/Reforço de Vida
                'nivel_habilidade_1' => 3,
                'habilidade_2_id' => 59, //Resentment/Indignação
                'nivel_habilidade_2' => 1
            ],
            [
                'nome' => 'Braçadeiras de Alatreon Beta +',
                'tipo' => 3,
                'rank' => 3,
                'defesa' => 160,
                'habilidade_1_id' => 15, //Attack Boost/Reforço de Ataque
                'nivel_habilidade_1' => 3,
                'habilidade_2_id' => null, //Sem segunda habilidade
                'nivel_habilidade_2' => null
            ],
            [
                'nome' => 'Cinturão de Alatreon Beta +',
                'tipo' => 4,
                'rank' => 3,
                'defesa' => 160,
                'habilidade_1_id' => 15, //Attack Boost/Reforço de Ataque
                'nivel_habilidade_1' => 3,
                'habilidade_2_id' => 23, //Dragon Resistance/Resistência a Dragão
                'nivel_habilidade_2' => 3
            ],
            [
                'nome' => 'Grevas de Alatreon Beta +',
                'tipo' => 5,
                'rank' => 3,
                'defesa' => 160,
                'habilidade_1_id' => 16, //Defense Boost/Reforço de Defesa
                'nivel_habilidade_1' => 3,
                'habilidade_2_id' => null, //Sem segunda habilidade
                'nivel_habilidade_2' => null
            ],
            [
                'nome' => 'Elmo de Liga Metálica',
                'tipo' => 1,
                'rank' => 1,
                'defesa' => 8,
                'habilidade_1_id' => 10, //Windproof/Antivento
                'nivel_habilidade_1' => 1,
                'habilidade_2_id' => null, //Sem segunda habilidade
                'nivel_habilidade_2' => null
            ],
            [
                'nome' => 'Peitoral de Liga Metálica',
                'tipo' => 2,
                'rank' => 1,
                'defesa' => 8,
                'habilidade_1_id' => 20, //Water Resistance/Resistência à Água
                'nivel_habilidade_1' => 1,
                'habilidade_2_id' => null, //Sem segunda habilidade
                'nivel_habilidade_2' => null
            ],
            [
                'nome' => 'Braçadeiras de Liga Metálica',
                'tipo' => 3,
                'rank' => 1,
                'defesa' => 8,
                'habilidade_1_id' => 16, //Defense Boost/Reforço de Defesa
                'nivel_habilidade_1' => 1,
                'habilidade_2_id' => null, //Sem segunda habilidade
                'nivel_habilidade_2' => null
            ],
            [
                'nome' => 'Cinturão de Liga Metálica',
                'tipo' => 4,
                'rank' => 1,
                'defesa' => 8,
                'habilidade_1_id' => 1, //Poison Resistance/Resistência a Veneno
                'nivel_habilidade_1' => 1,
                'habilidade_2_id' => null, //Sem Segunda habilidade
                'nivel_habilidade_2' => null
            ],
            [
                'nome' => 'Grevas de Liga Metálica',
                'tipo' => 5,
                'rank' => 1,
                'defesa' => 8,
                'habilidade_1_id' => 79, //Speed Sharpening/Afiação Rápida
                'nivel_habilidade_1' => 1,
                'habilidade_2_id' => null, //Sem segunda habilidade
                'nivel_habilidade_2' => null
            ],
        ];

        DB::table('armaduras')->insert($armaduras);
    }
}
