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

        $dominios = $this->ordenarDominiosPorValores($dominios, $habilidadesDesejadasIds, $conjuntosValidosIds);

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
        $nomesSlots = $this->otimizaOrdemDeBusca($nomesSlots, $dominios);
        $maxPotencialSlot = [];

        foreach ($restricoes as $restricao) {
            $habId = $restricao['habilidade_id'];

            // descobre a pontuação máxima nativa que cada slot oferece para esta habilidade
            foreach ($nomesSlots as $slot) {
                $maxPotencialSlot[$slot][$habId] = 0;
                foreach ($dominios[$slot] as $peca) {
                    if ($peca['id'] === null) continue;

                    $pts = 0;
                    if ($peca['habilidade_1_id'] == $habId) $pts += $peca['nivel_habilidade_1'];
                    if ($peca['habilidade_2_id'] == $habId) $pts += $peca['nivel_habilidade_2'];

                    $maxPotencialSlot[$slot][$habId] = max($maxPotencialSlot[$slot][$habId], $pts);
                }
            }
        }

        $buildEncontrada = $this->backtrack($buildAtual = [], $nomesSlots, $restricoes, $dominios, $regrasBonus, $maxPotencialSlot);

        return $buildEncontrada
            ? ['sucesso' => true, 'equipamentos' => $buildEncontrada]
            : ['sucesso' => false, 'equipamentos' => []];
    }

    private function forwardChecking(array $buildAtual, array $tiposRestantes, array $restricoes, array $maxPotencialSlot, array $regrasBonus, array $pontosAtuais): bool
    {
        // mapeia a contagem de peças já equipadas
        $pecasPorConjunto = [];
        foreach ($buildAtual as $peca) {
            if ($peca['id'] !== null && !empty($peca['conjunto_id'])) {
                $cId = $peca['conjunto_id'];
                $pecasPorConjunto[$cId] = ($pecasPorConjunto[$cId] ?? 0) + 1;
            }
        }
        $slotsRestantes = count($tiposRestantes);

        // avalia o teto matemático real para cada restrição
        foreach ($restricoes as $restricao) {
            $habId = $restricao['habilidade_id'];
            $nivelDesejado = $restricao['nivel_desejado'];

            // soma o potencial máximo nativo das gavetas não abertas
            $potencialRestante = 0;
            foreach ($tiposRestantes as $slot) {
                $potencialRestante += $maxPotencialSlot[$slot][$habId] ?? 0;
            }

            $bonusConjuntoViavel = 0;
            foreach ($regrasBonus as $conjuntoId => $regrasDoConjunto) {
                $atuais = $pecasPorConjunto[$conjuntoId] ?? 0;
                $maxPossivel = $atuais + $slotsRestantes;

                foreach ($regrasDoConjunto as $regra) {
                    if ($regra['habilidade_id'] == $habId && $maxPossivel >= $regra['quantidade_pecas']) {
                        $bonusConjuntoViavel = max($bonusConjuntoViavel, $regra['nivel_habilidade']);
                    }
                }
            }

            // limite superior que a ramificação consegue entregar
            $esperancaMaxima = $pontosAtuais[$habId] + $potencialRestante + $bonusConjuntoViavel;

            if ($esperancaMaxima < $nivelDesejado) {
                return false; // inviavel
            }
        }

        return true;
    }

    private function backtrack(array $buildAtual, array $tiposRestantes, array $restricoes, array $dominios, array $regrasBonus, array $maxPotencialSlot)
    {
        // calcula soma de abilidades acumulados (uma vez por nó)
        $pontosAtuais = [];
        foreach ($restricoes as $r) $pontosAtuais[$r['habilidade_id']] = 0;

        foreach ($buildAtual as $peca) {
            if ($peca['id'] === null) continue;

            $h1 = $peca['habilidade_1_id'];
            if (isset($pontosAtuais[$h1])) $pontosAtuais[$h1] += $peca['nivel_habilidade_1'];

            $h2 = $peca['habilidade_2_id'];
            if (isset($pontosAtuais[$h2])) $pontosAtuais[$h2] += $peca['nivel_habilidade_2'];
        }

        // early extizinho
        if ($this->verificarMetasAtingidas($pontosAtuais, $restricoes)) {
            foreach ($tiposRestantes as $slotPendente) {
                $buildAtual[$slotPendente] = [
                    'id' => null,
                    'nome' => 'Espaço Livre',
                    'conjunto_id' => null,
                    'habilidade_1_id' => null,
                    'nivel_habilidade_1' => 0,
                    'habilidade_2_id' => null,
                    'nivel_habilidade_2' => 0,
                ];
            }
            return $buildAtual;
        }

        // forward checking
        if (!$this->forwardChecking($buildAtual, $tiposRestantes, $restricoes, $maxPotencialSlot, $regrasBonus, $pontosAtuais)) {
            return null;
        }

        if (empty($tiposRestantes)) {
            if ($this->validaBuild($buildAtual, $restricoes, $regrasBonus)) return $buildAtual;
            return null;
        }

        $tipoAtual = array_shift($tiposRestantes);

        $dominioFiltrado = $this->filtrarDominio($dominios[$tipoAtual], $pontosAtuais, $restricoes, $regrasBonus);

        foreach ($dominioFiltrado as $peca) {
            $buildAtual[$tipoAtual] = $peca;

            $resultado = $this->backtrack($buildAtual, $tiposRestantes, $restricoes, $dominios, $regrasBonus, $maxPotencialSlot);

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
            if (!$peca['id']) continue; // pula slot vazio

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

    private function ordenarDominiosPorValores(array $dominios, array $habilidadesDesejadasIds, array $conjuntosValidosIds): array
    {
        foreach ($dominios as $slot => &$pecas) {
            usort($pecas, function ($a, $b) use ($habilidadesDesejadasIds, $conjuntosValidosIds) {
                $scoreA = 0;
                $scoreB = 0;

                if ($a['id'] !== null) {
                    if (in_array($a['habilidade_1_id'], $habilidadesDesejadasIds)) $scoreA += $a['nivel_habilidade_1'] * 2;
                    if (in_array($a['habilidade_2_id'], $habilidadesDesejadasIds)) $scoreA += $a['nivel_habilidade_2'] * 2;
                    if (in_array($a['conjunto_id'], $conjuntosValidosIds)) $scoreA += 5;
                }

                if ($b['id'] !== null) {
                    if (in_array($b['habilidade_1_id'], $habilidadesDesejadasIds)) $scoreB += $b['nivel_habilidade_1'] * 2;
                    if (in_array($b['habilidade_2_id'], $habilidadesDesejadasIds)) $scoreB += $b['nivel_habilidade_2'] * 2;
                    if (in_array($b['conjunto_id'], $conjuntosValidosIds)) $scoreB += 5;
                }

                return $scoreB <=> $scoreA;
            });
        }

        return $dominios;
    }

    private function otimizaOrdemDeBusca(array $nomesSlots, array $dominios): array
    {
        usort($nomesSlots, function ($slotA, $slotB) use ($dominios) {
            $tamanhoA = count($dominios[$slotA]);
            $tamanhoB = count($dominios[$slotB]);

            // ordem crescente
            return $tamanhoA <=> $tamanhoB;
        });

        return $nomesSlots;
    }

    private function verificarMetasAtingidas(array $pontosAtuais, array $restricoes): bool
    {
        foreach ($restricoes as $restricao) {
            $idDesejado = $restricao['habilidade_id'];
            $nivelDesejado = $restricao['nivel_desejado'];

            if ($pontosAtuais[$idDesejado] < $nivelDesejado) {
                return false; // ainda falta ponto para o constraint
            }
        }

        return true; // constraints satisfeitos
    }

    private function filtrarDominio(array $dominio, array $pontosAtuais, array $restricoes, array $regrasBonus): array
    {
        $dominioFiltrado = [];

        foreach ($dominio as $peca) {

            if ($peca['id'] === null) {
                $dominioFiltrado[] = $peca;
                continue;
            }

            $utilidade = 0;
            $overcap = 0;
            $fazParteDoSet = false;

            // checa se pertence a um Bônus de Conjunto vital
            if ($peca['conjunto_id']) {
                foreach ($regrasBonus as $cId => $regras) {
                    if ($cId == $peca['conjunto_id']) {
                        $fazParteDoSet = true;
                        break;
                    }
                }
            }

            $h1 = $peca['habilidade_1_id'];
            if ($h1 && isset($pontosAtuais[$h1])) {
                $meta = 0;
                foreach ($restricoes as $r) {
                    if ($r['habilidade_id'] == $h1) $meta = $r['nivel_desejado'];
                }

                $faltam = max(0, $meta - $pontosAtuais[$h1]);
                if ($faltam > 0) {
                    $utilidade++;
                    if ($peca['nivel_habilidade_1'] > $faltam) {
                        $overcap += ($peca['nivel_habilidade_1'] - $faltam);
                    }
                } else {
                    $overcap += $peca['nivel_habilidade_1']; // pontos redundantes
                }
            }

            $h2 = $peca['habilidade_2_id'];
            if ($h2 && isset($pontosAtuais[$h2])) {
                $meta = 0;
                foreach ($restricoes as $r) {
                    if ($r['habilidade_id'] == $h2) $meta = $r['nivel_desejado'];
                }

                $faltam = max(0, $meta - $pontosAtuais[$h2]);
                if ($faltam > 0) {
                    $utilidade++;
                    if ($peca['nivel_habilidade_2'] > $faltam) {
                        $overcap += ($peca['nivel_habilidade_2'] - $faltam);
                    }
                } else {
                    $overcap += $peca['nivel_habilidade_2'];
                }
            }

            if ($utilidade == 0 && !$fazParteDoSet) {
                continue;
            }

            if (!$fazParteDoSet && $overcap > 1) {
                continue;
            }

            $dominioFiltrado[] = $peca; // peça aprovada
        }

        return $dominioFiltrado;
    }
}
