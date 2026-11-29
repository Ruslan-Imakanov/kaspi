<?php
/**
 * Вспомогательные функции шаблонов.
 *
 * @package big-a
 */

defined( 'ABSPATH' ) || exit;

/** Страница по шаблону (с учётом языка Polylang). */
function biga_page_by_template( $template, $lang = null ) {
	static $cache = [];
	$lang = $lang ?: biga_lang();
	$key  = $template . '|' . $lang;
	if ( ! array_key_exists( $key, $cache ) ) {
		$args = [
			'post_type'        => 'page',
			'post_status'      => 'publish',
			'numberposts'      => 1,
			'meta_key'         => '_wp_page_template', // phpcs:ignore WordPress.DB.SlowDBQuery
			'meta_value'       => 'templates/' . $template . '.php', // phpcs:ignore WordPress.DB.SlowDBQuery
			'suppress_filters' => false,
		];
		if ( function_exists( 'pll_current_language' ) ) {
			$args['lang'] = $lang;
		}
		$posts         = get_posts( $args );
		$cache[ $key ] = $posts ? $posts[0] : null;
	}
	return $cache[ $key ];
}

/** Ссылка на страницу по шаблону; если страницы нет — на главную. */
function biga_page_url( $template, $lang = null ) {
	$page = biga_page_by_template( $template, $lang );
	return $page ? get_permalink( $page ) : biga_home_url( $lang );
}

/** Главная на нужном языке. */
function biga_home_url( $lang = null ) {
	if ( function_exists( 'pll_home_url' ) ) {
		return pll_home_url( $lang ?: biga_lang() );
	}
	return home_url( '/' );
}

/** Архив проектов на нужном языке. */
function biga_projects_url( $lang = null ) {
	$url  = get_post_type_archive_link( 'project' );
	$lang = $lang ?: biga_lang();
	if ( function_exists( 'PLL' ) && $lang !== biga_lang() && isset( PLL()->links_model ) ) {
		$language = PLL()->model->get_language( $lang );
		if ( $language ) {
			$url = PLL()->links_model->switch_language_in_link( $url, $language );
		}
	}
	return $url;
}

/** Перевод записи на текущий язык (Polylang), иначе сама запись. */
function biga_translate_id( $post_id ) {
	if ( $post_id && function_exists( 'pll_get_post' ) ) {
		$tr = pll_get_post( $post_id, biga_lang() );
		return $tr ?: $post_id;
	}
	return $post_id;
}

function biga_phones() {
	return biga_opt_lines( 'phones' );
}

function biga_emails() {
	return biga_opt_lines( 'emails' );
}

function biga_tel( $phone ) {
	return 'tel:' . preg_replace( '/[^\d+]/', '', $phone );
}

/** Соцсети и мессенджеры из настроек. */
function biga_socials() {
	$out = [];
	if ( $wa = preg_replace( '/\D/', '', (string) biga_opt( 'whatsapp' ) ) ) {
		$out[] = [ 'icon' => 'whatsapp', 'url' => 'https://wa.me/' . $wa, 'label' => 'WhatsApp' ];
	}
	if ( $tg = biga_opt( 'telegram' ) ) {
		$out[] = [ 'icon' => 'telegram', 'url' => $tg, 'label' => 'Telegram' ];
	}
	if ( $ig = biga_opt( 'instagram' ) ) {
		$out[] = [ 'icon' => 'instagram', 'url' => $ig, 'label' => 'Instagram' ];
	}
	return $out;
}

/** Кнопка-ссылка. Варианты: primary, ghost, light, link. */
function biga_btn( $label, $url, $variant = 'primary', $icon = 'arrow', $attrs = '' ) {
	return sprintf(
		'<a class="btn btn--%1$s" href="%2$s" %3$s><span>%4$s</span>%5$s</a>',
		esc_attr( $variant ),
		esc_url( $url ),
		$attrs,
		esc_html( $label ),
		$icon ? biga_icon( $icon, 'btn__icon' ) : ''
	);
}

