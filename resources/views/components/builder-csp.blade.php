<?php

use Livewire\Component;
use App\Models\Habilidade;

new class extends Component {
    public $habilidadesDisponiveis = [];
    public $restricoes = [];

    public function mount()
    {
        // O Livewire busca no banco ao nascer na tela
        $this->habilidadesDisponiveis = Habilidade::orderBy('nome')->get();
        $this->adicionarRestricao(); // Já começa com uma linha vazia
    }

    public function adicionarRestricao()
    {
        // Adiciona um novo array vazio à lista
        $this->restricoes[] = ['habilidade_id' => '', 'nivel_desejado' => 1];
    }

    public function removerRestricao($index)
    {
        // Remove a linha clicada e reorganiza os índices
        unset($this->restricoes[$index]);
        $this->restricoes = array_values($this->restricoes);
    }

    public function buscarBuild()
    {
        // Aqui o motor CSP será acionado no futuro!
    }
}; ?>

<div>
    <form wire:submit.prevent="buscarBuild" class="search-form">
        <div class="actions">

            <div class="search-list w-full">
                @foreach ($restricoes as $index => $restricao)
                    <div class="search-row flex gap-2 w-full items-end" wire:key="linha-{{ $index }}">

                        <label class="field-label flex-1">
                            Habilidade
                            <select wire:model="restricoes.{{ $index }}.habilidade_id" class="skill-select"
                                style="min-width: 200px;">
                                <option value="">— selecione —</option>
                                @foreach ($habilidadesDisponiveis as $habilidade)
                                    <option value="{{ $habilidade->id }}">{{ $habilidade->nome }}</option>
                                @endforeach
                            </select>
                        </label>

                        <label class="field-label">
                            Nível
                            <input wire:model="restricoes.{{ $index }}.nivel_desejado" type="number"
                                min="1" max="7" step="1" class="skill-level">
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
        </div>

        <hr class="divider">

        <button type="submit" class="btn find-btn" aria-label="Encontrar set" title="Encontrar set">
            Encontrar set
        </button>
    </form>
</div>
