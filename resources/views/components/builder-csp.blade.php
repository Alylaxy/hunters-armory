<?php

use Livewire\Component;
use App\Models\Habilidade;
use App\Services\MotorCspService;
use App\Models\Conjunto;
use App\Models\BonusConjunto;

new class extends Component {
    public $habilidadesDisponiveis = [];
    public $restricoes = [];
    public $rank = '';
    public $buildEncontrada = null;
    public $mensagemErro = '';
    public $bonusAtivos = [];

    public function mount()
    {
        $this->habilidadesDisponiveis = Habilidade::orderBy('nome')->get();
        $this->adicionarRestricao();
    }

    public function adicionarRestricao()
    {
        $this->restricoes[] = ['habilidade_id' => '', 'nivel_desejado' => 1];
    }

    public function removerRestricao($index)
    {
        unset($this->restricoes[$index]);
        $this->restricoes = array_values($this->restricoes);
    }

    public function buscarBuild(MotorCspService $motorCsp)
    {
        $this->mensagemErro = '';
        $this->buildEncontrada = null;

        if (empty($this->rank)) {
            $this->rank = 3;
        }

        $restricoesValidas = array_filter($this->restricoes, function ($restricao) {
            return !empty($restricao['habilidade_id']);
        });

        if (empty($restricoesValidas)) {
            $this->mensagemErro = 'Selecione pelo menos uma habilidade para buscar.';
            return;
        }

        // Agitator(52) => Agitator Secret(154)
        $mapaSecrets = [
            47 => 155,
            48 => 152,
            51 => 144,
            52 => 154,
            54 => 174,
            61 => 145,
            74 => 153,
            77 => 139,
            84 => 142,
            89 => 140,
            106 => 162,
        ];

        $restricoesFinais = [];
        foreach ($restricoesValidas as $restricao) {
            $restricoesFinais[] = $restricao;

            $habId = $restricao['habilidade_id'];
            $nivelDesejado = $restricao['nivel_desejado'];

            $habDb = $this->habilidadesDisponiveis->firstWhere('id', $habId);

            if ($habDb && $nivelDesejado > $habDb->max_lvl) {
                if (isset($mapaSecrets[$habId])) {
                    $restricoesFinais[] = [
                        'habilidade_id' => $mapaSecrets[$habId],
                        'nivel_desejado' => 1,
                    ];
                }
            }
        }

        $resultado = $motorCsp->calcular($restricoesFinais, $this->rank);

        if ($resultado['sucesso']) {
            $this->buildEncontrada = $resultado['equipamentos'];
            $this->calcularBonusAtivos();
        } else {
            $this->mensagemErro = 'Nenhum conjunto de armadura consegue atingir essa combinação exata.';
        }
    }
    public function calcularBonusAtivos()
    {
        $this->bonusAtivos = [];
        $contagem = [];

        foreach ($this->buildEncontrada as $peca) {
            if (!empty($peca['conjunto_id'])) {
                $cId = $peca['conjunto_id'];
                $contagem[$cId] = ($contagem[$cId] ?? 0) + 1;
            }
        }

        if (empty($contagem)) {
            return;
        }

        $regras = BonusConjunto::whereIn('conjunto_id', array_keys($contagem))->get();

        foreach ($contagem as $conjuntoId => $qtdEquipada) {
            $conjunto = Conjunto::find($conjuntoId);
            $nomeConjunto = $conjunto ? $conjunto->nome : 'Conjunto';

            $habilidadesDespertadas = [];

            foreach ($regras->where('conjunto_id', $conjuntoId) as $regra) {
                if ($qtdEquipada >= $regra->quantidade_pecas) {
                    $hab = $this->habilidadesDisponiveis->firstWhere('id', $regra->habilidade_id);
                    if ($hab) {
                        $habilidadesDespertadas[] = [
                            'nome' => $hab->nome,
                            'req_pecas' => $regra->quantidade_pecas,
                        ];
                    }
                }
            }

            if (!empty($habilidadesDespertadas)) {
                $this->bonusAtivos[] = [
                    'nome_conjunto' => $nomeConjunto,
                    'qtd_equipada' => $qtdEquipada,
                    'habilidades' => $habilidadesDespertadas,
                ];
            }
        }
    }
}; ?>

