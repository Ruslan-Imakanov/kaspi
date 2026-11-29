#!/usr/bin/env bash
# Запуск локального сервера WordPress: http://127.0.0.1:8080
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
WP_DIR="${WP_DIR:-$ROOT/.wp}"
PORT="${PORT:-8080}"
exec php -d memory_limit=512M -d upload_max_filesize=64M -d post_max_size=64M \
  -S "127.0.0.1:$PORT" -t "$WP_DIR" "$ROOT/dev/router.php"
