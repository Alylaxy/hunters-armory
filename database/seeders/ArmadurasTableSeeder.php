<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;

class ArmadurasTableSeeder extends Seeder
{
    private $projecaoArmaduras = [
        'id' => true,
        'name' => true,
        'type' => true,
        'rank' => true,
        'defense' => true,
        'defense.base' => true,
        'skills' => true,
        'armorSet' => true
    ];

    private $projecaoCharms = [
        'id' => true,
        'name' => true,
        'ranks' => true,
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $responseArmor = Http::get('https://mhw-db.com/armor', [
            'p' => json_encode($this->projecaoArmaduras)
        ]);
        $responseCharm = Http::get('https://mhw-db.com/charms', [
            'p' => json_encode($this->projecaoCharms)
        ]);
        $armaduras = $responseArmor->json();
        $charms = $responseCharm->json();

        foreach ($armaduras as $itemApi) {
            $tipo = match ($itemApi['type']) {
                'head' => 1,
                'chest' => 2,
                'gloves' => 3,
                'waist' => 4,
                'legs' => 5,
                default => null,
            };
            $rank = match ($itemApi['rank']) {
                'low' => 1,
                'high' => 2,
                'master' => 3,
                default => null,
            };
            $armadura = [];
            $armadura['nome'] = $itemApi['name'];
            $armadura['tipo'] = $tipo;
            $armadura['rank'] = $rank;
            $armadura['defesa'] = $itemApi['defense']['base'] ?? null;
            $armadura['nivel_habilidade_1'] = $itemApi['skills'][0]['level'] ?? null;
            $armadura['nivel_habilidade_2'] = $itemApi['skills'][1]['level'] ?? null;
            $armadura['habilidade_1_id'] = $itemApi['skills'][0]['skill'] ?? null;
            $armadura['habilidade_2_id'] = $itemApi['skills'][1]['skill'] ?? null;
            $armadura['conjunto_id'] = $itemApi['armorSet']['id'] ?? null;
            DB::table('armaduras')->updateOrInsert(['id' => $itemApi['id']], $armadura);
        }

        foreach ($charms as $itemApi) {
            $rankMaximo = end($itemApi['ranks']);

            if (!$rankMaximo) {
                continue;
            }

            $rank = match (true) {
                $rankMaximo['rarity'] <= 4 => 1,
                $rankMaximo['rarity'] <= 8 => 2,
                $rankMaximo['rarity'] <= 12 => 3,
                default => null,
            };
            $charm = [];
            $charm['nome'] = $itemApi['name'];
            $charm['tipo'] = 6; // Tipo 6 para Amuletos
            $charm['rank'] = $rank;
            $charm['defesa'] = null; // Amuletos não têm defesa
            $charm['nivel_habilidade_1'] = $rankMaximo['skills'][0]['level'] ?? null;
            $charm['nivel_habilidade_2'] = $rankMaximo['skills'][1]['level'] ?? null;
            $charm['habilidade_1_id'] = $rankMaximo['skills'][0]['skill'] ?? null;
            $charm['habilidade_2_id'] = $rankMaximo['skills'][1]['skill'] ?? null;
            $charm['conjunto_id'] = null; // Amuletos não têm conjunto

            DB::table('armaduras')->updateOrInsert(['id' => $itemApi['id'] + 10000], $charm); // Offset de 10000 para evitar colisão de IDs com armaduras normais
        }

        $this->command->info('Armaduras e Amuletos importados com sucesso!');
    }
}
