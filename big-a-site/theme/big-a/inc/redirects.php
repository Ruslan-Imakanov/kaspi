<?php
/**
 * 301-редиректы со старого сайта big-a.kz (статические .html-страницы),
 * чтобы не потерять позиции в поиске и рабочие ссылки.
 *
 * @package big-a
 */

defined( 'ABSPATH' ) || exit;

add_action( 'template_redirect', function () {
	if ( ! is_404() ) {
		return;
	}
	$path = rawurldecode( (string) wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ) ); // phpcs:ignore
	$path = '/' . trim( mb_strtolower( $path ), '/' );

	$map = [
		'/index.html'          => [ 'home', 'ru' ],
		'/index.php'           => [ 'home', 'ru' ],
		'/о-компании.html'     => [ 'about', 'ru' ],
		'/услуги.html'         => [ 'services', 'ru' ],
		'/наши-проекты.html'   => [ 'projects', 'ru' ],
		'/контакты.html'       => [ 'contacts', 'ru' ],
		'/main-eng.html'       => [ 'home', 'en' ],
		'/about-us.html'       => [ 'about', 'en' ],
		'/services.html'       => [ 'services', 'en' ],
		'/projects.html'       => [ 'projects', 'en' ],
		'/contacts.html'       => [ 'contacts', 'en' ],
		'/assets/big_a_rus.pdf'=> [ 'presentation', 'ru' ],
	];
	if ( ! isset( $map[ $path ] ) ) {
		return;
	}
	list( $target, $lang ) = $map[ $path ];
	if ( ! in_array( $lang, biga_active_langs(), true ) ) {
		$lang = 'ru';
	}
	switch ( $target ) {
		case 'home':
			$url = biga_home_url( $lang );
			break;
		case 'projects':
			$url = biga_projects_url( $lang );
			break;
		case 'presentation':
			$url = biga_opt( 'presentation' ) ?: biga_home_url( $lang );
			break;
		default:
			$url = biga_page_url( $target, $lang );
	}
	wp_safe_redirect( $url, 301, 'BIG-A' );
	exit;
}, 1 );
