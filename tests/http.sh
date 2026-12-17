#!/usr/bin/env bash
set -euo pipefail
base="${1:-http://127.0.0.1:8000}"
tmp="$(mktemp)"
trap 'rm -f "$tmp"' EXIT
[[ $(curl -sS -o "$tmp" -w '%{http_code}' "$base/") == 200 ]]
grep -q 'Каталог автоматики' "$tmp"
[[ $(curl -sS -o "$tmp" -w '%{http_code}' "$base/api.php?category=sensor&in_stock=1") == 200 ]]
php -r '$x=json_decode(file_get_contents($argv[1]),true,512,JSON_THROW_ON_ERROR); exit($x["total"]===2 && array_column($x["items"],"id")===[101,107]?0:1);' "$tmp"
[[ $(curl -sS -o "$tmp" -w '%{http_code}' "$base/api.php?page=0") == 400 ]]
[[ $(curl -sS -o "$tmp" -w '%{http_code}' -X POST "$base/api.php") == 405 ]]
echo '4 HTTP checks passed'
