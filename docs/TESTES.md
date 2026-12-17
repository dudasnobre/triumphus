# Testes de segurança e responsividade

## Automáticos
`php tests/standalone/standings_check.php` (só PHP) confere a pontuação. `php artisan test` cobre: acesso ao /admin (visitante e usuário), cadastro sem escalonamento para admin, rascunho oculto, voto único, vôlei 3–2/3–0 e futsal empate.

## Segurança (marque ao validar)
- [ ] `APP_DEBUG=false` e `APP_ENV=production` em produção; `APP_KEY` definido
- [ ] Senha do admin trocada; HTTPS ativo; `SESSION_SECURE_COOKIE=true`
- [ ] Login com limite de tentativas (Breeze já inclui) e votos com `throttle`
- [ ] Nenhum `role` em `$fillable`; formulários com `@csrf`
- [ ] Upload: validar `image|mimes:jpg,png,webp|max:2048`, nome aleatório, disco `public`
- [ ] Usuário comum recebe 403 em todas as rotas `/admin/*` (teste cada uma)
- [ ] Rascunhos não aparecem em listas, QR ou gráfico para público
- [ ] `composer audit` e `npm audit` sem falhas críticas
- [ ] Backup do MySQL agendado

## Responsividade em aparelhos reais
Testar em: iPhone (Safari, ~390px), Android médio (Chrome, ~360px), tablet (~768px), notebook (~1366px).
- [ ] Sem rolagem horizontal na página (tabelas rolam dentro do próprio quadro)
- [ ] Botões e links com área de toque mínima de 44px
- [ ] Placar e escudos legíveis em tela pequena
- [ ] Formulários usáveis com teclado aberto
- [ ] Contraste do verde-limão sobre preto; foco visível no teclado
- [ ] QR Code escaneável a ~30 cm e impresso em A5
- [ ] Gráfico legível em 360px
