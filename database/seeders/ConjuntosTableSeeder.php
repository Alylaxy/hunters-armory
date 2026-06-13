<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;

class ConjuntosTableSeeder extends Seeder
{
    private $projecaoConjuntos = [
        'id' => true,
        'name' => true,
    ];

    public function run(): void
    {
        $conjuntosArmaduras = Http::get('https://mhw-db.com/armor/sets', [
            'p' => json_encode($this->projecaoConjuntos)
        ]);
        $conjuntos = $conjuntosArmaduras->json();

        foreach ($conjuntos as $itemApi) {
            $conjunto = [];
            $conjunto['nome'] = $itemApi['name'];
            DB::table('conjuntos')->updateOrInsert(['id' => $itemApi['id']], $conjunto);
        }
        $this->command->info('Conjuntos importados com sucesso!');
    }
}
