<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class HabilidadesTableSeeder extends Seeder
{
    private $projecaoHabilidades = [
        'id' => true,
        'name' => true,
        'description' => true,
        'ranks' => true
    ];

    private $limitesNaturais = [
        'Agitator' => 5,
        'Artillery' => 3,
        'Maximum Might' => 3,
        'Divine Blessing' => 3,
        'Tool Specialist' => 3,
        'Slugger' => 3,
        'Stamina Thief' => 3,
        'Latent Power' => 5,
        'Heroics' => 5,
        'Free Meal' => 1,
        'Slinger Capacity' => 3,
        'Bombardier' => 3,
    ];
    public function run(): void
    {
        $response = Http::get('https://mhw-db.com/skills', [
            'p' => json_encode($this->projecaoHabilidades)
        ]);
        $habilidades = $response->json();

        foreach ($habilidades as $itemApi) {
            $tamanhoRanks = count($itemApi['ranks']);
            $habilidade = [];

            $habilidade['max_lvl'] = $this->limitesNaturais[$itemApi['name']] ?? $tamanhoRanks;
            $habilidade['secret_max_lvl'] = array_key_exists($itemApi['name'], $this->limitesNaturais) ? $tamanhoRanks : null;
            $habilidade['nome'] = $itemApi['name'];

            DB::table('habilidades')->updateOrInsert(['id' => $itemApi['id']], $habilidade);
        }

        $this->command->info('Habilidades importadas com sucesso!');
    }
}
