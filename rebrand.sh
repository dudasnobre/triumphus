#!/usr/bin/env bash
# Troca "Campeonato Fácil" por "Triumphus" em views, config, README e lang. Rode na raiz do Laravel.
set -euo pipefail
grep -rlE "Campeonato F[aá]cil" resources config lang README.md 2>/dev/null | while read -r f; do
  sed -i -E 's/Campeonato F[aá]cil/Triumphus/g' "$f"; echo "atualizado: $f"
done
sed -i -E 's/^APP_NAME=.*/APP_NAME=Triumphus/' .env .env.example 2>/dev/null || true
cp -f public/favicon.svg public/favicon.svg 2>/dev/null || true
echo "Pronto. O DB_DATABASE=campeonato_facil NÃO precisa mudar."
echo "Confira com: grep -rniE 'campeonato f[aá]cil' . --exclude-dir=vendor --exclude-dir=node_modules --exclude-dir=.git"
