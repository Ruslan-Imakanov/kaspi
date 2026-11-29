<?php
/**
 * Установка WordPress без WP-CLI: стандартный wp_install() + активация темы и плагинов.
 * Запуск: php dev/install.php /path/to/wp
 */
$wp_dir = rtrim( $argv[1] ?? __DIR__ . '/../.wp', '/' );
define( 'WP_INSTALLING', true );
$_SERVER['HTTP_HOST']   = '127.0.0.1';
$_SERVER['REQUEST_URI'] = '/';
require $wp_dir . '/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/upgrade.php';
require_once ABSPATH . 'wp-admin/includes/plugin.php';

if ( ! is_blog_installed() ) {
	wp_install( 'BIG-A', 'admin', 'admin@example.com', false, '', 'admin', 'ru_RU' );
	echo "WordPress установлен\n";
}

// Убираем демо-контент WordPress.
foreach ( [ 'hello-world' => 'post', 'sample-page' => 'page' ] as $biga_slug => $biga_type ) {
	$biga_p = get_page_by_path( $biga_slug, OBJECT, $biga_type );
	if ( $biga_p ) {
		wp_delete_post( $biga_p->ID, true );
	}
}
update_option( 'permalink_structure', '/%postname%/' );
update_option( 'timezone_string', 'Asia/Almaty' );
update_option( 'date_format', 'd.m.Y' );
update_option( 'blogdescription', 'Проектирование, строительство и ремонт под ключ' );

switch_theme( 'big-a' );
foreach ( [ 'sqlite-database-integration/load.php', 'polylang/polylang.php', 'big-a-content/big-a-content.php' ] as $plugin ) {
	if ( file_exists( WP_PLUGIN_DIR . '/' . $plugin ) && ! is_plugin_active( $plugin ) ) {
		$r = activate_plugin( $plugin, '', false, true );
		echo $plugin . ': ' . ( is_wp_error( $r ) ? $r->get_error_message() : 'активирован' ) . "\n";
	}
}
flush_rewrite_rules( true );
echo "Тема: " . get_stylesheet() . "\n";
