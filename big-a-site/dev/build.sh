#!/usr/bin/env bash
# Сборка архивов для загрузки через админку WordPress:
#   dist/big-a.zip          — тема   (Внешний вид → Темы → Добавить → Загрузить)
#   dist/big-a-content.zip  — импорт (Плагины → Добавить → Загрузить), ~19 МБ
set -euo pipefail
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
mkdir -p "$ROOT/dist"
rm -f "$ROOT/dist/big-a.zip" "$ROOT/dist/big-a-content.zip"
(cd "$ROOT/theme" && zip -qr "$ROOT/dist/big-a.zip" big-a -x '*.DS_Store')
(cd "$ROOT/plugin" && zip -qr "$ROOT/dist/big-a-content.zip" big-a-content -x '*.DS_Store')
ls -lh "$ROOT/dist"
