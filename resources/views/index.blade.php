<x-layout>
    <div class="wrap">
        <main class="card" role="main">
            <h1>Baú do Caçador</h1>
            <p>Este é um protótipo que busca soluções de combinações possíveis de armaduras conforme o usuário
                solicita
                .
            </p>

            <form id="search-form" class="search-form" role="search">
                <div class="actions">
                    <!-- Lista de linhas de busca: cada linha contém Habilidade + Nível -->
                    <div id="search-list" class="search-list">
                        <div class="search-row">
                            <label for="skill-select-1" class="field-label">
                                Habilidade
                                <select id="skill-select-1" name="skill-select-1" class="skill-select">
                                    <option value="">— selecione —</option>
                                    <option value="attack_boost">Attack Boost (stub)</option>
                                    <option value="critical_eye">Critical Eye (stub)</option>
                                    <option value="agitator">Agitator (stub)</option>
                                </select>
                            </label>

                            <label for="skill-level-1" class="field-label">
                                Nível
                                <input id="skill-level-1" name="skill-level-1" type="number" min="1"
                                    max="7" step="1" value="1" class="skill-level">
                            </label>
                        </div>
                    </div>

                    <button id="add-square" type="button" class="btn icon-btn" aria-label="Adicionar busca"
                        title="Adicionar busca">
                        <span style="font-size:20px;line-height:1;">+</span>
                    </button>
                </div>
                <hr>
                <button id="find-set" type="submit" class="btn find-btn" aria-label="Encontrar set"
                    title="Encontrar set">Encontrar set</button>
            </form>
            <!-- Cinco quadrados: cada um contém uma div que será preenchida depois com texto -->
            <div class="squares">
                <div class="square">
                    <div class="slot" data-slot="1"></div>
                </div>
                <div class="square">
                    <div class="slot" data-slot="2"></div>
                </div>
                <div class="square">
                    <div class="slot" data-slot="3"></div>
                </div>
                <div class="square">
                    <div class="slot" data-slot="4"></div>
                </div>
                <div class="square">
                    <div class="slot" data-slot="5"></div>
                </div>
            </div>
        </main>
    </div>
</x-layout>
