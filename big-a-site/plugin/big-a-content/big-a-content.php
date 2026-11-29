<?php
/**
 * Plugin Name: BIG-A — импорт контента
 * Description: Одноразовый перенос контента со старого сайта big-a.kz в новую тему: страницы, услуги, проекты с фото, рекомендательные письма, партнёры, языки (Polylang) и настройки. После импорта плагин можно отключить и удалить.
 * Version: 1.0.0
 * Requires at least: 6.4
 * Requires PHP: 7.4
 * Author: BIG-A
 * License: GPL-2.0-or-later
 *
 * @package big-a-content
 */

defined( 'ABSPATH' ) || exit;

define( 'BIGA_CONTENT_DIR', __DIR__ );

require BIGA_CONTENT_DIR . '/includes/importer.php';

add_action( 'admin_menu', function () {
	add_management_page( 'Импорт контента BIG-A', 'Импорт BIG-A', 'manage_options', 'biga-import', 'biga_content_admin_page' );
} );

function biga_content_admin_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$step = sanitize_key( $_GET['step'] ?? '' ); // phpcs:ignore WordPress.Security.NonceVerification
	echo '<div class="wrap"><h1>Импорт контента BIG-A</h1>';

	if ( isset( $_POST['biga_run'] ) && check_admin_referer( 'biga_import' ) ) {
		// Шаг 1: языки. Затем перезагрузка, чтобы Polylang применил настройки ссылок.
		$log = biga_content_import( 'languages' );
		set_transient( 'biga_import_log', $log, HOUR_IN_SECONDS );
		$url = wp_nonce_url( admin_url( 'tools.php?page=biga-import&step=content' ), 'biga_import_content' );
		echo '<p>Языки настроены, импортируем контент…</p><script>location.href=' . wp_json_encode( $url ) . '</script>';
		echo '<p><a class="button button-primary" href="' . esc_url( $url ) . '">Продолжить</a></p></div>';
		return;
	}
	if ( 'content' === $step && check_admin_referer( 'biga_import_content' ) ) {
		@set_time_limit( 0 ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
		$log = array_merge( (array) get_transient( 'biga_import_log' ), biga_content_import( 'content' ) );
		delete_transient( 'biga_import_log' );
		echo '<div class="notice notice-success"><p><strong>Импорт завершён.</strong> Откройте <a href="' . esc_url( home_url( '/' ) ) . '" target="_blank">сайт</a>. Если какие-то ссылки отдают 404 — зайдите в «Настройки → Постоянные ссылки» и нажмите «Сохранить».</p></div>';
		echo '<pre style="max-height:420px;overflow:auto;background:#fff;border:1px solid #ddd;padding:12px">' . esc_html( implode( "\n", $log ) ) . '</pre></div>';
		return;
	}

	$done = get_option( 'biga_import_map' );
	echo '<p>Импорт создаст: страницы «О компании», «Услуги», «Контакты», 11 услуг, 27 проектов портфолио с фотографиями, 5 рекомендательных писем, 16 логотипов партнёров и настройки темы.</p>';
	echo '<p>Если активен <strong>Polylang</strong>, будут созданы языки RU / KZ / EN и переводы всех материалов. Без Polylang сайт будет только на русском.</p>';
	if ( $done ) {
		echo '<p><em>Импорт уже выполнялся. Повторный запуск обновит созданные записи (тексты и фото), дубликатов не будет. Правки, сделанные вручную в этих записях, будут перезаписаны.</em></p>';
	}
	echo '<form method="post">';
	wp_nonce_field( 'biga_import' );
	submit_button( $done ? 'Импортировать заново' : 'Импортировать контент', 'primary', 'biga_run' );
	echo '</form></div>';
}
