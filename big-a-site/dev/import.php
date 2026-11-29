<?php
/**
 * Импорт контента на локальном стенде без WP-CLI.
 * Запуск: php dev/import.php /path/to/wp languages   (затем)   php dev/import.php /path/to/wp content
 */
$wp_dir = rtrim( $argv[1] ?? __DIR__ . '/../.wp', '/' );
$step   = $argv[2] ?? 'content';
define( 'WP_ADMIN', true ); // Polylang в режиме админки (нужен для создания языков).
$_SERVER['HTTP_HOST']   = '127.0.0.1';
$_SERVER['REQUEST_URI'] = '/wp-admin/';
require $wp_dir . '/wp-load.php';
wp_set_current_user( 1 );
if ( ! function_exists( 'biga_content_import' ) ) {
	fwrite( STDERR, "Плагин big-a-content не активен\n" );
	exit( 1 );
}
@set_time_limit( 0 );
echo implode( "\n", biga_content_import( $step ) ), "\n";