/** Кнопка, открывающая форму заявки. */
function biga_lead_btn( $variant = 'primary', $label = null, $form = 'lead' ) {
	return sprintf(
		'<button type="button" class="btn btn--%1$s" data-modal-open="%2$s"><span>%3$s</span>%4$s</button>',
		esc_attr( $variant ),
		esc_attr( $form ),
		esc_html( $label ?: biga_t( 'btn_lead' ) ),
		biga_icon( 'arrow', 'btn__icon' )
	);
}

/** Заголовок секции: надзаголовок, h2, подзаголовок и ссылка справа. */
function biga_section_head( $args ) {
	$args = wp_parse_args( $args, [ 'eyebrow' => '', 'title' => '', 'text' => '', 'link' => '', 'link_label' => '', 'tag' => 'h2', 'class' => '', 'id' => '' ] );
	?>
	<header class="section-head <?php echo esc_attr( $args['class'] ); ?>">
		<div class="section-head__main">
			<?php if ( $args['eyebrow'] ) : ?>
				<p class="eyebrow" data-reveal><?php echo esc_html( $args['eyebrow'] ); ?></p>
			<?php endif; ?>
			<<?php echo tag_escape( $args['tag'] ); ?> class="section-title"<?php echo $args['id'] ? ' id="' . esc_attr( $args['id'] ) . '"' : ''; ?> data-reveal data-reveal-delay="1"><?php echo esc_html( $args['title'] ); ?></<?php echo tag_escape( $args['tag'] ); ?>>
			<?php if ( $args['text'] ) : ?>
				<p class="section-lead" data-reveal data-reveal-delay="2"><?php echo esc_html( $args['text'] ); ?></p>
			<?php endif; ?>
		</div>
		<?php if ( $args['link'] ) : ?>
			<div class="section-head__aside" data-reveal data-reveal-delay="2"><?php echo biga_btn( $args['link_label'], $args['link'], 'ghost', 'arrow' ); // phpcs:ignore ?></div>
		<?php endif; ?>
	</header>
	<?php
}

/** Изображение вложения с адаптивными размерами. */
function biga_img( $attachment_id, $size = 'large', $attrs = [] ) {
	if ( ! $attachment_id ) {
		return '';
	}
	$attrs = wp_parse_args( $attrs, [ 'loading' => 'lazy', 'decoding' => 'async' ] );
	if ( 'eager' === $attrs['loading'] ) {
		$attrs['fetchpriority'] = 'high';
	}
	return wp_get_attachment_image( $attachment_id, $size, false, $attrs );
}

/** Изображение из настроек (ID вложения) или файл темы как запасной вариант. */
function biga_opt_img( $key, $size = 'biga-wide', $fallback = '', $attrs = [] ) {
	$id = (int) biga_opt( $key );
	if ( $id && wp_attachment_is_image( $id ) ) {
		return biga_img( $id, $size, $attrs );
	}
	if ( $fallback ) {
		return sprintf( '<img src="%s" alt="" loading="%s" decoding="async">', esc_url( BIGA_URI . '/assets/img/' . $fallback ), esc_attr( $attrs['loading'] ?? 'lazy' ) );
	}
	return '';
}

/** Параметры проекта. */
function biga_project_meta( $post_id ) {
	$terms = get_the_terms( $post_id, 'project_cat' );
	return [
		'city' => get_post_meta( $post_id, '_biga_city', true ),
		'area' => get_post_meta( $post_id, '_biga_area', true ),
		'year' => get_post_meta( $post_id, '_biga_year', true ),
		'cat'  => ( $terms && ! is_wp_error( $terms ) ) ? $terms[0] : null,
	];
}

/** Короткая строка параметров: «Алматы · 3500 м² · 2023». */
function biga_project_meta_line( $post_id ) {
	$m     = biga_project_meta( $post_id );
	$parts = array_filter( [
		$m['city'],
		$m['area'] ? number_format_i18n( (float) $m['area'] ) . ' ' . biga_t( 'sqm' ) : '',
		$m['year'],
	] );
	return implode( ' · ', $parts );
}

