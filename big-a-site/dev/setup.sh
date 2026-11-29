#!/usr/bin/env bash
# Локальный стенд WordPress (PHP + SQLite, без MySQL) для разработки темы Big-A.
# Использование:  bash dev/setup.sh            — скачать WP, плагины и установить сайт
#                 bash dev/serve.sh            — запустить сервер на http://127.0.0.1:8080
set -euo pipefail
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
WP_DIR="${WP_DIR:-$ROOT/.wp}"
CACHE="${CACHE:-$ROOT/.cache}"
PORT="${PORT:-8080}"
mkdir -p "$CACHE"

fetch() { [ -s "$CACHE/$2" ] || curl -fsSL -o "$CACHE/$2" "$1"; }
fetch https://wordpress.org/latest.tar.gz                                        wordpress.tar.gz
fetch https://downloads.wordpress.org/plugin/sqlite-database-integration.zip      sqlite.zip
fetch https://downloads.wordpress.org/plugin/polylang.zip                         polylang.zip

if [ ! -f "$WP_DIR/wp-load.php" ]; then
  mkdir -p "$WP_DIR"
  tar -xzf "$CACHE/wordpress.tar.gz" -C "$WP_DIR" --strip-components=1
fi

WPC="$WP_DIR/wp-content"
for z in sqlite polylang; do unzip -oq "$CACHE/$z.zip" -d "$WPC/plugins"; done

# Русский язык админки (необязательно)
WPV=$(php -r "include '$WP_DIR/wp-includes/version.php'; echo \$wp_version;")
mkdir -p "$WPC/languages/plugins"
fetch "https://downloads.wordpress.org/translation/core/$WPV/ru_RU.zip" "core-ru-$WPV.zip" 2>/dev/null \
  && unzip -oq "$CACHE/core-ru-$WPV.zip" -d "$WPC/languages" || echo "Перевод ядра не скачан — админка будет на английском"
PLLV=$(grep -m1 -oP "Version:\s*\K[0-9.]+" "$WPC/plugins/polylang/polylang.php")
fetch "https://downloads.wordpress.org/translation/plugin/polylang/$PLLV/ru_RU.zip" "polylang-ru-$PLLV.zip" 2>/dev/null \
  && unzip -oq "$CACHE/polylang-ru-$PLLV.zip" -d "$WPC/languages/plugins" || true

# Drop-in, который подменяет MySQL на SQLite
sed -e "s#{SQLITE_IMPLEMENTATION_FOLDER_PATH}#$WPC/plugins/sqlite-database-integration#" \
    -e "s#{SQLITE_PLUGIN}#sqlite-database-integration/load.php#g" \
    "$WPC/plugins/sqlite-database-integration/db.copy" > "$WPC/db.php"

# Тема и контент-плагин подключаются симлинками — правки в репозитории видны сразу
ln -sfn "$ROOT/theme/big-a"            "$WPC/themes/big-a"
ln -sfn "$ROOT/plugin/big-a-content"   "$WPC/plugins/big-a-content"

if [ ! -f "$WP_DIR/wp-config.php" ]; then
  SALT=$(php -r 'foreach(["AUTH_KEY","SECURE_AUTH_KEY","LOGGED_IN_KEY","NONCE_KEY","AUTH_SALT","SECURE_AUTH_SALT","LOGGED_IN_SALT","NONCE_SALT"] as $k) echo "define(\"$k\", \"".bin2hex(random_bytes(32))."\");\n";')
  cat > "$WP_DIR/wp-config.php" <<PHP
<?php
define( 'DB_NAME', 'wp' ); define( 'DB_USER', '' ); define( 'DB_PASSWORD', '' ); define( 'DB_HOST', '' );
define( 'DB_CHARSET', 'utf8mb4' ); define( 'DB_COLLATE', '' );
define( 'DB_DIR', __DIR__ . '/wp-content/database/' ); define( 'DB_FILE', '.ht.sqlite' );
$SALT
\$table_prefix = 'wp_';
define( 'WP_HOME', 'http://127.0.0.1:$PORT' ); define( 'WP_SITEURL', 'http://127.0.0.1:$PORT' );
define( 'WP_DEBUG', true ); define( 'WP_DEBUG_LOG', true ); define( 'WP_DEBUG_DISPLAY', false );
define( 'DISABLE_WP_CRON', true ); define( 'AUTOMATIC_UPDATER_DISABLED', true ); define( 'FS_METHOD', 'direct' );
define( 'WP_ENVIRONMENT_TYPE', 'local' );
if ( ! defined( 'ABSPATH' ) ) { define( 'ABSPATH', __DIR__ . '/' ); }
require_once ABSPATH . 'wp-settings.php';
PHP
fi

php "$ROOT/dev/install.php" "$WP_DIR"
echo "Готово. Запуск сервера: bash dev/serve.sh  →  http://127.0.0.1:$PORT  (админка: /wp-admin, admin / admin)"
