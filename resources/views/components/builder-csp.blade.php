<?php

use Livewire\Component;
use App\Models\Habilidade;
use App\Services\MotorCspService;

new class extends Component {
    public $habilidadesDisponiveis = [];
    public $restricoes = [];

    // Novas variáveis para controlar a tela de resultados
    public $buildEncontrada = null;
    public $mensagemErro = '';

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

    // O Laravel injeta o Motor automaticamente aqui
    public function buscarBuild(MotorCspService $motorCsp)
    {
        $this->mensagemErro = '';
        $this->buildEncontrada = null;

        $restricoesValidas = array_filter($this->restricoes, function ($restricao) {
            return !empty($restricao['habilidade_id']);
        });

        if (empty($restricoesValidas)) {
            $this->mensagemErro = 'Selecione pelo menos uma habilidade para buscar.';
            return;
        }

        // 2. Passe a variável $this->rank como o segundo parâmetro para o motor!
        $resultado = $motorCsp->calcular($restricoesValidas);

        if ($resultado['sucesso']) {
            $this->buildEncontrada = $resultado['equipamentos'];
        } else {
            $this->mensagemErro = 'Nenhum conjunto de armadura consegue atingir essa combinação exata.';
        }
    }
}; ?>

<div>
    <form wire:submit.prevent="buscarBuild" class="search-form">
        <div class="actions">
            <div>
                <label for="rank-select" class="field-label">Rank</label>
                <select wire:model="rank" class="skill-select" id="rank-select">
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
                                <option value="">— selecione —</option>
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

        <button type="submit" class="btn find-btn" aria-label="Encontrar set" title="Encontrar set">
            Encontrar set
        </button>
    </form>
    <div style="margin-top: 2rem; background: #000; padding: 1rem; border-radius: 8px;">
        <h3 style="color: #ff4f4f; margin-bottom: 1rem;">Raio-X do Array:</h3>
        @dump($restricoes)
    </div>
    <div class="results-area" style="margin-top: 2rem;">

        @if (!empty($mensagemErro))
            <div class="error-alert">
                {{ $mensagemErro }}
            </div>
        @endif

        @if (!empty($buildEncontrada))
            <h3 class="results-title">Equipamento Recomendado</h3>

            <div class="equipment-grid text-only">
                @php
                    // Mapeamento limpo, apenas com os rótulos de texto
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
                            @else
                                <span class="equipment-none">Espaço Livre</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="empty-state text-center" style="opacity: 0.5; padding: 2rem 0;">
                <p>Adicione as habilidades desejadas acima e clique em "Encontrar set" para ver a mágica acontecer.</p>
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