/** Проект для карточки на первом экране. */
function biga_featured_project() {
	$id = biga_translate_id( (int) biga_opt( 'hero_project' ) );
	if ( $id && 'publish' === get_post_status( $id ) ) {
		return get_post( $id );
	}
	$posts = get_posts( [
		'post_type'        => 'project',
		'numberposts'      => 1,
		'meta_key'         => '_biga_featured', // phpcs:ignore WordPress.DB.SlowDBQuery
		'meta_value'       => '1', // phpcs:ignore WordPress.DB.SlowDBQuery
		'orderby'          => [ 'menu_order' => 'ASC', 'date' => 'DESC' ],
		'suppress_filters' => false,
	] );
	if ( ! $posts ) {
		$posts = get_posts( [ 'post_type' => 'project', 'numberposts' => 1, 'suppress_filters' => false ] );
	}
	return $posts ? $posts[0] : null;
}

/** Выборки для секций. */
function biga_get( $type, $args = [] ) {
	return get_posts( wp_parse_args( $args, [
		'post_type'        => $type,
		'numberposts'      => -1,
		'orderby'          => [ 'menu_order' => 'ASC', 'date' => 'DESC' ],
		'suppress_filters' => false,
	] ) );
}

/** Переключатель языков (только при активном Polylang и 2+ языках). */
function biga_lang_switcher( $class = '' ) {
	if ( ! function_exists( 'pll_the_languages' ) ) {
		return;
	}
	$langs = pll_the_languages( [ 'raw' => 1, 'hide_if_empty' => 0, 'hide_if_no_translation' => 0 ] );
	if ( ! is_array( $langs ) || count( $langs ) < 2 ) {
		return;
	}
	$meta = biga_supported_langs();
	printf( '<nav class="langs %s" aria-label="%s">', esc_attr( $class ), esc_attr( biga_t( 'language' ) ) );
	foreach ( $langs as $l ) {
		$short = $meta[ $l['slug'] ]['short'] ?? strtoupper( $l['slug'] );
		if ( $l['current_lang'] ) {
			printf( '<span class="langs__item is-current" aria-current="true" title="%s">%s</span>', esc_attr( $l['name'] ), esc_html( $short ) );
		} else {
			printf( '<a class="langs__item" href="%s" hreflang="%s" lang="%s" title="%s">%s</a>', esc_url( $l['url'] ), esc_attr( $l['locale'] ), esc_attr( $l['locale'] ), esc_attr( $l['name'] ), esc_html( $short ) );
		}
	}
	echo '</nav>';
}

/** Меню: из «Внешний вид → Меню», а если не назначено — собирается автоматически. */
function biga_nav( $location, $class = 'nav' ) {
	if ( has_nav_menu( $location ) ) {
		wp_nav_menu( [
			'theme_location' => $location,
			'container'      => false,
			'menu_class'     => $class,
			'depth'          => 1,
			'fallback_cb'    => false,
		] );
		return;
	}
	$items = biga_default_menu();
	echo '<ul class="' . esc_attr( $class ) . '">';
	foreach ( $items as $item ) {
		printf( '<li class="menu-item%s"><a href="%s"%s>%s</a></li>', $item['current'] ? ' current-menu-item' : '', esc_url( $item['url'] ), $item['current'] ? ' aria-current="page"' : '', esc_html( $item['label'] ) );
	}
	echo '</ul>';
}

