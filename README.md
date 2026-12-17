🏆 Triumphus
A paixão pelo esporte, em movimento.
📌 Sobre o Projeto

Triumphus é uma plataforma web para gerenciar, organizar e divulgar campeonatos esportivos de futsal e vôlei, masculinos e femininos. Reúne em um só sistema organizadores, equipes, atletas e torcedores.

Os dados esportivos vêm sempre dos cadastros reais feitos pelo administrador. O sistema não inventa resultados, atletas ou conquistas.

⚽ Principais Funcionalidades
Campeonatos: cadastro, edição, publicação e classificação automática, com as regras de pontuação e desempate de futsal e vôlei.
Times próprios: o administrador cadastra os times (nome, esporte, gênero, cor, técnico e escudo) e eles aparecem no site.
Cards de jogadores: nome, apelido, número, posição, função, situação e foto, com gols, assistências, cartões e votos reais.
Jogos por modalidade: abas para Futsal Masculino, Futsal Feminino, Vôlei Masculino e Vôlei Feminino.
Mesa de controle ao vivo: placar, período e eventos (gols, assistências e cartões) em tempo real. O público acompanha em /ao-vivo, com atualização automática.
Prêmios: artilheiro, rei das assistências e craque da torcida, calculados dos dados reais.
Votação de craque da partida: um voto por usuário por jogo.
Seguir times: o torcedor segue times e vê os jogos deles no painel.
Busca geral: pesquisa por times, jogadores e campeonatos.
QR Code: em cada partida, gerado no navegador.
Galeria: fotos por campeonato e chaveamento eliminatório.
🔐 Dois perfis de acesso

1. Administrador

Cadastra e edita times.
Cadastra e edita jogadores.
Cadastra e edita campeonatos.
Cadastra e edita jogos.
Gerencia usuários.

2. Torcedor

Consulta as informações dos campeonatos.
Acompanha jogos e resultados.
Segue times favoritos.
Vota no craque da partida.
👩‍💻 Integrantes

Dupla responsável pelo desenvolvimento do projeto Triumphus:

Nome completo	Número
Maria Eduarda Santos Nobre	33
Ana Giulia de Brito Brasil	2
💻 Tecnologias Utilizadas
Tecnologia	Uso
PHP 8.4+	Linguagem do back-end
Laravel 13	Framework (rotas, Eloquent, autenticação e testes)
Laravel Breeze	Login, cadastro e recuperação de senha
SQLite	Banco de dados (arquivo database/database.sqlite)
Blade	Templates das páginas
Tailwind CSS 3	Estilização
Vite 8	Compilação dos assets
Alpine.js	Interatividade (menu móvel e avisos)
qrcode (npm)	Geração dos QR Codes
PHPUnit	Testes automatizados
⚙️ Pré-requisitos

Instale estas ferramentas antes de rodar o projeto:

Git
PHP 8.4 ou superior, com as extensões:
mbstring
xml
curl
sqlite3
pdo_sqlite
fileinfo
openssl
tokenizer
ctype
Composer 2
Node.js 20 ou superior, com o npm.
Conferir as versões instaladas

Execute os comandos no terminal:

bash
php -v
composer -V
node -v
npm -v

⚠️ Atenção: o Laravel 13 não funciona com PHP 8.3 ou inferior.
🚀 Como Rodar o Projeto (Passo a Passo)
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

⚠️ O comando migrate:fresh apaga as tabelas existentes e recria o banco de dados. Não o utilize em um banco com dados importantes sem antes fazer backup.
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

http://localhost:8000

Modo de desenvolvimento

Para desenvolver com recarga automática dos estilos, deixe o seguinte comando rodando em outro terminal:

bash
npm run dev

🔑 Acessos de Teste

As contas abaixo são criadas pelo comando php artisan migrate:fresh --seed.

Perfil	E-mail	Senha
Administrador	admin@triumphus.com	Triumphus@2026
Torcedor (somente consulta)	torcedor@triumphus.com	Torcedor@2026
Endereços de acesso
Administrador: /admin
Torcedor: /minha-conta

Quem se cadastra pelo site entra sempre como torcedor.

Promover uma conta a administrador

Para promover um usuário a administrador, execute:

bash
php artisan triumphus:make-admin email@exemplo.com

🔒 Segurança: troque as senhas padrão antes de publicar o sistema.
🧪 Rodar os Testes

Para executar os testes automatizados, utilize:

bash
php artisan test

🛠️ Comandos Úteis
Comando	O que faz
php artisan migrate:fresh --seed	Recria o banco com os dados de exemplo (apaga os dados atuais).
php artisan triumphus:make-admin email	Promove um usuário a administrador (--revoke volta a torcedor).
php artisan triumphus:limpar-orfaos	Remove partidas sem campeonato ou sem equipes.
php artisan optimize:clear	Limpa os caches da aplicação.
❗ Problemas Comuns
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
<br>
<strong>Maria Eduarda Santos Nobre — Nº 33</strong>
<br>
<strong>Ana Giulia de Brito Brasil — Nº 2</strong>
</p>
