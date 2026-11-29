<?php
/**
 * Импорт контента BIG-A.
 *
 * @package big-a-content
 */

defined( 'ABSPATH' ) || exit;

/**
 * Запуск импорта.
 *
 * @param string $step languages — языки Polylang и их настройки; content — весь контент.
 * @return string[] Журнал.
 */
function biga_content_import( $step = 'content' ) {
	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/media.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';
	$importer = new BigA_Content_Importer( require BIGA_CONTENT_DIR . '/content.php' );
	return 'languages' === $step ? $importer->languages() : $importer->content();
}

class BigA_Content_Importer {

	/** @var array */
	private $d;
	/** @var array */
	private $map;
	/** @var string[] */
	private $log = [];
	/** @var bool */
	private $pll;

	public function __construct( array $data ) {
		$this->d   = $data;
		$this->map = (array) get_option( 'biga_import_map', [] );
		$this->pll = function_exists( 'PLL' ) && function_exists( 'pll_set_post_language' ) && isset( PLL()->model );
	}

	private function log( $msg ) {
		$this->log[] = $msg;
	}

	private function langs() {
		if ( ! $this->pll ) {
			return [ 'ru' ];
		}
		$existing = (array) pll_languages_list( [ 'fields' => 'slug' ] );
		return array_values( array_intersect( array_keys( $this->d['langs'] ), $existing ) ) ?: [ 'ru' ];
	}

	/* ---------- Шаг 1: языки ---------- */

	public function languages() {
		if ( ! $this->pll ) {
			$this->log( 'Polylang не активен — сайт будет только на русском.' );
			return $this->log;
		}
		$model    = PLL()->model;
		$existing = (array) pll_languages_list( [ 'fields' => 'slug' ] );
		foreach ( $this->d['langs'] as $slug => $l ) {
			if ( in_array( $slug, $existing, true ) ) {
				continue;
			}
			$args = [ 'name' => $l['name'], 'slug' => $slug, 'locale' => $l['locale'], 'rtl' => false, 'term_group' => $l['order'], 'flag' => $l['flag'] ];
			$res  = isset( $model->languages ) && method_exists( $model->languages, 'add' ) ? $model->languages->add( $args ) : $model->add_language( $args );
			$this->log( is_wp_error( $res ) ? 'Язык ' . $slug . ': ' . $res->get_error_message() : 'Язык добавлен: ' . $l['name'] );
		}
		$opts = PLL()->options;
		foreach ( [ 'default_lang' => 'ru', 'hide_default' => true, 'force_lang' => 1, 'rewrite' => true, 'browser' => false, 'media_support' => false, 'redirect_lang' => true ] as $k => $v ) {
			$r = method_exists( $opts, 'set' ) ? $opts->set( $k, $v ) : null;
			if ( is_wp_error( $r ) && $r->has_errors() ) {
				$this->log( 'Polylang ' . $k . ': ' . $r->get_error_message() );
			}
		}
		if ( method_exists( $opts, 'save' ) ) {
			$opts->save();
		}
		// Существующие материалы без языка — в русский.
		if ( method_exists( $model, 'set_language_in_mass' ) ) {
			$model->set_language_in_mass( 'ru' );
		}
		$this->log( 'Polylang: RU по умолчанию без префикса, KZ — /kz/, EN — /en/.' );
		return $this->log;
	}

	/* ---------- Шаг 2: контент ---------- */

	public function content() {
		$langs = $this->langs();
		$this->log( 'Языки: ' . implode( ', ', $langs ) );
		$cats     = $this->terms( $langs );
		$pages    = $this->pages( $langs );
		$this->services( $langs );
		$projects = $this->projects( $langs, $cats );
		$this->reviews();
		$this->partners();
		$this->settings( $pages, $projects );
		update_option( 'biga_import_map', $this->map, false );
		flush_rewrite_rules( true );
		$this->log( 'Готово.' );
		return $this->log;
	}

