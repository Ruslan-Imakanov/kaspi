<?php
/**
 * SEO: title и description, Open Graph, микроразметка schema.org (организация, хлебные крошки).
 * Если установлен Yoast SEO или Rank Math — тема не дублирует их метатеги.
 *
 * @package big-a
 */

defined( 'ABSPATH' ) || exit;

function biga_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' ) || class_exists( 'RankMath' ) || defined( 'AIOSEO_VERSION' );
}

/** Title главной из настроек. */
add_filter( 'pre_get_document_title', function ( $title ) {
	if ( ! biga_seo_plugin_active() && is_front_page() && biga_opt( 'seo_title' ) ) {
		return biga_opt( 'seo_title' );
	}
	return $title;
} );
add_filter( 'document_title_separator', function () {
	return '—';
} );

/** Описание текущей страницы. */
function biga_meta_description() {
	if ( is_front_page() ) {
		return biga_opt( 'seo_desc' );
	}
	if ( is_singular() ) {
		$post = get_queried_object();
		$text = has_excerpt( $post ) ? $post->post_excerpt : wp_strip_all_tags( strip_shortcodes( $post->post_content ) );
		if ( is_singular( 'project' ) && ! trim( $text ) ) {
			$line = biga_project_meta_line( $post->ID );
			$text = get_the_title( $post ) . ( $line ? ' — ' . $line : '' ) . '. ' . biga_opt( 'seo_desc' );
		}
		return wp_trim_words( trim( preg_replace( '/\s+/u', ' ', $text ) ), 30, '…' );
	}
	if ( is_post_type_archive( 'project' ) || is_tax( 'project_cat' ) ) {
		return biga_t( 'projects_text' );
	}
	return biga_opt( 'seo_desc' );
}

/** Изображение для соцсетей. */
function biga_share_image() {
	if ( is_singular() && has_post_thumbnail() ) {
		return get_the_post_thumbnail_url( null, 'biga-wide' );
	}
	$id = (int) biga_opt( 'hero_image' );
	if ( $id ) {
		return wp_get_attachment_image_url( $id, 'biga-wide' );
	}
	return BIGA_URI . '/assets/img/og-default.jpg';
}

add_action( 'wp_head', function () {
	if ( biga_seo_plugin_active() ) {
		return;
	}
	$desc  = biga_meta_description();
	$title = wp_get_document_title();
	$url   = is_singular() ? get_permalink() : ( is_front_page() ? biga_home_url() : '' );
	$image = biga_share_image();
	$loc   = biga_supported_langs()[ biga_lang() ]['locale'];
	if ( $desc ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( $desc ) );
	}
	printf( '<meta property="og:type" content="%s">' . "\n", is_singular( 'post' ) ? 'article' : 'website' );
	printf( '<meta property="og:site_name" content="%s">' . "\n", esc_attr( get_bloginfo( 'name' ) ) );
	printf( '<meta property="og:title" content="%s">' . "\n", esc_attr( $title ) );
	if ( $desc ) {
		printf( '<meta property="og:description" content="%s">' . "\n", esc_attr( $desc ) );
	}
	if ( $url ) {
		printf( '<meta property="og:url" content="%s">' . "\n", esc_url( $url ) );
	}
	printf( '<meta property="og:locale" content="%s">' . "\n", esc_attr( 'kk' === $loc ? 'kk_KZ' : $loc ) );
	if ( $image ) {
		printf( '<meta property="og:image" content="%s">' . "\n", esc_url( $image ) );
		echo '<meta name="twitter:card" content="summary_large_image">' . "\n";
	}
}, 5 );

/** Микроразметка: строительная компания + хлебные крошки. */
add_action( 'wp_footer', function () {
	$graph = [];
	if ( is_front_page() || is_page_template( 'templates/contacts.php' ) || is_page_template( 'templates/about.php' ) ) {
		$phones  = biga_phones();
		$emails  = biga_emails();
		$org     = [
			'@type'        => 'GeneralContractor',
			'@id'          => home_url( '/#organization' ),
			'name'         => 'BIG-A',
			'alternateName'=> 'Строительная компания BIG-A',
			'url'          => home_url( '/' ),
			'logo'         => BIGA_URI . '/assets/img/logo-color.svg',
			'image'        => biga_share_image(),
			'description'  => biga_opt( 'seo_desc' ),
			'foundingDate' => (string) BIGA_FOUNDED,
			'telephone'    => $phones[0] ?? '',
			'email'        => $emails[0] ?? '',
			'areaServed'   => [ '@type' => 'Country', 'name' => 'Kazakhstan' ],
			'address'      => [
				'@type'           => 'PostalAddress',
				'streetAddress'   => biga_opt( 'address', 'ru' ),
				'addressLocality' => 'Алматы',
				'addressCountry'  => 'KZ',
			],
		];
		$same = wp_list_pluck( biga_socials(), 'url' );
		if ( $same ) {
			$org['sameAs'] = $same;
		}
		$graph[] = $org;
	}
	if ( ! is_front_page() ) {
		$list = [];
		foreach ( biga_breadcrumb_items() as $i => $item ) {
			$list[] = array_filter( [
				'@type'    => 'ListItem',
				'position' => $i + 1,
				'name'     => $item[0],
				'item'     => $item[1] ?: ( is_singular() ? get_permalink() : null ),
			] );
		}
		if ( count( $list ) > 1 ) {
			$graph[] = [ '@type' => 'BreadcrumbList', 'itemListElement' => $list ];
		}
	}
	if ( $graph ) {
		echo '<script type="application/ld+json">' . wp_json_encode( [ '@context' => 'https://schema.org', '@graph' => $graph ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) . '</script>' . "\n";
	}
} );

/** Служебные типы записей не попадают в карту сайта. */
add_filter( 'wp_sitemaps_post_types', function ( $types ) {
	unset( $types['lead'], $types['review'], $types['partner'] );
	return $types;
} );
