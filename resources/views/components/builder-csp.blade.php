<?php

use Livewire\Component;
use App\Models\Habilidade;
use App\Services\MotorCspService;

new class extends Component {
    public $habilidadesDisponiveis = [];
    public $restricoes = [];

    public function mount()
    {
        $this->habilidadesDisponiveis = Habilidade::orderBy('nome')->get();
        $this->rank = 1;
        $this->adicionarRestricao(); // Já começa com uma linha vazia
    }

    public function adicionarRestricao()
    {
        $this->restricoes[] = ['habilidade_id' => '', 'nivel_desejado' => 1];
    }

    public function removerRestricao($index)
    {
        // Remove a linha clicada e reorganiza os índices
        unset($this->restricoes[$index]);
        $this->restricoes = array_values($this->restricoes);
    }

    public function limparRestricoes()
    {
        unset($this->restricoes);
        $this->restricoes = [];
        $this->adicionarRestricao();
    }

    public function buscarBuild(MotorCspService $motorCsp)
    {
        $this->mensagemErro = '';
        $this->buildEncontrada = null;

        $restricoesValidas = array_filter($this->restricoes, function ($restricao) {
            return !empty($restricao['habilidade_id']);
        });

        if (empty($restricoesValidas)) {
            $this->mensagemErro = 'Adicione e selecione pelo menos uma habilidade para buscar o set.';
            return;
        }

        $resultado = $motorCsp->calcular($restricoesValidas);

        if ($resultado['sucesso']) {
            $this->buildEncontrada = $resultado['equipamentos'];
        } else {
            $this->mensagemErro = 'Nenhum set de armadura consegue atender a essa combinação de habilidades.';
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
</div>
