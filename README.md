# Baú do Caçador: Otimizador de Armaduras para MHW

Uma ferramenta focada em resolver o complexo sistema de customização de equipamentos do *Monster Hunter World* utilizando a abordagem de Problemas de Satisfação de Restrições (CSP).

## Sobre o Projeto

Com mais de cinco trilhões de combinações possíveis de armaduras no jogo, encontrar o conjunto perfeito na "força bruta" é computacionalmente inviável. Este projeto resolve esse problema de otimização combinatória (NP-Completo) através de um motor de busca estruturado em **PHP/Laravel**, implementando:

* Algoritmo principal de **Backtracking**.
* Otimização de poda na árvore de busca com **Forward Checking**.
* Heurísticas de ordenação: **MRV** (Minimum Remaining Value), **Grau** e **LCV** (Least Constraining Value).

O objetivo é permitir que o caçador insira as habilidades desejadas e receba um conjunto de armadura válido (Cabeça, Torso, Braços, Cintura e Pernas) em um tempo computacionalmente razoável.

## Tecnologias Utilizadas
* PHP 8.4
* Framework Laravel 13.x
* Banco de Dados Relacional (MySQL)

## Como Executar Localmente

Siga os passos abaixo para rodar o protótipo no seu ambiente de desenvolvimento:

1. **Clone o repositório:**
   ```bash
   git clone [https://github.com/alylaxy/hunters-armory](https://github.com/alylaxy/hunters-armory.git)
   ```
2. **Acesse a pasta do projeto:**
   ```bash
   cd hunters-armory
   ```
3. **Instale as dependências:**
   ```bash
   composer install
   ```
4. **Configure as variáveis de ambiente:**
   Copie o arquivo .env.example para .env e configure suas credenciais de banco de dados.
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
5. **Execute as migrações para criar as tabelas no banco de dados:**
   Isso criará a estrutura do banco e populará as tabelas com o domínio inicial de armaduras e habilidades.
   ```bash
   php artisan migrate --seed
   ```
6. **Inicie o servidor local:**
   ```bash
   php artisan serve
   ```
7. **Acesse a aplicação:**
   Acesse http://localhost:8000 no seu navegador, insira suas restrições de habilidades no formulário e inicie a busca pela sua build ideal!
