#!/usr/bin/env bash
# Run every static check: PHP syntax, PHPCS (WordPress Coding Standards),
# ESLint and Stylelint. Install the tools first with:
#   composer install && npm install
set -euo pipefail
cd "$(dirname "$0")/.."

status=0
step() { echo; echo "== $1"; }

step "PHP syntax"
while IFS= read -r -d '' file; do
	php -l "$file" > /dev/null || status=1
done < <(git ls-files -z -- '*.php')
[ "$status" -eq 0 ] && echo "ok"

step "PHPCS (WordPress Coding Standards)"
vendor/bin/phpcs -q && echo "ok" || status=1

step "ESLint"
npx eslint assets/js tests eslint.config.mjs && echo "ok" || status=1

step "Stylelint"
npx stylelint "assets/css/**/*.css" && echo "ok" || status=1

echo
if [ "$status" -eq 0 ]; then echo "All checks passed."; else echo "Some checks failed."; fi
exit "$status"