	/** Загрузка файла из папки media плагина в медиабиблиотеку (один раз). */
	private function media( $rel, $title = '', $alt = '' ) {
		if ( ! $rel ) {
			return 0;
		}
		$key = 'media:' . $rel;
		if ( ! empty( $this->map[ $key ] ) && get_post( $this->map[ $key ] ) ) {
			return (int) $this->map[ $key ];
		}
		$src = BIGA_CONTENT_DIR . '/media/' . $rel;
		if ( ! file_exists( $src ) ) {
			$this->log( 'Нет файла: ' . $rel );
			return 0;
		}
		$tmp = wp_tempnam( basename( $src ) );
		copy( $src, $tmp );
		$name = sanitize_file_name( 'big-a-' . str_replace( '/', '-', $rel ) );
		$id   = media_handle_sideload( [ 'name' => $name, 'tmp_name' => $tmp ], 0, $title ?: null );
		if ( is_wp_error( $id ) ) {
			@unlink( $tmp ); // phpcs:ignore
			$this->log( 'Ошибка загрузки ' . $rel . ': ' . $id->get_error_message() );
			return 0;
		}
		if ( $alt ) {
			update_post_meta( $id, '_wp_attachment_image_alt', $alt );
		}
		$this->map[ $key ] = $id;
		return (int) $id;
	}

	/** Создание или обновление записи по ключу. */
	private function upsert( $key, array $post, array $meta = [] ) {
		$id = (int) ( $this->map[ $key ] ?? 0 );
		if ( $id && get_post( $id ) ) {
			$post['ID'] = $id;
			wp_update_post( wp_slash( $post ) );
		} else {
			$id = wp_insert_post( wp_slash( $post + [ 'post_status' => 'publish', 'comment_status' => 'closed', 'ping_status' => 'closed' ] ), true );
			if ( is_wp_error( $id ) ) {
				$this->log( 'Ошибка ' . $key . ': ' . $id->get_error_message() );
				return 0;
			}
			$this->map[ $key ] = $id;
		}
		foreach ( $meta as $k => $v ) {
			update_post_meta( $id, $k, $v );
		}
		return (int) $id;
	}

	private function set_lang( $id, $lang ) {
		if ( $this->pll && $id ) {
			pll_set_post_language( $id, $lang );
		}
	}

	private function link( array $ids ) {
		$ids = array_filter( $ids );
		if ( $this->pll && count( $ids ) > 1 ) {
			pll_save_post_translations( $ids );
		}
	}

	/** Блоки редактора из простого описания. */
	private function blocks( array $blocks ) {
		$out = '';
		foreach ( $blocks as $b ) {
			if ( isset( $b['p'] ) ) {
				$out .= "<!-- wp:paragraph -->\n<p>" . esc_html( $b['p'] ) . "</p>\n<!-- /wp:paragraph -->\n\n";
			} elseif ( isset( $b['h2'] ) ) {
				$out .= "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">" . esc_html( $b['h2'] ) . "</h2>\n<!-- /wp:heading -->\n\n";
			} elseif ( isset( $b['ul'] ) ) {
				$items = '';
				foreach ( $b['ul'] as $li ) {
					$items .= "<!-- wp:list-item -->\n<li>" . esc_html( $li ) . "</li>\n<!-- /wp:list-item -->\n";
				}
				$out .= "<!-- wp:list -->\n<ul class=\"wp-block-list\">\n" . $items . "</ul>\n<!-- /wp:list -->\n\n";
			}
		}
		return trim( $out );
	}

	/** Блок «Галерея» со ссылками на оригиналы. */
	private function gallery( array $ids ) {
		if ( ! $ids ) {
			return '';
		}
		$inner = '';
		foreach ( $ids as $id ) {
			$full   = wp_get_attachment_image_url( $id, 'full' );
			$large  = wp_get_attachment_image_url( $id, 'large' );
			$alt    = esc_attr( get_post_meta( $id, '_wp_attachment_image_alt', true ) );
			$inner .= '<!-- wp:image {"id":' . $id . ',"sizeSlug":"large","linkDestination":"media"} -->' . "\n"
				. '<figure class="wp-block-image size-large"><a href="' . esc_url( $full ) . '"><img src="' . esc_url( $large ) . '" alt="' . $alt . '" class="wp-image-' . $id . '"/></a></figure>' . "\n"
				. "<!-- /wp:image -->\n";
		}
		return '<!-- wp:gallery {"linkTo":"media","sizeSlug":"large"} -->' . "\n"
			. '<figure class="wp-block-gallery has-nested-images columns-default is-cropped">' . "\n" . $inner . "</figure>\n<!-- /wp:gallery -->";
	}

