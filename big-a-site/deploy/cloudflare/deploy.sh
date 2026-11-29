#!/usr/bin/env bash
# Превью сайта для клиента на Cloudflare Workers + KV (статическая копия локального стенда).
# Нужно: запущенный стенд (bash dev/serve.sh), переменные CLOUDFLARE_API_TOKEN, CLOUDFLARE_ACCOUNT_ID, KV_NAMESPACE_ID.
# Pages не используется: загрузка файлов в Pages требует отдельный JWT, а Workers + KV работают с обычным API-токеном.
# Бесплатный план KV — 1000 записей в сутки; полная выгрузка ≈ 570 записей.
set -euo pipefail
HERE="$(cd "$(dirname "$0")" && pwd)"
OUT="$(mktemp -d)"
: "${CLOUDFLARE_ACCOUNT_ID:?}" "${KV_NAMESPACE_ID:?}" "${CLOUDFLARE_API_TOKEN:?}"
python3 "$HERE/export_static.py" "$OUT/public"
python3 "$HERE/build_kv.py" "$OUT/public" "$OUT/kv"
API="https://api.cloudflare.com/client/v4/accounts/$CLOUDFLARE_ACCOUNT_ID/storage/kv/namespaces/$KV_NAMESPACE_ID/bulk"
for f in "$OUT"/kv/chunk-*.json; do
  curl -fsS -X PUT "$API" -H "Authorization: Bearer $CLOUDFLARE_API_TOKEN" -H "Content-Type: application/json" --data-binary @"$f" >/dev/null
  echo "KV: $(basename "$f") загружен"
done
sed "s/__KV_NAMESPACE_ID__/$KV_NAMESPACE_ID/" "$HERE/wrangler.toml.tpl" > "$OUT/wrangler.toml"
cp "$HERE/worker.js" "$OUT/worker.js"
(cd "$OUT" && npx --yes wrangler@4 deploy)
