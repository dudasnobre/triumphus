🏆 TRIUMPHUS

<h3 align="center">A paixão pelo esporte, em movimento.</h3>

<p align="center">
Plataforma web de gerenciamento e divulgação de campeonatos de futsal e vôlei.
</p>

<p align="center">
<img src="https://img.shields.io/badge/PHP-8.4+-777BB4?style=flat-square&logo=php&logoColor=white">
<img src="https://img.shields.io/badge/Laravel-13-FF2D20?style=flat-square&logo=laravel&logoColor=white">
<img src="https://img.shields.io/badge/SQLite-Database-003B57?style=flat-square&logo=sqlite&logoColor=white">
<img src="https://img.shields.io/badge/Tailwind_CSS-3-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white">
</p>

📌 Índice
Sobre o projeto
Funcionalidades
Integrantes
Tecnologias
Pré-requisitos
Instalação
Acessos de teste
Testes
Comandos úteis
Problemas comuns
🎯 Sobre o projeto

O Triumphus é uma plataforma web desenvolvida para gerenciar, organizar e divulgar campeonatos esportivos de futsal e vôlei, nas categorias masculinas e femininas.

O sistema reúne organizadores, equipes, atletas e torcedores em um único ambiente, facilitando o gerenciamento das competições e o acompanhamento dos resultados.

Nosso compromisso: todos os dados esportivos são provenientes de cadastros reais realizados pelo administrador. O sistema não inventa resultados, atletas ou conquistas.
⚽ Funcionalidades
🏆 Campeonatos
Cadastro, edição e publicação.
Classificação automática.
Regras de pontuação e desempate de futsal e vôlei.
🛡️ Equipes
Cadastro de times próprios.
Nome, modalidade, gênero e cores.
Cadastro de técnicos e escudos.
👤 Jogadores
Cards personalizados.
Nome, apelido, número e posição.
Função, situação e fotografia.
Estatísticas reais de gols, assistências, cartões e votos.
🏟️ Jogos
Futsal masculino.
Futsal feminino.
Vôlei masculino.
Vôlei feminino.
🔴 Mesa de controle ao vivo
Atualização do placar em tempo real.
Controle de períodos.
Registro de gols, assistências e cartões.
Acompanhamento público pela página /ao-vivo.
🥇 Premiações
Artilheiro.
Rei das assistências.
Craque da torcida.
❤️ Interação com torcedores
Votação de craque da partida.
Um voto por usuário por jogo.
Seguir times favoritos.
Painel personalizado com os jogos dos times seguidos.
📸 Recursos adicionais
Busca geral por times, jogadores e campeonatos.
QR Code individual por partida.
Galeria de fotos por campeonato.
Chaveamento eliminatório.
🔐 Perfis de acesso
Administrador	Torcedor
Gerencia campeonatos	Consulta campeonatos
Cadastra equipes	Segue equipes
Cadastra jogadores	Vota no craque
Gerencia partidas	Acompanha jogos
Gerencia usuários	Consulta estatísticas
👩‍💻 Integrantes

Dupla responsável pelo desenvolvimento do Triumphus.

Nome completo	Número
Maria Eduarda Santos Nobre	33
Ana Giulia de Brito Brasil	2
💻 Tecnologias utilizadas
Tecnologia	Utilização
PHP 8.4+	Linguagem do back-end
Laravel 13	Framework principal
Laravel Breeze	Autenticação
SQLite	Banco de dados
Blade	Templates das páginas
Tailwind CSS 3	Estilização
Vite 8	Compilação dos assets
Alpine.js	Interatividade
qrcode (npm)	Geração dos QR Codes
PHPUnit	Testes automatizados
⚙️ Pré-requisitos

Antes de executar o projeto, instale:

Git
PHP 8.4 ou superior.
Composer 2.
Node.js 20 ou superior.
npm.
Extensões necessárias do PHP

