<?php

namespace App\Services;

use App\Models\Armadura;
use App\Models\BonusConjunto;

class MotorCspService
{
    public function calcular(array $restricoes, $rank = 3)
    {
        $habilidadesDesejadasIds = array_column($restricoes, 'habilidade_id');

        $conjuntosValidosIds = BonusConjunto::whereIn('habilidade_id', $habilidadesDesejadasIds)
            ->pluck('conjunto_id')
            ->toArray();

        $tiposSlots = ['cabeca' => 1, 'peito' => 2, 'bracos' => 3, 'cintura' => 4, 'pernas' => 5, 'amuleto' => 6];
        $dominios = [];

        foreach ($tiposSlots as $nomeSlot => $idBanco) {
            $pecasDoBanco = Armadura::where('tipo', $idBanco)
                ->where('rank', '<=', $rank)
                ->where(function ($query) use ($habilidadesDesejadasIds, $conjuntosValidosIds) {
                    $query->whereIn('habilidade_1_id', $habilidadesDesejadasIds)
                        ->orWhereIn('habilidade_2_id', $habilidadesDesejadasIds);

                    if (!empty($conjuntosValidosIds)) {
                        $query->orWhereIn('conjunto_id', $conjuntosValidosIds);
                    }
                })
                ->get()
                ->toArray();

            $pecaVazia = [
                'id' => null,
                'nome' => 'Espaço Livre',
                'conjunto_id' => null,
                'habilidade_1_id' => null,
                'nivel_habilidade_1' => 0,
                'habilidade_2_id' => null,
                'nivel_habilidade_2' => 0,
            ];

            $pecasDoBanco[] = $pecaVazia;
            $dominios[$nomeSlot] = $pecasDoBanco;
        }

        $todosBonus = BonusConjunto::all();
        $regrasBonus = [];
        foreach ($todosBonus as $bonus) {
            $regrasBonus[$bonus->conjunto_id][] = [
                'quantidade_pecas' => $bonus->quantidade_pecas,
                'habilidade_id'    => $bonus->habilidade_id,
                'nivel_habilidade' => $bonus->nivel_habilidade
            ];
        }

        $nomesSlots = array_keys($tiposSlots);

        $buildEncontrada = $this->backtrack([], $nomesSlots, $restricoes, $dominios, $regrasBonus);

        return $buildEncontrada
            ? ['sucesso' => true, 'equipamentos' => $buildEncontrada]
            : ['sucesso' => false, 'equipamentos' => []];
    }

    private function backtrack(array $buildAtual, array $tiposRestantes, array $restricoes, array $dominios, array $regrasBonus)
    {
        if (empty($tiposRestantes)) {
            if ($this->validaBuild($buildAtual, $restricoes, $regrasBonus)) {
                return $buildAtual;
            }
            return null;
        }

        $tipoAtual = array_shift($tiposRestantes);

        foreach ($dominios[$tipoAtual] as $peca) {
            $buildAtual[$tipoAtual] = $peca;

            // Repassa para o próximo nível
            $resultado = $this->backtrack($buildAtual, $tiposRestantes, $restricoes, $dominios, $regrasBonus);

            if ($resultado !== null) {
                return $resultado;
            }
        }

        return null;
    }

    private function validaBuild(array $build, array $restricoes, array $regrasBonus): bool
    {
        $pontosAcumulados = [];
        foreach ($restricoes as $restricao) {
            $pontosAcumulados[$restricao['habilidade_id']] = 0;
        }

        $contagemConjuntos = [];

        foreach ($build as $peca) {
            if (!$peca['id']) continue; // Pula slot vazio

            $idHab1 = $peca['habilidade_1_id'];
            if (isset($pontosAcumulados[$idHab1])) {
                $pontosAcumulados[$idHab1] += $peca['nivel_habilidade_1'];
            }

            $idHab2 = $peca['habilidade_2_id'];
            if (isset($pontosAcumulados[$idHab2])) {
                $pontosAcumulados[$idHab2] += $peca['nivel_habilidade_2'];
            }

            if (!empty($peca['conjunto_id'])) {
                $cId = $peca['conjunto_id'];
                $contagemConjuntos[$cId] = ($contagemConjuntos[$cId] ?? 0) + 1;
            }
        }

        foreach ($contagemConjuntos as $conjuntoId => $qtdEquipada) {
            if (isset($regrasBonus[$conjuntoId])) {
                foreach ($regrasBonus[$conjuntoId] as $regra) {
                    if ($qtdEquipada >= $regra['quantidade_pecas']) {

                        $habBonusId = $regra['habilidade_id'];

                        if (isset($pontosAcumulados[$habBonusId])) {
                            $pontosAcumulados[$habBonusId] += $regra['nivel_habilidade'];
                        }
                    }
                }
            }
        }

        foreach ($restricoes as $restricao) {
            $idDesejado = $restricao['habilidade_id'];
            $nivelDesejado = $restricao['nivel_desejado'];

            if ($pontosAcumulados[$idDesejado] < $nivelDesejado) {
                return false;
            }
        }

        return true;
    }
}
