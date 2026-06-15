<?php

namespace App\Services;

use App\Models\Armadura;

class MotorCspService
{
    public function calcular(array $restricoes)
    {
        $habilidadesDesejadasIds = array_column($restricoes, 'habilidade_id');

        $tiposSlots = ['cabeca' => 1, 'peito' => 2, 'bracos' => 3, 'cintura' => 4, 'pernas' => 5, 'amuleto' => 6];
        $dominios = [];

        foreach ($tiposSlots as $nomeSlot => $idSlot) {

            $dominios[$nomeSlot] = Armadura::where('tipo', $idSlot)
                ->where(function ($query) use ($habilidadesDesejadasIds) {
                    $query->whereIn('habilidade_1_id', $habilidadesDesejadasIds)
                        ->orWhereIn('habilidade_2_id', $habilidadesDesejadasIds);
                })
                ->get()
                ->toArray();
        }

        $nomeSlots = array_keys($tiposSlots);
        $buildEncontrada = $this->backtrack([], $nomeSlots, $restricoes, $dominios);

        if ($buildEncontrada) {
            return [
                'sucesso' => true,
                'equipamentos' => $buildEncontrada
            ];
        }

        return [
            'sucesso' => false,
            'equipamentos' => []
        ];
    }

    private function backtrack(array $buildAtual, array $tiposRestantes, array $restricoes, array $dominios)
    {
        if (empty($tiposRestantes)) {
            if ($this->validaBuild($buildAtual, $restricoes)) {
                return $buildAtual;
            }
            return null;
        }

        $tipoAtual = array_shift($tiposRestantes);

        foreach ($dominios[$tipoAtual] as $peca) {
            $buildAtual[$tipoAtual] = $peca;

            $resultado = $this->backtrack($buildAtual, $tiposRestantes, $restricoes, $dominios);

            if ($resultado !== null) {
                return $resultado;
            }
        }

        return null;
    }

    private function validaBuild(array $build, array $restricoes): bool
    {
        $pontosAcumulados = [];
        foreach ($restricoes as $restricao) {
            $pontosAcumulados[$restricao['habilidade_id']] = 0;
        }

        foreach ($build as $peca) {

            $idHab1 = $peca['habilidade_1_id'];
            if (isset($pontosAcumulados[$idHab1])) {
                $pontosAcumulados[$idHab1] += $peca['nivel_habilidade_1'];
            }

            $idHab2 = $peca['habilidade_2_id'];
            if (isset($pontosAcumulados[$idHab2])) {
                $pontosAcumulados[$idHab2] += $peca['nivel_habilidade_2'];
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