mbstring, xml, curl, sqlite3, pdo_sqlite, fileinfo, openssl, tokenizer e ctype.

Conferir versões
bash
php -v
composer -V
node -v
npm -v

⚠️ O Laravel 13 não funciona com PHP 8.3 ou inferior.
🚀 Instalação
1. Clonar o repositório
bash
git clone <URL-DO-REPOSITORIO>
cd <PASTA-DO-PROJETO>


Entre na pasta onde está o arquivo artisan.

2. Instalar dependências
bash
composer install
npm install

3. Configurar o ambiente

Copie o arquivo de exemplo:

bash
cp .env.example .env


No Windows PowerShell:

powershell
copy .env.example .env


Gere a chave da aplicação:

bash
php artisan key:generate


Configure o arquivo .env:

env
APP_NAME=Triumphus
APP_LOCALE=pt_BR
APP_URL=http://localhost:8000
DB_CONNECTION=sqlite

Configuração opcional do administrador
env
ADMIN_NAME="Administrador Triumphus"
ADMIN_EMAIL=admin@triumphus.com
ADMIN_PASSWORD=Triumphus@2026


Caso não sejam definidos, o sistema utiliza esses mesmos valores padrão.

4. Criar o banco de dados

O projeto utiliza SQLite.

Linux/macOS:

bash
touch database/database.sqlite


Windows PowerShell:

powershell
New-Item database/database.sqlite


Execute as migrations e os dados de exemplo:

bash
php artisan migrate:fresh --seed

5. Preparar imagens e assets
bash
php artisan storage:link
npm run build

6. Iniciar a aplicação
bash
php artisan serve


Acesse:

http://localhost:8000

Para desenvolvimento com atualização automática:

bash
npm run dev

🔑 Acessos de teste

As contas abaixo são criadas pelo comando php artisan migrate:fresh --seed.

Perfil	E-mail	Senha
Administrador	admin@triumphus.com	Triumphus@2026
Torcedor	torcedor@triumphus.com	Torcedor@2026

Endereços de acesso:

Administrador: /admin
Torcedor: /minha-conta

Quem se cadastra pelo site recebe automaticamente o perfil de torcedor.

Promover um usuário a administrador
bash
php artisan triumphus:make-admin email@exemplo.com

🔒 Altere as senhas padrão antes de publicar o sistema.
🧪 Testes

Para executar os testes automatizados:

bash
php artisan test

🛠️ Comandos úteis
Comando	Descrição
php artisan migrate:fresh --seed	Recria o banco com os dados de exemplo.
php artisan triumphus:make-admin email	Promove um usuário a administrador.
php artisan triumphus:make-admin email --revoke	Retorna o usuário ao perfil de torcedor.
php artisan triumphus:limpar-orfaos	Remove partidas sem campeonato ou equipes.
php artisan optimize:clear	Limpa os caches da aplicação.
❗ Problemas comuns

<details>
<summary><strong>Erro: Please provide a valid cache path</strong></summary>

Crie as pastas necessárias:

bash
mkdir -p storage/framework/{views,cache/data,sessions} storage/logs bootstrap/cache
chmod -R 775 storage bootstrap/cache


</details>

<details>
<summary><strong>Página sem estilos</strong></summary>

Execute:

bash
npm run build


Ou, durante o desenvolvimento:

bash
npm run dev


</details>

<details>
<summary><strong>Imagens enviadas não aparecem</strong></summary>

Execute:

bash
php artisan storage:link


</details>

<details>
<summary><strong>Erro de versão do PHP no Composer</strong></summary>

Atualize o PHP para a versão 8.4 ou superior.

</details>

<p align="center">
<strong>🏆 TRIUMPHUS</strong>
<br>
<em>A paixão pelo esporte, em movimento.</em>
<br><br>
Desenvolvido por Maria Eduarda Santos Nobre e Ana Giulia de Brito Brasil.
</p>