<div>
    <form wire:submit.prevent="buscarBuild" class="search-form">
        <div class="actions">
            <div>
                <label for="rank-select" class="field-label">Rank</label>
                <select wire:model="rank" class="skill-select" id="rank-select">
                    <option value="" {{-- Gambiarrinha --}} disabled selected>—Selecione—</option>
                    <option value="1">Low</option>
                    <option value="2">High</option>
                    <option value="3">Master</option>
                </select>
            </div>
            <div class="search-list w-full">
                @foreach ($restricoes as $index => $restricao)
                    <div class="search-row flex gap-2 w-full items-end" wire:key="linha-{{ $index }}">

                        <label class="field-label flex-1">
                            Habilidade
                            <select wire:model.live="restricoes.{{ $index }}.habilidade_id" class="skill-select"
                                style="min-width: 200px;">
                                <option value="" disabled selected>— selecione —</option>
                                @foreach ($habilidadesDisponiveis as $habilidade)
                                    <option value="{{ $habilidade->id }}">{{ $habilidade->nome }}</option>
                                @endforeach
                            </select>
                        </label>

                        @php
                            $habilidadeSelecionada = $habilidadesDisponiveis->firstWhere(
                                'id',
                                $restricao['habilidade_id'],
                            );
                            $limite = $habilidadeSelecionada
                                ? $habilidadeSelecionada->secret_max_lvl ?? $habilidadeSelecionada->max_lvl
                                : 1;
                        @endphp

                        <label class="field-label">
                            Nível
                            <input wire:model="restricoes.{{ $index }}.nivel_desejado" type="number"
                                min="1" max="{{ $limite }}" step="1" class="skill-level">
                        </label>

                        @if (count($restricoes) > 1)
                            <button type="button" wire:click="removerRestricao({{ $index }})"
                                class="btn secondary row-remove" title="Remover linha">
                                X
                            </button>
                        @endif

                    </div>
                @endforeach
            </div>

            <button type="button" wire:click="adicionarRestricao" class="btn icon-btn" aria-label="Adicionar busca"
                title="Adicionar busca">
                <span style="font-size:20px;line-height:1;">+</span>
            </button>
            <button type="button" wire:click="limparRestricoes" class="btn icon-btn" aria-label="Limpar buscas"
                title="Limpar buscas">
                <span style="font-size:20px;line-height:1;">&#x21bb;</span>
            </button>
        </div>

        <hr class="divider">

        <button type="submit" class="btn find-btn" aria-label="Encontrar set" title="Encontrar set"
            wire:loading.attr="disabled" wire:target="buscarBuild">

            <span wire:loading.remove wire:target="buscarBuild">Encontrar set</span>

            <span wire:loading.inline-flex wire:target="buscarBuild" class="spinner-container">
                <span class="spinner"></span> Processando...
            </span>
        </button>
    </form>
    <div class="results-area" style="margin-top: 2rem;">

        @if (!empty($mensagemErro))
            <div class="error-alert">
                {{ $mensagemErro }}
            </div>
        @endif

        @if (!empty($buildEncontrada))

            <h3 class="results-title">Equipamento Recomendado</h3>

            @if (!empty($bonusAtivos))
                <div class="set-bonus-panel">
                    <div class="set-bonus-header">
                        <span style="font-size: 1.2rem; line-height: 1;">✨</span>
                        <span class="set-bonus-title-text">Bônus de Conjunto Ativos</span>
                    </div>

                    <div class="set-bonus-list">
                        @foreach ($bonusAtivos as $bonus)
                            <div class="set-bonus-item">
                                <div class="set-bonus-info">
                                    <span class="set-bonus-name">{{ $bonus['nome_conjunto'] }}</span>
                                    <span class="set-bonus-count">({{ $bonus['qtd_equipada'] }} peças equipadas)</span>
                                </div>
                                <div class="set-bonus-skills">
                                    @foreach ($bonus['habilidades'] as $hab)
                                        <span class="set-bonus-badge">
                                            {{ $hab['nome'] }}
                                            <span class="req-pieces">[{{ $hab['req_pecas'] }}]</span>
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="equipment-grid text-only">

                <div class="equipment-grid text-only">
                    @php
                        $mapaSlots = [
                            'cabeca' => 'Capacete',
                            'peito' => 'Peitoral',
                            'bracos' => 'Braços',
                            'cintura' => 'Cintura',
                            'pernas' => 'Pernas',
                            'amuleto' => 'Amuleto',
                        ];
                    @endphp

                    @foreach ($mapaSlots as $key => $label)
                        @php $peca = $buildEncontrada[$key] ?? null; @endphp

                        <div class="equipment-card {{ $peca ? 'filled' : 'empty' }}">
                            <div class="equipment-info">
                                <span class="equipment-slot">{{ $label }}</span>

                                @if ($peca)
                                    <h4 class="equipment-name">{{ $peca['nome'] }}</h4>

                                    <div class="equipment-skills">
                                        @php
                                            $hab1 = $habilidadesDisponiveis->firstWhere('id', $peca['habilidade_1_id']);
                                            $hab2 = $habilidadesDisponiveis->firstWhere('id', $peca['habilidade_2_id']);
                                        @endphp

                                        @if ($hab1 && $peca['nivel_habilidade_1'] > 0)
                                            <span class="skill-badge">
                                                {{ $hab1->nome }} <span
                                                    class="skill-points">+{{ $peca['nivel_habilidade_1'] }}</span>
                                            </span>
                                        @endif

                                        @if ($hab2 && $peca['nivel_habilidade_2'] > 0)
                                            <span class="skill-badge">
                                                {{ $hab2->nome }} <span
                                                    class="skill-points">+{{ $peca['nivel_habilidade_2'] }}</span>
                                            </span>
                                        @endif
                                    </div>
                                @else
                                    <span class="equipment-none">Espaço Livre</span>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state text-center" style="opacity: 0.5; padding: 2rem 0;">
                    <p>Adicione as habilidades desejadas acima e clique em "Encontrar set" para ver a mágica acontecer.
                    </p>
                    <div class="squares" style="justify-content: center; transform: scale(0.8);">
                        <div class="square"></div>
                        <div class="square"></div>
                        <div class="square"></div>
                        <div class="square"></div>
                        <div class="square"></div>
                        <div class="square"></div>
                    </div>
                </div>
        @endif
    </div>
</div>
