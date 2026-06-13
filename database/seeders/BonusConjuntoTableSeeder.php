<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;

class BonusConjuntoTableSeeder extends Seeder
{
    private $projecaoBonusConjunto = [
        'bonus.id' => true,
        'id' => true,
        'bonus.ranks.pieces' => true,
        'bonus.ranks.skill.skill' => true,
        'bonus.ranks.skill.level' => true,
    ];

    public function run(): void
    {
        // Renomeei a variável para evitar colisão de nomes dentro do loop
        $respostaJson = Http::get('https://mhw-db.com/armor/sets', [
            'p' => json_encode($this->projecaoBonusConjunto)
        ])->json();

        foreach ($respostaJson as $itemApi) {

            // Verifica se o conjunto tem bônus
            if (isset($itemApi['bonus']) && isset($itemApi['bonus']['ranks'])) {

                // Faz um loop nos níveis de bônus
                foreach ($itemApi['bonus']['ranks'] as $rank) {

                    $dadosBonus = [];
                    $dadosBonus['nivel_habilidade'] = $rank['skill']['level'] ?? null;

                    // Condição de busca do updateOrInsert
                    $condicao = [
                        'conjunto_id' => $itemApi['id'],
                        'quantidade_pecas' => $rank['pieces'],
                        'habilidade_id' => $rank['skill']['skill'] ?? null
                    ];

                    DB::table('bonus_conjunto')->updateOrInsert($condicao, $dadosBonus);
                }
            }
        }

        $this->command->info('Bônus de conjunto importados com sucesso!');
    }
}
