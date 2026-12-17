🏆 TRIUMPHUS

<h3 align="center">A paixão pelo esporte, em movimento.</h3>

<p align="center">
<strong>Uma plataforma completa para organizar, gerenciar e acompanhar campeonatos de futsal e vôlei.</strong>
</p>

<p align="center">
<img src="https://img.shields.io/badge/PHP-8.4%2B-777BB4?style=for-the-badge&logo=php&logoColor=white" />
<img src="https://img.shields.io/badge/Laravel-13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" />
<img src="https://img.shields.io/badge/SQLite-Database-003B57?style=for-the-badge&logo=sqlite&logoColor=white" />
<img src="https://img.shields.io/badge/Status-Em%20desenvolvimento-gold?style=for-the-badge" />
</p>

⚽ Sobre o Projeto

Triumphus é uma plataforma web desenvolvida para gerenciar, organizar e divulgar campeonatos esportivos de futsal e vôlei, nas categorias masculinas e femininas.

O sistema reúne em um só lugar organizadores, equipes, atletas e torcedores, proporcionando uma experiência completa de acompanhamento esportivo.

🏅 Os dados esportivos são provenientes dos cadastros reais realizados pelo administrador. O sistema não inventa resultados, atletas ou conquistas.
🚀 Principais Funcionalidades

<table>
<tr>
<td width="50%">

🏆 Campeonatos
Cadastro e edição.
Publicação de campeonatos.
Classificação automática.
Regras de pontuação e desempate.
🛡️ Times
Cadastro de equipes próprias.
Nome, esporte e gênero.
Cores, técnicos e escudos.
👤 Jogadores
Cards personalizados.
Nome, apelido e número.
Posição, função e situação.
Estatísticas reais de desempenho.
⚽ Jogos
Futsal masculino.
Futsal feminino.
Vôlei masculino.
Vôlei feminino.

</td>
<td width="50%">

🔴 Ao vivo
Placar em tempo real.
Controle de períodos.
Registro de gols e assistências.
Registro de cartões.
Atualização automática em /ao-vivo.
🥇 Premiações
Artilheiro.
Rei das assistências.
Craque da torcida.
❤️ Interação
Votação de craque da partida.
Um voto por usuário por jogo.
Seguir times favoritos.
Painel personalizado.
📸 Outros recursos
Busca geral.
QR Code por partida.
Galeria de fotos.
Chaveamento eliminatório.

</td>
</tr>
</table>

🔐 Perfis de acesso
Administrador	Torcedor
Gerencia campeonatos	Consulta campeonatos
Cadastra equipes	Segue times favoritos
Cadastra jogadores	Vota no craque
Gerencia partidas	Acompanha jogos
Gerencia usuários	Consulta estatísticas
👩‍💻 Integrantes

<p align="center">
<strong>Dupla responsável pelo desenvolvimento do Triumphus</strong>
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
<td align="center">33</td>
</tr>
<tr>
<td>Ana Giulia de Brito Brasil</td>
<td align="center">2</td>
</tr>
</tbody>
</table>

💻 Tecnologias Utilizadas
Tecnologia	Aplicação
PHP 8.4+	Linguagem do back-end
Laravel 13	Framework principal
Laravel Breeze	Autenticação
SQLite	Banco de dados
Blade	Templates das páginas
Tailwind CSS 3	Estilização
Vite 8	Compilação dos assets
Alpine.js	Interatividade
qrcode (npm)	Geração de QR Codes
PHPUnit	Testes automatizados
⚙️ Pré-requisitos

Antes de executar o projeto, instale:

Git
PHP 8.4 ou superior.
Composer 2.
Node.js 20 ou superior.
npm.

Extensões necessárias do PHP:

mbstring, xml, curl, sqlite3, pdo_sqlite, fileinfo, openssl, tokenizer e ctype.

Confira as versões:

bash
php -v
composer -V
node -v
npm -v

⚠️ O Laravel 13 não funciona com PHP 8.3 ou inferior.
📥 Instalação e execução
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


Gere a chave da aplicação:

bash
php artisan key:generate


No Windows PowerShell:

powershell
copy .env.example .env


Configure o arquivo .env:

env
APP_NAME=Triumphus
APP_LOCALE=pt_BR
APP_URL=http://localhost:8000
DB_CONNECTION=sqlite


Configuração opcional do administrador:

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

5. Preparar imagens e arquivos
bash
php artisan storage:link
npm run build

6. Iniciar o sistema
bash
php artisan serve


Acesse no navegador:

🌐 http://localhost:8000

Para desenvolvimento com atualização automática:

bash
npm run dev

🔑 Acessos de demonstração

As contas abaixo são criadas pelo comando php artisan migrate:fresh --seed.

Perfil	E-mail	Senha
Administrador	admin@triumphus.com	Triumphus@2026
Torcedor	torcedor@triumphus.com	Torcedor@2026

Páginas de acesso:

Administrador: /admin
Torcedor: /minha-conta

Quem se cadastra pelo site recebe automaticamente o perfil de torcedor.

Para promover um usuário a administrador:

bash
php artisan triumphus:make-admin email@exemplo.com

🔒 Importante: altere as senhas padrão antes de publicar o sistema.
🧪 Testes automatizados

Para executar os testes:

bash
php artisan test

🛠️ Comandos úteis
Comando	Descrição
php artisan migrate:fresh --seed	Recria o banco e os dados de exemplo.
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
Desenvolvido por <strong>Maria Eduarda Santos Nobre</strong> e <strong>Ana Giulia de Brito Brasil</strong>.
</p>