	/** Типы объектов (категории проектов). */
	private function terms( array $langs ) {
		$result = [];
		foreach ( $this->d['cats'] as $key => $names ) {
			$ids = [];
			foreach ( $langs as $lang ) {
				list( $name, $slug ) = $names[ $lang ];
				$term = get_term_by( 'slug', $slug, 'project_cat' );
				if ( $term ) {
					wp_update_term( $term->term_id, 'project_cat', [ 'name' => $name ] );
					$tid = $term->term_id;
				} else {
					$res = wp_insert_term( $name, 'project_cat', [ 'slug' => $slug ] );
					if ( is_wp_error( $res ) ) {
						$this->log( 'Категория ' . $slug . ': ' . $res->get_error_message() );
						continue;
					}
					$tid = $res['term_id'];
				}
				if ( $this->pll ) {
					pll_set_term_language( $tid, $lang );
				}
				$ids[ $lang ] = $tid;
			}
			if ( $this->pll && count( $ids ) > 1 ) {
				pll_save_term_translations( $ids );
			}
			$result[ $key ] = $ids;
		}
		$this->log( 'Типы объектов: ' . count( $result ) );
		return $result;
	}

	/** Страницы. */
	private function pages( array $langs ) {
		$result = [];
		foreach ( $this->d['pages'] as $key => $page ) {
			$ids = [];
			foreach ( $langs as $lang ) {
				$p    = $page[ $lang ];
				$id   = $this->upsert( "page:{$key}:{$lang}", [
					'post_type'    => 'page',
					'post_title'   => $p['title'],
					'post_name'    => $p['slug'],
					'post_excerpt' => $p['excerpt'] ?? '',
					'post_content' => isset( $p['blocks'] ) ? $this->blocks( $p['blocks'] ) : '',
				], $page['template'] ? [ '_wp_page_template' => 'templates/' . $page['template'] . '.php' ] : [] );
				$this->set_lang( $id, $lang );
				$ids[ $lang ] = $id;
			}
			$this->link( $ids );
			$result[ $key ] = $ids;
		}
		$this->log( 'Страницы: ' . count( $result ) );
		return $result;
	}

	/** Услуги. */
	private function services( array $langs ) {
		foreach ( $this->d['services'] as $order => $s ) {
			$img = $this->media( $s['image'], $s['ru']['title'], $s['ru']['title'] );
			$ids = [];
			foreach ( $langs as $lang ) {
				$p  = $s[ $lang ];
				$id = $this->upsert( "service:{$s['key']}:{$lang}", [
					'post_type'    => 'service',
					'post_title'   => $p['title'],
					'post_name'    => $p['slug'],
					'post_excerpt' => $p['excerpt'],
					'post_content' => $this->blocks( $p['blocks'] ),
					'menu_order'   => $order + 1,
				], [ '_biga_icon' => $s['icon'] ] );
				if ( $img ) {
					set_post_thumbnail( $id, $img );
				}
				$this->set_lang( $id, $lang );
				$ids[ $lang ] = $id;
			}
			$this->link( $ids );
		}
		$this->log( 'Услуги: ' . count( $this->d['services'] ) );
	}

