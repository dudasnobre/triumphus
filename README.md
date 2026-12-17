🏆 TRIUMPHUS

<p align="center">
<strong>A PAIXÃO PELO ESPORTE, EM MOVIMENTO.</strong>
</p>

<p align="center">
Uma plataforma completa para gerenciar, organizar e divulgar campeonatos esportivos de futsal e vôlei.
</p>

<p align="center">
<img src="https://img.shields.io/badge/PHP-8.4%2B-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP">
<img src="https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel">
<img src="https://img.shields.io/badge/SQLite-Database-003B57?style=for-the-badge&logo=sqlite&logoColor=white" alt="SQLite">
<img src="https://img.shields.io/badge/Tailwind_CSS-3-06B6D4?style=for-the-badge&logo=tailwindcss&logoColor=white" alt="Tailwind">
</p>

📌 SOBRE O PROJETO

O Triumphus é uma plataforma web desenvolvida para gerenciar, organizar e divulgar campeonatos esportivos de futsal e vôlei, masculinos e femininos.

O sistema reúne em um só lugar organizadores, equipes, atletas e torcedores, proporcionando uma experiência completa de acompanhamento esportivo.

🏅 Compromisso com a realidade esportiva: os dados vêm sempre dos cadastros reais feitos pelo administrador. O sistema não inventa resultados, atletas ou conquistas.
⚽ PRINCIPAIS FUNCIONALIDADES

<table>
<tr>
<td width="50%" valign="top">
<h3>🏆 Campeonatos</h3>
<ul>
<li>Cadastro e edição.</li>
<li>Publicação de campeonatos.</li>
<li>Classificação automática.</li>
<li>Regras de pontuação e desempate de futsal e vôlei.</li>
</ul>
</td>
<td width="50%" valign="top">
<h3>🛡️ Times próprios</h3>
<ul>
<li>Cadastro de equipes.</li>
<li>Nome, esporte e gênero.</li>
<li>Cores, técnicos e escudos.</li>
<li>Exibição dos times no site.</li>
</ul>
</td>
</tr>
<tr>
<td width="50%" valign="top">
<h3>👤 Cards de jogadores</h3>
<ul>
<li>Nome, apelido e número.</li>
<li>Posição, função e situação.</li>
<li>Fotografia dos atletas.</li>
<li>Gols, assistências, cartões e votos reais.</li>
</ul>
</td>
<td width="50%" valign="top">
<h3>🏟️ Jogos por modalidade</h3>
<ul>
<li>Futsal Masculino.</li>
<li>Futsal Feminino.</li>
<li>Vôlei Masculino.</li>
<li>Vôlei Feminino.</li>
</ul>
</td>
</tr>
<tr>
<td width="50%" valign="top">
<h3>🔴 Mesa de controle ao vivo</h3>
<ul>
<li>Placar em tempo real.</li>
<li>Controle de períodos.</li>
<li>Registro de gols e assistências.</li>
<li>Registro de cartões.</li>
<li>Acompanhamento em <code>/ao-vivo</code>, com atualização automática.</li>
</ul>
</td>
<td width="50%" valign="top">
<h3>🥇 Premiações</h3>
<ul>
<li>Artilheiro.</li>
<li>Rei das assistências.</li>
<li>Craque da torcida.</li>
<li>Prêmios calculados com dados reais.</li>
</ul>
</td>
</tr>
<tr>
<td width="50%" valign="top">
<h3>❤️ Interação com torcedores</h3>
<ul>
<li>Votação de craque da partida.</li>
<li>Um voto por usuário por jogo.</li>
<li>Seguir times favoritos.</li>
<li>Painel com jogos dos times seguidos.</li>
</ul>
</td>
<td width="50%" valign="top">
<h3>📸 Recursos adicionais</h3>
<ul>
<li>Busca geral por times, jogadores e campeonatos.</li>
<li>QR Code em cada partida, gerado no navegador.</li>
<li>Galeria de fotos por campeonato.</li>
<li>Chaveamento eliminatório.</li>
</ul>
</td>
</tr>
</table>

🔐 PERFIS DE ACESSO

<table>
<tr>
<th align="center">👑 ADMINISTRADOR</th>
<th align="center">❤️ TORCEDOR</th>
</tr>
<tr>
<td valign="top">
<ul>
<li>Cadastra e edita times.</li>
<li>Cadastra e edita jogadores.</li>
<li>Cadastra e edita campeonatos.</li>
<li>Cadastra e edita jogos.</li>
<li>Gerencia usuários.</li>
</ul>
</td>
<td valign="top">
<ul>
<li>Consulta informações dos campeonatos.</li>
<li>Acompanha jogos e resultados.</li>
<li>Segue times favoritos.</li>
<li>Vota no craque da partida.</li>
</ul>
</td>
</tr>
</table>

👩‍💻 INTEGRANTES

<p align="center">
<strong>Dupla responsável pelo desenvolvimento do projeto Triumphus.</strong>
</p>

<table align="center">
<thead>
<tr>
<th align="center">Integrante</th>
<th align="center">Número</th>
</tr>
</thead>
<tbody>
<tr>
<td>Maria Eduarda Santos Nobre</td>
<td align="center"><strong>33</strong></td>
</tr>
<tr>
<td>Ana Giulia de Brito Brasil</td>
<td align="center"><strong>2</strong></td>
</tr>
</tbody>
</table>