function biga_default_menu() {
	$items = [];
	foreach ( [ 'about' => 'nav_about', 'services' => 'nav_services' ] as $tpl => $label ) {
		$page = biga_page_by_template( $tpl );
		if ( $page ) {
			$items[] = [ 'url' => get_permalink( $page ), 'label' => biga_t( $label ), 'current' => is_page( $page->ID ) || ( 'services' === $tpl && is_singular( 'service' ) ) ];
		}
	}
	$items[] = [ 'url' => biga_projects_url(), 'label' => biga_t( 'nav_projects' ), 'current' => is_post_type_archive( 'project' ) || is_singular( 'project' ) || is_tax( 'project_cat' ) ];
	$news = (int) get_option( 'page_for_posts' );
	if ( $news && wp_count_posts()->publish > 0 ) {
		$news   = biga_translate_id( $news );
		$items[] = [ 'url' => get_permalink( $news ), 'label' => biga_t( 'nav_news' ), 'current' => is_home() || is_singular( 'post' ) ];
	}
	$page = biga_page_by_template( 'contacts' );
	if ( $page ) {
		$items[] = [ 'url' => get_permalink( $page ), 'label' => biga_t( 'nav_contacts' ), 'current' => is_page( $page->ID ) ];
	}
	return $items;
}

/** Хлебные крошки (+ разметка schema.org в seo.php). */
function biga_breadcrumb_items() {
	$items = [ [ biga_t( 'nav_home' ), biga_home_url() ] ];
	if ( is_singular( 'project' ) || is_tax( 'project_cat' ) ) {
		$items[] = [ biga_t( 'nav_projects' ), biga_projects_url() ];
	} elseif ( is_singular( 'service' ) ) {
		$items[] = [ biga_t( 'nav_services' ), biga_page_url( 'services' ) ];
	} elseif ( is_singular( 'post' ) && ( $news = (int) get_option( 'page_for_posts' ) ) ) {
		$items[] = [ biga_t( 'nav_news' ), get_permalink( biga_translate_id( $news ) ) ];
	}
	if ( is_singular() ) {
		$items[] = [ get_the_title(), '' ];
	} elseif ( is_post_type_archive( 'project' ) ) {
		$items[] = [ biga_t( 'nav_projects' ), '' ];
	} elseif ( is_tax() ) {
		$items[] = [ single_term_title( '', false ), '' ];
	} elseif ( is_home() ) {
		$items[] = [ biga_t( 'nav_news' ), '' ];
	}
	return $items;
}

function biga_breadcrumbs() {
	$items = biga_breadcrumb_items();
	if ( count( $items ) < 2 ) {
		return;
	}
	echo '<nav class="crumbs" aria-label="' . esc_attr( biga_t( 'breadcrumbs' ) ) . '"><ol>';
	foreach ( $items as $i => $item ) {
		$last = $i === count( $items ) - 1;
		echo '<li>';
		if ( ! $last && $item[1] ) {
			printf( '<a href="%s">%s</a>', esc_url( $item[1] ), esc_html( $item[0] ) );
		} else {
			printf( '<span aria-current="page">%s</span>', esc_html( $item[0] ) );
		}
		echo '</li>';
	}
	echo '</ol></nav>';
}

/** Первая галерея/изображения проекта: ID вложений из блоков галереи в тексте. */
function biga_project_gallery_ids( $post ) {
	$post = get_post( $post );
	$ids  = [];
	if ( has_blocks( $post->post_content ) ) {
		foreach ( parse_blocks( $post->post_content ) as $block ) {
			if ( 'core/gallery' === $block['blockName'] ) {
				foreach ( $block['innerBlocks'] as $inner ) {
					if ( ! empty( $inner['attrs']['id'] ) ) {
						$ids[] = (int) $inner['attrs']['id'];
					}
				}
				if ( ! empty( $block['attrs']['ids'] ) ) {
					$ids = array_merge( $ids, array_map( 'intval', $block['attrs']['ids'] ) );
				}
			}
		}
	}
	return array_values( array_unique( $ids ) );
}

/** Текст записи без блоков галереи (галерея выводится отдельно). */
function biga_content_without_gallery( $post ) {
	$post = get_post( $post );
	if ( ! has_blocks( $post->post_content ) ) {
		return apply_filters( 'the_content', $post->post_content ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals
	}
	$html = '';
	foreach ( parse_blocks( $post->post_content ) as $block ) {
		if ( 'core/gallery' !== $block['blockName'] ) {
			$html .= render_block( $block );
		}
	}
	return trim( wptexturize( $html ) );
}
