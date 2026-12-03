# FCM-Desk

## O que é o FCM?
O FCM(FC Career Manager) é um gerenciador de modo carreira do FIFA/EA FC, que visa tornar mais prático anotar os dados de cada temporada do seu modo carreira e aumentar a imersão ao jogar uma carreira, anotando quem foi o Artilheiro, Destaque, Garçom do time, e demais estatísticas da temporada que por padrão o jogo descarta sempre que uma temporada nova se inicia.

## 1 - Motivação do Projeto:
 O FCM (FC Career Manager) surgiu originalmente como uma aplicação mobile desenvolvida para facilitar o registro e acompanhamento de informações de modos carreira em jogos da série FIFA/EA FC.

Durante uma carreira, diversas informações relevantes são reiniciadas ou deixam de estar disponíveis quando uma nova temporada é iniciada, como estatísticas individuais dos jogadores, artilharia, assistências, títulos conquistados e histórico de transferências. Dessa forma, o jogador precisa recorrer a anotações externas ou outras ferramentas para preservar o histórico de sua carreira.

A partir da experiência com a versão mobile, surgiu a proposta de desenvolver o FCM-Desk, uma versão web voltada principalmente para utilização em computadores. A aplicação busca oferecer uma interface mais adequada para o gerenciamento de uma quantidade maior de informações, permitindo registrar, organizar e consultar o histórico das temporadas de forma centralizada.

Embora o projeto tenha como principal referência os modos carreira dos jogos FIFA/EA FC, sua proposta também pode ser utilizada para outros jogos de futebol que possuam sistemas semelhantes de carreira, como a série PES/eFootball.

## 2 - Objetivos:
### Objetivo Geral
 - Desenvolver o FCM-Desk, uma aplicação web para gerenciamento e registro do histórico de modos carreira de jogos de futebol, permitindo ao usuário preservar e consultar informações de suas temporadas, jogadores, transferências, títulos e estatísticas que não são mantidas pelo jogo ao iniciar uma nova temporada.

### Objetivos Específicos
 - Permitir o cadastro e gerenciamento de diferentes modos carreira.
 - Registrar as temporadas disputadas em cada modo carreira.
 - Armazenar informações sobre jogadores, clubes e elencos utilizados.
 - Registrar estatísticas individuais dos jogadores, como gols, assistências e participações em partidas.
 - Registrar títulos e demais conquistas obtidas durante cada temporada.
 - Manter um histórico de transferências realizadas ao longo da carreira.
 - Permitir a consulta do histórico das temporadas e das principais estatísticas da carreira.
 - Disponibilizar uma interface web adaptada para utilização em computadores.
 - Facilitar a organização e preservação das informações que são descartadas ou reiniciadas pelo jogo ao iniciar uma nova temporada.

## 3 - Funcionalidades:
 ### Implementadas
 - Gerenciamento de carreiras: operações de criação, consulta, edição e exclusão de carreiras.
 - Autenticação de usuários: controle de acesso às funcionalidades privadas da aplicação.
 - Validação de formulários: aplicação de regras de validação para garantir a integridade dos dados enviados pelos formulários.
 - Interface web: páginas renderizadas pelo Blade e estilizadas com TailwindCSS.
 ### Planejadas para versões futuras:
 - Gerenciamento de temporadas.
 - Cadastro e gerenciamento de jogadores.
 - Registro de estatísticas individuais.
 - Identificação dos destaques de cada temporada, como artilheiro e líder de assistências.
 - Registro de títulos e conquistas.
 - Histórico de transferências.
 - Consulta consolidada do histórico das carreiras.


## 4 - Tecnologias
 - Laravel
 - PHP
 - MYSQL
 - Blade
 - Tailwind CSS

## 5 - Tela Principal da aplicação

<img width="1851" height="960" alt="image" src="https://github.com/user-attachments/assets/b3356f3c-88f3-46f8-b76d-84f8d6aee47d" />

## 6 - Módulos da disciplina aplicados

### Módulo 04 — Roteamento e Ciclo de Vida de uma Request

 - Definição e organização de rotas no Laravel.
 - Utilização de rotas GET e POST.
 - Utilização de rotas nomeadas.
 - Separação de responsabilidades entre rotas, Controllers e Views, seguindo o padrão MVC.
 - Processamento das requisições e retorno de respostas ao usuário.

### Módulo 05 — Views com Blade

 - Utilização da template engine Blade para renderização das páginas.
 - Organização das interfaces por meio de layouts e componentes.
 - Reutilização de elementos da interface.
 - Exibição dinâmica de informações nas páginas da aplicação.

### Módulo 06 — Estilização com TailwindCSS

 - Utilização do TailwindCSS para estilização das páginas.
 - Aplicação de classes utilitárias na construção das interfaces.
 - Organização visual de formulários, listagens e elementos de navegação.
 - Desenvolvimento de uma interface voltada à utilização em computadores.

### Módulo 07 — Forms e Validação de Requisições

 - Implementação de formulários para cadastro e edição de carreiras.
 - Criação e utilização de regras de validação (Validation Rules).
 - Tratamento de erros de validação.
 - Retorno de mensagens de feedback ao usuário.

### Módulo 08 — Autenticação de Usuários

 - Implementação do fluxo de autenticação de usuários.
 - Utilização de Middleware para proteção de rotas privadas.
 - Restrição de acesso às funcionalidades que exigem autenticação.

## 7. Instalação e execução

### Pré-requisitos

 - PHP e Composer instalados.
 - Node.js e NPM instalados.
 - Git instalado.

### Passo a passo

1. Clone o repositório:

   ```bash
   git clone https://github.com/Vinicius-FPach/FCM-Desk.git
   cd FCM-Desk
   ```

2. Instale as dependências do PHP:

   ```bash
   composer install
   ```

3. Instale as dependências do frontend:

   ```bash
   npm install
   ```

4. Configure o arquivo de ambiente:

   ```bash
   cp .env.example .env
   ```
   
5. Gere a chave da aplicação:

   ```bash
   php artisan key:generate
   ```

6. Inicie a aplicação:

   ```bash
   composer run dev
   ```

7. Acesse a aplicação pelo endereço:

   [http://127.0.0.1:8000](http://127.0.0.1:8000)

**Observação:** esta versão ainda não possui persistência das carreiras em banco de dados. A integração com o banco de dados está prevista para uma etapa futura do projeto.

## 8 - Artefatos de engenharia
 - Design das Telas:
   A modelagem das telas se encontra no seguinte link:
   https://www.figma.com/design/BRSRmXtw3Jjt64ObDp9xCC/FCMDESK?node-id=0-1&t=RFXWvQqohzTYNurS-1
 - Modelo do Banco de Dados:
   A modelagem do banco de dados se encontra no seguinte link:
   https://app.brmodeloweb.com/publicview/6ab99151ab16437217f9cb7b

## 9. Demonstração

Vídeo de apresentação do projeto e demonstração da implementação:

[Assistir à demonstração no YouTube](https://www.youtube.com/watch?v=xTRc0A-gI00)