💻 TECNOLOGIAS UTILIZADAS
Tecnologia	Utilização
PHP 8.4+	Linguagem do back-end
Laravel 13	Framework (rotas, Eloquent, autenticação e testes)
Laravel Breeze	Login, cadastro e recuperação de senha
SQLite	Banco de dados (database/database.sqlite)
Blade	Templates das páginas
Tailwind CSS 3	Estilização
Vite 8	Compilação dos assets
Alpine.js	Interatividade (menu móvel e avisos)
qrcode (npm)	Geração dos QR Codes
PHPUnit	Testes automatizados
⚙️ PRÉ-REQUISITOS

Antes de executar o projeto, instale as seguintes ferramentas:

Git
PHP 8.4 ou superior
Composer 2
Node.js 20 ou superior
npm
Extensões necessárias do PHP

O PHP precisa ter as seguintes extensões instaladas:

mbstring
xml
curl
sqlite3
pdo_sqlite
fileinfo
openssl
tokenizer
ctype
Conferir as versões instaladas

Execute os comandos no terminal:

bash
php -v
composer -V
node -v
npm -v

⚠️ Atenção: o Laravel 13 não funciona com PHP 8.3 ou inferior.
🚀 COMO RODAR O PROJETO

Siga o passo a passo para instalar e executar o Triumphus em sua máquina.

1. Clonar o repositório

Abra o terminal e execute:

bash
git clone <URL-DO-REPOSITORIO>
cd <PASTA-DO-PROJETO>


Entre na pasta onde está localizado o arquivo artisan.

2. Instalar as dependências

Execute:

bash
composer install
npm install

3. Configurar o ambiente

Copie o arquivo de exemplo e gere a chave da aplicação:

bash
cp .env.example .env
php artisan key:generate


No Windows (PowerShell), utilize:

powershell
copy .env.example .env


Abra o arquivo .env e confirme se estas linhas estão configuradas:

env
APP_NAME=Triumphus
APP_LOCALE=pt_BR
APP_URL=http://localhost:8000
DB_CONNECTION=sqlite

Configuração opcional do administrador

Para definir o nome, o e-mail e a senha do administrador, acrescente ao arquivo .env:

env
ADMIN_NAME="Administrador Triumphus"
ADMIN_EMAIL=admin@triumphus.com
ADMIN_PASSWORD=Triumphus@2026


Se não definir essas informações, o sistema utiliza esses mesmos valores padrão.

4. Criar o banco de dados

O banco de dados é um arquivo SQLite.

Linux/macOS:

bash
touch database/database.sqlite


Windows (PowerShell):

powershell
New-Item database/database.sqlite


Depois, execute as migrations com os dados de exemplo:

bash
php artisan migrate:fresh --seed

⚠️ Atenção: o comando migrate:fresh apaga as tabelas existentes e recria o banco de dados. Não o utilize em um banco com dados importantes sem antes fazer backup.
5. Preparar as imagens enviadas e os assets

Execute:

bash
php artisan storage:link
npm run build

6. Iniciar a aplicação

Execute:

bash
php artisan serve


Acesse o sistema pelo navegador:

<p align="center">
<a href="http://localhost:8000">
<strong>🌐 http://localhost:8000</strong>
</a>
</p>

Modo de desenvolvimento

Para desenvolver com recarga automática dos estilos, deixe o seguinte comando rodando em outro terminal:

bash
npm run dev

🔑 ACESSOS DE TESTE

As contas abaixo são criadas pelo comando:

bash
php artisan migrate:fresh --seed

Credenciais
Perfil	E-mail	Senha
Administrador	admin@triumphus.com	Triumphus@2026
Torcedor (somente consulta)	torcedor@triumphus.com	Torcedor@2026
Endereços de acesso
Perfil	Rota
Administrador	/admin
Torcedor	/minha-conta

Quem se cadastra pelo site entra sempre como torcedor.

Promover uma conta a administrador

Para promover um usuário a administrador, execute:

bash
php artisan triumphus:make-admin email@exemplo.com

🔒 Segurança: troque as senhas padrão antes de publicar o sistema.
🧪 RODAR OS TESTES

Para executar os testes automatizados, utilize:

bash
php artisan test

🛠️ COMANDOS ÚTEIS
Comando	O que faz
php artisan migrate:fresh --seed	Recria o banco com os dados de exemplo (apaga os dados atuais).
php artisan triumphus:make-admin email	Promove um usuário a administrador (--revoke volta a torcedor).
php artisan triumphus:limpar-orfaos	Remove partidas sem campeonato ou sem equipes.
php artisan optimize:clear	Limpa os caches da aplicação.
❗ PROBLEMAS COMUNS
1. Erro: "Please provide a valid cache path"

Crie as pastas de armazenamento necessárias:

bash
mkdir -p storage/framework/{views,cache/data,sessions} storage/logs bootstrap/cache


Depois, ajuste as permissões:

bash
chmod -R 775 storage bootstrap/cache

2. Página sem estilo

Execute:

bash
npm run build


Ou, durante o desenvolvimento:

bash
npm run dev

3. Imagens enviadas não aparecem

Execute:

bash
php artisan storage:link

4. Erro de versão do PHP no composer install

Atualize o PHP para a versão 8.4 ou superior.

<p align="center">
<strong>🏆 TRIUMPHUS</strong>
<br>
<em>A paixão pelo esporte, em movimento.</em>
<br><br>
Desenvolvido pela dupla:
<br><br>
<strong>Maria Eduarda Santos Nobre — Nº 33</strong>
<br>
<strong>Ana Giulia de Brito Brasil — Nº 2</strong>
</p>

<p align="center">
⚽ FUTSAL &nbsp; | &nbsp; 🏐 VÔLEI &nbsp; | &nbsp; 🏆 ESPORTE
</p>
