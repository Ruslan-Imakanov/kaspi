<?php
/**
 * Базовая настройка темы: поддержка функций WP, меню, размеры изображений, подключение ассетов.
 *
 * @package big-a
 */

defined( 'ABSPATH' ) || exit;

add_action( 'after_setup_theme', function () {
	load_theme_textdomain( 'big-a', BIGA_DIR . '/languages' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'html5', [ 'search-form', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ] );
	add_theme_support( 'editor-styles' );
	add_post_type_support( 'page', 'excerpt' );
	add_editor_style( 'assets/css/editor.css' );

	register_nav_menus( [
		'primary' => 'Главное меню',
		'footer'  => 'Меню в подвале',
	] );

	add_image_size( 'biga-card', 900, 675, true );
	add_image_size( 'biga-wide', 1600, 900, true );
	add_image_size( 'biga-hero', 2200, 1240, true );
	add_image_size( 'biga-logo', 320, 160, false );
} );

/** Ширина контента для встраиваемых медиа. */
add_action( 'after_setup_theme', function () {
	$GLOBALS['content_width'] = 880;
}, 0 );

/** Стили и скрипты. Версия = время изменения файла, чтобы браузер не держал старый кэш. */
add_action( 'wp_enqueue_scripts', function () {
	$css = BIGA_DIR . '/assets/css/main.css';
	$js  = BIGA_DIR . '/assets/js/main.js';
	wp_enqueue_style( 'biga-main', BIGA_URI . '/assets/css/main.css', [], file_exists( $css ) ? filemtime( $css ) : BIGA_VER );
	wp_enqueue_script( 'biga-main', BIGA_URI . '/assets/js/main.js', [], file_exists( $js ) ? filemtime( $js ) : BIGA_VER, [ 'in_footer' => true, 'strategy' => 'defer' ] );
	wp_localize_script( 'biga-main', 'BIGA', [
		'ajax' => admin_url( 'admin-ajax.php' ),
		'i18n' => [
			'sending' => biga_t( 'f_sending' ),
			'success' => biga_t( 'f_success' ),
			'error'   => biga_t( 'f_error' ),
			'name'    => biga_t( 'f_err_name' ),
			'phone'   => biga_t( 'f_err_phone' ),
			'consent' => biga_t( 'f_err_consent' ),
			'close'   => biga_t( 'close' ),
			'prev'    => biga_t( 'prev' ),
			'next'    => biga_t( 'next' ),
		],
	] );

	// Блочные стили нужны только там, где выводится контент из редактора.
	if ( is_front_page() || is_post_type_archive( 'project' ) || is_tax( 'project_cat' ) ) {
		wp_dequeue_style( 'wp-block-library' );
		wp_dequeue_style( 'global-styles' );
	}
	wp_dequeue_style( 'classic-theme-styles' );
}, 20 );

/**
 * Класс .js ставится сразу (без мигания анимаций появления).
 * Если основной скрипт не загрузился за 4 секунды — контент показывается без анимаций.
 */
add_action( 'wp_head', function () {
	echo "<script>document.documentElement.classList.add('js');setTimeout(function(){if(!window.BIGA_READY)document.documentElement.classList.remove('js')},4000);</script>\n";
}, 0 );

/** Предзагрузка основных шрифтов (кириллица + латиница). */
add_action( 'wp_head', function () {
	foreach ( [ 'cyrillic', 'latin' ] as $subset ) {
		printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( BIGA_URI . '/assets/fonts/onest-' . $subset . '.woff2' ) );
	}
	echo '<meta name="theme-color" content="#0b0d10">' . "\n";
}, 1 );

/** Иконки сайта, если в «Свойствах сайта» не задана своя. */
add_action( 'wp_head', function () {
	if ( has_site_icon() ) {
		return;
	}
	printf( '<link rel="icon" href="%s" type="image/svg+xml">' . "\n", esc_url( BIGA_URI . '/assets/img/favicon.svg' ) );
	printf( '<link rel="apple-touch-icon" href="%s">' . "\n", esc_url( BIGA_URI . '/assets/img/apple-touch-icon.png' ) );
}, 2 );

/** Убираем лишнее из <head>. */
remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
remove_action( 'wp_print_styles', 'print_emoji_styles' );
remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
remove_action( 'admin_print_styles', 'print_emoji_styles' );
remove_action( 'wp_head', 'wp_generator' );
remove_action( 'wp_head', 'wlwmanifest_link' );
remove_action( 'wp_head', 'rsd_link' );
remove_action( 'wp_head', 'wp_shortlink_wp_head' );
add_filter( 'emoji_svg_url', '__return_false' );

/** Короткие анонсы. */
add_filter( 'excerpt_length', function () {
	return 24;
} );
add_filter( 'excerpt_more', function () {
	return '…';
} );

/** Классы body: язык и «тёмная» шапка поверх первого экрана. */
add_filter( 'body_class', function ( $classes ) {
	$classes[] = 'lang-' . biga_lang();
	if ( is_front_page() || is_singular( [ 'project', 'service' ] ) || biga_has_page_hero() ) {
		$classes[] = 'has-hero';
	}
	return $classes;
} );

/** Страницы с крупной обложкой (шапка поверх изображения). */
function biga_has_page_hero() {
	return is_page() && has_post_thumbnail();
}

/** Polylang: переводим проекты, услуги и категории проектов. */
add_filter( 'pll_get_post_types', function ( $types, $is_settings ) {
	if ( ! $is_settings ) {
		$types['project'] = 'project';
		$types['service'] = 'service';
	}
	return $types;
}, 10, 2 );
add_filter( 'pll_get_taxonomies', function ( $taxonomies, $is_settings ) {
	if ( ! $is_settings ) {
		$taxonomies['project_cat'] = 'project_cat';
	}
	return $taxonomies;
}, 10, 2 );

/** На архиве проектов показываем все проекты сразу (фильтр работает на клиенте). */
add_action( 'pre_get_posts', function ( WP_Query $q ) {
	if ( is_admin() || ! $q->is_main_query() ) {
		return;
	}
	if ( $q->is_post_type_archive( 'project' ) || $q->is_tax( 'project_cat' ) ) {
		$q->set( 'posts_per_page', 120 );
		$q->set( 'orderby', [ 'menu_order' => 'ASC', 'date' => 'DESC' ] );
	}
} );

/** Галереи из редактора открываются в лайтбоксе: ссылка на оригинал по умолчанию. */
add_filter( 'render_block_core/gallery', function ( $html ) {
	return str_replace( '<figure class="wp-block-gallery', '<figure data-lightbox-group class="wp-block-gallery', $html );
} );
