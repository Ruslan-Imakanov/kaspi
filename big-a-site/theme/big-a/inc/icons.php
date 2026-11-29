<?php
/**
 * Инлайн-иконки (SVG, обводка 1.5px, наследуют currentColor).
 *
 * @package big-a
 */

defined( 'ABSPATH' ) || exit;

function biga_icon( $name, $class = '' ) {
	$p = [
		'arrow'     => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'arrow-ur'  => '<path d="M7 17 17 7M8 7h9v9"/>',
		'arrow-l'   => '<path d="M19 12H5M11 6l-6 6 6 6"/>',
		'chev-l'    => '<path d="m15 6-6 6 6 6"/>',
		'chev-r'    => '<path d="m9 6 6 6-6 6"/>',
		'chev-d'    => '<path d="m6 9 6 6 6-6"/>',
		'phone'     => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/>',
		'mail'      => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
		'pin'       => '<path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/>',
		'clock'     => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
		'menu'      => '<path d="M4 7h16M4 12h16M4 17h10"/>',
		'close'     => '<path d="M6 6l12 12M18 6 6 18"/>',
		'check'     => '<path d="m5 12.5 4.5 4.5L19 7.5"/>',
		'plus'      => '<path d="M12 5v14M5 12h14"/>',
		'expand'    => '<path d="M14 4h6v6M10 20H4v-6M20 4l-7 7M4 20l7-7"/>',
		'download'  => '<path d="M12 4v11M7 10l5 5 5-5M5 20h14"/>',
		'quote'     => '<path d="M9 7H6a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h3v1a3 3 0 0 1-3 3M20 7h-3a2 2 0 0 0-2 2v3a2 2 0 0 0 2 2h3v1a3 3 0 0 1-3 3"/>',
		'whatsapp'  => '<path d="M4 20l1.3-4A8 8 0 1 1 8 18.7z"/><path d="M9 9.5c0 3 2.5 5.5 5.5 5.5l1-1.5-2-1-1 .8a4 4 0 0 1-1.8-1.8l.8-1-1-2z"/>',
		'telegram'  => '<path d="M21 4 3 11l6 2 2 6 3-4 5 4z"/><path d="m9 13 7-5"/>',
		'instagram' => '<rect x="4" y="4" width="16" height="16" rx="5"/><circle cx="12" cy="12" r="3.5"/><circle cx="17" cy="7" r=".6" fill="currentColor"/>',
		// Преимущества
		'quality'   => '<path d="M12 3 5 6v5c0 4.5 3 8.3 7 10 4-1.7 7-5.5 7-10V6z"/><path d="m9 12 2 2 4-4"/>',
		'eye'       => '<path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/>',
		'handshake' => '<path d="m11 17 2 2a1.4 1.4 0 0 0 2-2"/><path d="m14 14 2.5 2.5a1.4 1.4 0 0 0 2-2l-3.9-3.9a3 3 0 0 0-4.2 0l-.9.9a1.4 1.4 0 1 1-2-2L10.3 7a5 5 0 0 1 6.1-.7l.6.4a3 3 0 0 0 2 .3H21v8h-2"/><path d="m21 3-1 1M3 3l1 1M3 15V7h4l1 1M3 15l5 5a1.4 1.4 0 0 0 2-2"/>',
		'license'   => '<path d="M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"/><path d="M14 3v6h6M8 13h8M8 17h5"/>',
		'speed'     => '<path d="M13 3 4 14h7l-1 7 9-11h-7z"/>',
		'price'     => '<path d="M20 12V8H6a2 2 0 0 1 0-4h12v4"/><path d="M4 6v12a2 2 0 0 0 2 2h14v-4"/><path d="M18 12a2 2 0 0 0 0 4h4v-4z"/>',
		// Услуги
		'compass'   => '<path d="M12 3v3M12 6 6 20M12 6l6 14M8 15h8"/><circle cx="12" cy="6" r="1.5"/>',
		'building'  => '<path d="M4 21V8l6-4v17M10 21V10l10 3v8M3 21h18M7 11v.01M7 14v.01M7 17v.01M14 15v.01M17 15v.01M14 18v.01M17 18v.01"/>',
		'roller'    => '<rect x="4" y="3" width="14" height="6" rx="1.5"/><path d="M18 6h2v5h-8v3M11 14h2v7h-2z"/>',
		'weld'      => '<path d="M4 20 14 10M12 8l4 4M15 5l4 4-2 2-4-4z"/><path d="M5 9l1.5-1.5M7 4.5 7.5 6M3 12.5l1.5-.5"/>',
		'pipes'     => '<path d="M3 7h7a4 4 0 0 1 4 4v10M3 11h7M14 7h7M18 7v4h3M10 21h8"/>',
		'shield'    => '<path d="M12 3 5 6v5c0 4.5 3 8.3 7 10 4-1.7 7-5.5 7-10V6z"/><circle cx="12" cy="11" r="2.5"/><path d="M12 13.5V16"/>',
		'bolt'      => '<path d="M13 3 4 14h7l-1 7 9-11h-7z"/>',
		'roof'      => '<path d="M3 12 12 4l9 8M6 10v10h12V10M10 20v-5h4v5"/>',
		'fan'       => '<circle cx="12" cy="12" r="1.8"/><path d="M12 10.2C12 6 13 3.5 15.5 4S17 9 13.6 11M13.8 12c4.2 0 6.7 1 6.2 3.5s-5 1.5-7 -1.9M12 13.8c0 4.2-1 6.7-3.5 6.2s-1.5-5 1.9-7M10.2 12C6 12 3.5 11 4 8.5s5-1.5 7 1.9"/>',
		'leaf'      => '<path d="M5 19C5 10 10 5 20 4c-1 10-6 15-15 15z"/><path d="M5 19 13 11"/>',
		'document'  => '<path d="M14 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V9z"/><path d="M14 3v6h6M9 15l2 2 4-4"/>',
	];
	if ( ! isset( $p[ $name ] ) ) {
		return '';
	}
	return '<svg class="icon ' . esc_attr( $class ) . '" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $p[ $name ] . '</svg>';
}

/** Иконки преимуществ по порядку. */
function biga_why_icon( $index ) {
	$list = [ 'quality', 'eye', 'handshake', 'license', 'speed', 'price' ];
	return $list[ $index % count( $list ) ];
}

/**
 * Логотип BIG-A: внешний SVG-спрайт (кэшируется браузером), цвета — через CSS-переменные
 * --logo-mark, --logo-text, --logo-swoosh.
 */
function biga_logo_svg( $class = 'logo__svg' ) {
	static $vb = null;
	if ( null === $vb ) {
		$file = BIGA_DIR . '/assets/img/logo-sprite.svg';
		$vb   = ( file_exists( $file ) && preg_match( '/viewBox="([^"]+)"/', (string) file_get_contents( $file ), $m ) ) ? $m[1] : '0 0 2924 1136'; // phpcs:ignore
	}
	$ver = file_exists( BIGA_DIR . '/assets/img/logo-sprite.svg' ) ? filemtime( BIGA_DIR . '/assets/img/logo-sprite.svg' ) : BIGA_VER;
	return sprintf(
		'<svg class="%1$s" viewBox="%2$s" role="img" aria-label="BIG-A"><use href="%3$s#biga-logo"></use></svg>',
		esc_attr( $class ),
		esc_attr( $vb ),
		esc_url( BIGA_URI . '/assets/img/logo-sprite.svg?v=' . $ver )
	);
}
