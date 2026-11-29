<?php
/**
 * BIG-A — функции темы.
 *
 * @package big-a
 */

defined( 'ABSPATH' ) || exit;

define( 'BIGA_VER', '1.0.0' );
define( 'BIGA_DIR', get_template_directory() );
define( 'BIGA_URI', get_template_directory_uri() );
define( 'BIGA_FOUNDED', 2007 );

foreach ( [ 'i18n', 'options', 'setup', 'cpt', 'icons', 'template-tags', 'form', 'seo', 'redirects' ] as $biga_module ) {
	require BIGA_DIR . '/inc/' . $biga_module . '.php';
}
