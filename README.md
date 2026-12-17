Triumphus
A paixão pelo esporte, em movimento.
Sobre o Projeto

Triumphus é uma plataforma web para gerenciar, organizar e divulgar campeonatos esportivos de futsal e vôlei, masculinos e femininos. Reúne em um só sistema organizadores, equipes, atletas e torcedores.

Os dados esportivos vêm sempre dos cadastros reais feitos pelo administrador. O sistema não inventa resultados, atletas ou conquistas.

Principais funcionalidades
Campeonatos: cadastro, edição, publicação e classificação automática, com as regras de pontuação e desempate de futsal e vôlei.
Times próprios: o administrador cadastra os times (nome, esporte, gênero, cor, técnico, escudo) e eles aparecem no site.
Cards de jogadores: nome, apelido, número, posição, função, situação e foto, com gols, assistências, cartões e votos reais.
Jogos por modalidade: abas para Futsal Masculino, Futsal Feminino, Vôlei Masculino e Vôlei Feminino.
Mesa de controle ao vivo: placar, período e eventos (gols, assistências, cartões) em tempo real. O público acompanha em /ao-vivo, com atualização automática.
Prêmios: artilheiro, rei das assistências e craque da torcida, calculados dos dados reais.
Votação de craque da partida: um voto por usuário por jogo.
Seguir times: o torcedor segue times e vê os jogos deles no painel.
Busca geral por times, jogadores e campeonatos.
QR Code em cada partida, gerado no navegador.
Galeria de fotos por campeonato e chaveamento eliminatório.
Dois perfis de acesso:
Administrador: cadastra e edita times, jogadores, campeonatos e jogos, e gerencia usuários.
Torcedor: somente consulta, segue times e vota no craque.
Integrantes

Dupla responsável pelo desenvolvimento do projeto Triumphus:

Nome completo	Número
Maria Eduarda Santos Nobre	33
Ana Giulia de Brito Brasil	2
Tecnologias Utilizadas
Tecnologia	Uso
PHP 8.4+	Linguagem do back-end
Laravel 13	Framework (rotas, Eloquent, autenticação, testes)
Laravel Breeze	Login, cadastro e recuperação de senha
SQLite	Banco de dados (arquivo database/database.sqlite)
Blade	Templates das páginas
Tailwind CSS 3	Estilização
Vite 8	Compilação dos assets
Alpine.js	Interatividade (menu móvel, avisos)
qrcode (npm)	Geração dos QR Codes
PHPUnit	Testes automatizados
Pré-requisitos

Instale estas ferramentas antes de rodar o projeto:

Git
PHP 8.4 ou superior, com as extensões: mbstring, xml, curl, sqlite3 (pdo_sqlite), fileinfo, openssl, tokenizer e ctype
Composer 2
Node.js 20 ou superior (com o npm)

Para conferir as versões:

bash
php -v
composer -V
node -v
npm -v

O Laravel 13 não funciona com PHP 8.3 ou inferior.
Como rodar o projeto (passo a passo)
1. Clonar o repositório
bash
git clone <URL-DO-REPOSITORIO>
cd <PASTA-DO-PROJETO>


Entre na pasta onde está o arquivo artisan.

2. Instalar as dependências
bash
composer install
npm install

3. Configurar o ambiente

Copie o arquivo de exemplo e gere a chave da aplicação:

bash
cp .env.example .env
php artisan key:generate


No Windows (PowerShell), use copy .env.example .env.

Abra o .env e confirme estas linhas:

env
APP_NAME=Triumphus
APP_LOCALE=pt_BR
APP_URL=http://localhost:8000
DB_CONNECTION=sqlite


Opcional: para definir o e-mail e a senha do administrador, acrescente ao .env:

env
ADMIN_NAME="Administrador Triumphus"
ADMIN_EMAIL=admin@triumphus.com
ADMIN_PASSWORD=Triumphus@2026


Se não definir, o sistema usa esses mesmos valores.

4. Criar o banco de dados

O banco é um arquivo SQLite. Crie-o vazio e rode as migrations com os dados de exemplo:

bash
touch database/database.sqlite
php artisan migrate:fresh --seed


No Windows (PowerShell), use New-Item database/database.sqlite.

5. Preparar as imagens enviadas e os assets
bash
php artisan storage:link
npm run build

6. Iniciar a aplicação
bash
php artisan serve


Acesse http://localhost:8000 no navegador (porta 8000).

Para desenvolver com recarga automática dos estilos, deixe em outro terminal:

bash
npm run dev

Acessos de teste

Criados pelo migrate:fresh --seed:

Perfil	E-mail	Senha
Administrador	admin@triumphus.com	Triumphus@2026
Torcedor (somente consulta)	torcedor@triumphus.com	Torcedor@2026

O administrador entra em /admin. O torcedor entra em /minha-conta.

Quem se cadastra pelo site entra sempre como torcedor. Para promover uma conta a administrador:

bash
php artisan triumphus:make-admin email@exemplo.com

Troque as senhas padrão antes de publicar o sistema.
Rodar os testes
bash
php artisan test

Comandos úteis
Comando	O que faz
php artisan migrate:fresh --seed	Recria o banco com os dados de exemplo (apaga os dados atuais)
php artisan triumphus:make-admin email	Promove um usuário a administrador (--revoke volta a torcedor)
php artisan triumphus:limpar-orfaos	Remove partidas sem campeonato ou sem equipes
php artisan optimize:clear	Limpa os caches
Problemas comuns
"Please provide a valid cache path": crie as pastas de armazenamento: mkdir -p storage/framework/{views,cache/data,sessions} storage/logs bootstrap/cache e chmod -R 775 storage bootstrap/cache.
Página sem estilo: rode npm run build (ou npm run dev).
Imagens enviadas não aparecem: rode php artisan storage:link.
Erro de versão do PHP no composer install: atualize para o PHP 8.4 ou superior.
