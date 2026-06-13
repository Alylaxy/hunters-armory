<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class MotorCspService
{
    /**
     * Ponto de entrada do algoritmo chamado pelo Livewire
     */
    public function calcular(array $restricoes)
    {
        // Extrai apenas os IDs das habilidades que o usuário quer para filtrar o banco
        $idsHabilidadesDesejadas = array_column($restricoes, 'habilidade_id');

        // 1. OTIMIZAÇÃO DE DOMÍNIO: Busca apenas equipamentos úteis para a build atual
        $equipamentosUteis = DB::table('armaduras')
            ->whereIn('habilidade_1_id', $idsHabilidadesDesejadas)
            ->orWhereIn('habilidade_2_id', $idsHabilidadesDesejadas)
            ->get();

        // 2. Agrupa por tipo (1=Capacete, 2=Peito... 6=Amuleto)
        $dominios = [
            1 => $equipamentosUteis->where('tipo', 1)->values()->all(),
            2 => $equipamentosUteis->where('tipo', 2)->values()->all(),
            3 => $this->adicionarPecaVazia($equipamentosUteis->where('tipo', 3)->values()->all()),
            4 => $this->adicionarPecaVazia($equipamentosUteis->where('tipo', 4)->values()->all()),
            5 => $this->adicionarPecaVazia($equipamentosUteis->where('tipo', 5)->values()->all()),
            6 => $this->adicionarPecaVazia($equipamentosUteis->where('tipo', 6)->values()->all()),
        ];

        // Colocamos o Capacete e Peito como obrigatórios só para iniciar a base da busca,
        // mas permitimos peças "vazias" nos outros slots para builds que exigem menos itens.

        // 3. Inicia o algoritmo de Backtracking
        $buildEncontrada = $this->backtrack([], 1, $dominios, $restricoes);

        if ($buildEncontrada) {
            return [
                'sucesso' => true,
                // O Livewire espera um array puro, então convertemos os objetos stdClass
                'equipamentos' => json_decode(json_encode($buildEncontrada), true)
            ];
        }

        return ['sucesso' => false, 'equipamentos' => []];
    }

    /**
     * O Coração do CSP: Algoritmo Recursivo de Backtracking
     */
    private function backtrack(array $buildAtual, int $tipoAtual, array $dominios, array $restricoes)
    {
        // CASO BASE: Se já preenchemos os 6 slots (ou avaliamos os 6 tipos)
        if ($tipoAtual > 6) {
            // Verifica se essa combinação final atende aos requisitos do usuário
            if ($this->validaBuild($buildAtual, $restricoes)) {
                return $buildAtual; // Achamos a solução!
            }
            return false; // Combinação falhou, faz o backtracking (volta um passo)
        }

        // Se não tem nenhuma peça útil para esse slot, passamos a "vazia" e avançamos
        if (empty($dominios[$tipoAtual])) {
            return $this->backtrack($buildAtual, $tipoAtual + 1, $dominios, $restricoes);
        }

        // Tenta encaixar cada peça disponível no slot atual
        foreach ($dominios[$tipoAtual] as $peca) {

            $novaBuild = $buildAtual;

            // Só adiciona a peça na build se ela não for o item "vazio"
            if ($peca->id !== 0) {
                $novaBuild[] = $peca;
            }

            // EARLY EXIT (Poda): Se já atingimos o limite matemático no meio do caminho e vemos
            // que é impossível fechar a build mesmo com peças perfeitas no futuro,
            // daria para colocar um "if" aqui e dar um 'break' para economizar processamento.
            // (Para a primeira versão, vamos manter simples e validar só no final).

            // Chama a recursão para o próximo tipo de equipamento (tipoAtual + 1)
            $resultado = $this->backtrack($novaBuild, $tipoAtual + 1, $dominios, $restricoes);

            // Se a recursão encontrou o sucesso lá na frente, propaga a vitória para trás!
            if ($resultado) {
                return $resultado;
            }
        }

        // Se testou todas as peças desse domínio e nenhuma funcionou, falhou.
        return false;
    }

    /**
     * Calcula os pontos e valida se a build atende às exigências
     */
    private function validaBuild(array $build, array $restricoes)
    {
        $pontosAtuais = [];

        // Soma os pontos de todas as habilidades de cada peça equipada
        foreach ($build as $peca) {
            if ($peca->habilidade_1_id) {
                $pontosAtuais[$peca->habilidade_1_id] = ($pontosAtuais[$peca->habilidade_1_id] ?? 0) + $peca->nivel_habilidade_1;
            }
            if ($peca->habilidade_2_id) {
                $pontosAtuais[$peca->habilidade_2_id] = ($pontosAtuais[$peca->habilidade_2_id] ?? 0) + $peca->nivel_habilidade_2;
            }
        }

        // Bate a pontuação total com o que o usuário exigiu
        foreach ($restricoes as $restricao) {
            $habilidadeRequerida = $restricao['habilidade_id'];
            $nivelRequerido = $restricao['nivel_desejado'];

            $pontosAlcancados = $pontosAtuais[$habilidadeRequerida] ?? 0;

            if ($pontosAlcancados < $nivelRequerido) {
                return false; // Faltou ponto para essa habilidade, a build não serve.
            }
        }

        return true; // Passou em todas as restrições!
    }

    /**
     * Auxiliar para injetar um item "Fantasma" nos domínios.
     * Isso permite que o algoritmo encontre soluções que usam apenas 3 peças,
     * deixando os outros espaços vazios.
     */
    private function adicionarPecaVazia(array $dominio)
    {
        $pecaVazia = new \stdClass();
        $pecaVazia->id = 0;
        $dominio[] = $pecaVazia;
        return $dominio;
    }
}