	/** Проекты портфолио с галереями. */
	private function projects( array $langs, array $cats ) {
		$manifest = json_decode( (string) file_get_contents( BIGA_CONTENT_DIR . '/media/projects.json' ), true ); // phpcs:ignore
		$idx      = [ 'ru' => 0, 'kz' => 1, 'en' => 2 ];
		$result   = [];
		$base     = time() - 3600;
		foreach ( $this->d['projects'] as $order => $p ) {
			$files = $manifest[ $p['slug'] ] ?? [];
			$imgs  = [];
			foreach ( $files as $i => $rel ) {
				$imgs[] = $this->media( $rel, $p['titles'][0] . ' — ' . ( $i + 1 ), $p['titles'][0] );
			}
			$imgs = array_values( array_filter( $imgs ) );
			if ( ! $imgs ) {
				$this->log( 'Проект без фото пропущен: ' . $p['slug'] );
				continue;
			}
			$ids = [];
			foreach ( $langs as $lang ) {
				$title = $p['titles'][ $idx[ $lang ] ];
				$slug  = $p['slugs'][ $idx[ $lang ] ] ?? [
					'ru' => $p['slug'],
					'kz' => $p['slug'] . '-kz',
					'en' => sanitize_title( $title ),
				][ $lang ];
				$id = $this->upsert( "project:{$p['slug']}:{$lang}", [
					'post_type'    => 'project',
					'post_title'   => $title,
					'post_name'    => $slug,
					'post_content' => $this->gallery( $imgs ),
					'menu_order'   => $order + 1,
					// Даты по убыванию, чтобы «предыдущий/следующий проект» шли в порядке портфолио.
					'post_date'    => wp_date( 'Y-m-d H:i:s', $base - $order * 60 ),
				], [
					'_biga_city'     => $p['city'][ $lang ] ?? '',
					'_biga_area'     => $p['area'],
					'_biga_year'     => $p['year'],
					'_biga_featured' => $p['featured'] ? '1' : '',
				] );
				set_post_thumbnail( $id, $imgs[0] );
				$term = $cats[ $p['cat'] ][ $lang ] ?? 0;
				if ( $term ) {
					wp_set_object_terms( $id, [ (int) $term ], 'project_cat' );
				}
				$this->set_lang( $id, $lang );
				$ids[ $lang ] = $id;
			}
			$this->link( $ids );
			$result[ $p['slug'] ] = $ids;
		}
		$this->log( 'Проекты: ' . count( $result ) );
		return $result;
	}

	/** Рекомендательные письма. */
	private function reviews() {
		foreach ( $this->d['reviews'] as $order => $r ) {
			$img = $this->media( $r['image'], 'Рекомендательное письмо: ' . $r['title'], 'Рекомендательное письмо — ' . $r['title'] );
			$id  = $this->upsert( 'review:' . $r['key'], [ 'post_type' => 'review', 'post_title' => $r['title'], 'menu_order' => $order + 1 ] );
			if ( $img ) {
				set_post_thumbnail( $id, $img );
			}
		}
		$this->log( 'Письма: ' . count( $this->d['reviews'] ) );
	}

	/** Партнёры. */
	private function partners() {
		$order = 0;
		foreach ( $this->d['partners'] as $key => $title ) {
			$img = $this->media( 'partners/' . $key . '.png', $title, $title );
			$id  = $this->upsert( 'partner:' . $key, [ 'post_type' => 'partner', 'post_title' => $title, 'menu_order' => ++$order ] );
			if ( $img ) {
				set_post_thumbnail( $id, $img );
			}
		}
		$this->log( 'Партнёры: ' . count( $this->d['partners'] ) );
	}

	/** Главная страница, изображения и ссылки в настройках темы. */
	private function settings( array $pages, array $projects ) {
		$s = $this->d['site'];
		set_theme_mod( 'hero_image', $this->media( $s['hero'], 'BIG-A — первый экран' ) );
		set_theme_mod( 'cta_image', $this->media( $s['cta'], 'BIG-A — заявка' ) );
		set_theme_mod( 'about_image', $this->media( $s['about'], 'BIG-A — о компании', 'Строительство объекта BIG-A' ) );
		$pdf = $this->media( $s['presentation'], 'Презентация BIG-A (2017)' );
		if ( $pdf ) {
			set_theme_mod( 'presentation', wp_get_attachment_url( $pdf ) );
		}
		if ( ! empty( $projects[ $s['hero_project'] ]['ru'] ) ) {
			set_theme_mod( 'hero_project', $projects[ $s['hero_project'] ]['ru'] );
		}
		if ( ! empty( $pages['home']['ru'] ) ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $pages['home']['ru'] );
			update_option( 'page_for_posts', 0 );
		}
		update_option( 'blogname', 'BIG-A' );
		// Polylang кэширует переводы главной страницы в списке языков.
		if ( $this->pll && method_exists( PLL()->model, 'clean_languages_cache' ) ) {
			PLL()->model->clean_languages_cache();
		}
		$this->log( 'Настройки темы и главная страница — готово.' );
	}
}
