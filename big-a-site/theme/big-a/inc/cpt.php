<?php
/**
 * Типы записей: Проекты, Услуги, Рекомендации (письма), Партнёры, Заявки.
 *
 * @package big-a
 */

defined( 'ABSPATH' ) || exit;

function biga_labels( $one, $many, $add ) {
	return [
		'name'               => $many,
		'singular_name'      => $one,
		'menu_name'          => $many,
		'add_new'            => $add,
		'add_new_item'       => $add,
		'edit_item'          => 'Редактировать',
		'new_item'           => $add,
		'view_item'          => 'Просмотреть',
		'search_items'       => 'Найти',
		'not_found'          => 'Ничего не найдено',
		'not_found_in_trash' => 'В корзине пусто',
		'all_items'          => 'Все ' . mb_strtolower( $many ),
	];
}

add_action( 'init', function () {
	// Таксономия регистрируется раньше типа записи, чтобы /projects/type/… не перехватывалось правилами вложений.
	register_taxonomy( 'project_cat', 'project', [
		'labels'            => [
			'name'          => 'Типы объектов',
			'singular_name' => 'Тип объекта',
			'add_new_item'  => 'Добавить тип',
			'menu_name'     => 'Типы объектов',
		],
		'hierarchical'      => true,
		'public'            => true,
		'show_admin_column' => true,
		'show_in_rest'      => true,
		'rewrite'           => [ 'slug' => 'projects/type', 'with_front' => false ],
	] );

	register_post_type( 'project', [
		'labels'        => biga_labels( 'Проект', 'Проекты', 'Добавить проект' ),
		'public'        => true,
		'has_archive'   => 'projects',
		'rewrite'       => [ 'slug' => 'projects', 'with_front' => false ],
		'menu_icon'     => 'dashicons-building',
		'menu_position' => 5,
		'show_in_rest'  => true,
		'supports'      => [ 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes', 'revisions' ],
	] );


	register_post_type( 'service', [
		'labels'        => biga_labels( 'Услуга', 'Услуги', 'Добавить услугу' ),
		'public'        => true,
		'has_archive'   => false,
		'rewrite'       => [ 'slug' => 'service', 'with_front' => false ],
		'menu_icon'     => 'dashicons-hammer',
		'menu_position' => 6,
		'show_in_rest'  => true,
		'supports'      => [ 'title', 'editor', 'thumbnail', 'excerpt', 'page-attributes', 'revisions' ],
	] );

	register_post_type( 'review', [
		'labels'        => biga_labels( 'Рекомендация', 'Рекомендации', 'Добавить письмо' ),
		'public'        => false,
		'show_ui'       => true,
		'menu_icon'     => 'dashicons-awards',
		'menu_position' => 7,
		'supports'      => [ 'title', 'thumbnail', 'page-attributes' ],
		'description'   => 'Сканы благодарственных писем. Изображение письма — в поле «Изображение записи».',
	] );

	register_post_type( 'partner', [
		'labels'        => biga_labels( 'Партнёр', 'Партнёры', 'Добавить партнёра' ),
		'public'        => false,
		'show_ui'       => true,
		'menu_icon'     => 'dashicons-groups',
		'menu_position' => 8,
		'supports'      => [ 'title', 'thumbnail', 'page-attributes' ],
	] );

	register_post_type( 'lead', [
		'labels'          => biga_labels( 'Заявка', 'Заявки', 'Добавить заявку' ),
		'public'          => false,
		'show_ui'         => true,
		'menu_icon'       => 'dashicons-email-alt',
		'menu_position'   => 3,
		'supports'        => [ 'title', 'editor' ],
		'capability_type' => 'post',
		'capabilities'    => [ 'create_posts' => 'do_not_allow' ],
		'map_meta_cap'    => true,
	] );

	foreach ( [ 'city', 'area', 'year' ] as $key ) {
		register_post_meta( 'project', '_biga_' . $key, [
			'type'          => 'string',
			'single'        => true,
			'show_in_rest'  => true,
			'auth_callback' => function () {
				return current_user_can( 'edit_posts' );
			},
		] );
	}
} );

/** Поля проекта: город, площадь, год, «показывать на главной». */
add_action( 'add_meta_boxes', function () {
	add_meta_box( 'biga_project_meta', 'Параметры объекта', 'biga_project_metabox', 'project', 'side', 'high' );
	add_meta_box( 'biga_service_meta', 'Иконка услуги', 'biga_service_metabox', 'service', 'side' );
	add_meta_box( 'biga_partner_meta', 'Сайт партнёра', 'biga_partner_metabox', 'partner', 'normal' );
	add_meta_box( 'biga_lead_meta', 'Данные заявки', 'biga_lead_metabox', 'lead', 'side', 'high' );
} );

function biga_project_metabox( $post ) {
	wp_nonce_field( 'biga_meta', 'biga_meta_nonce' );
	$fields = [
		'city' => 'Город (например: Алматы)',
		'area' => 'Площадь, м² (только число)',
		'year' => 'Год',
	];
	foreach ( $fields as $key => $label ) {
		printf(
			'<p><label for="biga_%1$s"><strong>%2$s</strong></label><br><input type="text" id="biga_%1$s" name="biga_%1$s" value="%3$s" style="width:100%%"></p>',
			esc_attr( $key ),
			esc_html( $label ),
			esc_attr( get_post_meta( $post->ID, '_biga_' . $key, true ) )
		);
	}
	printf(
		'<p><label><input type="checkbox" name="biga_featured" value="1" %s> Показывать на главной</label></p>',
		checked( get_post_meta( $post->ID, '_biga_featured', true ), '1', false )
	);
	echo '<p class="description">Фото объекта добавляйте блоком «Галерея» в тексте записи. Обложка — «Изображение записи». Порядок в портфолио — поле «Порядок» (меньше = выше).</p>';
}

function biga_service_metabox( $post ) {
	wp_nonce_field( 'biga_meta', 'biga_meta_nonce' );
	$current = get_post_meta( $post->ID, '_biga_icon', true );
	echo '<select name="biga_icon" style="width:100%">';
	foreach ( biga_service_icons() as $key => $label ) {
		printf( '<option value="%s" %s>%s</option>', esc_attr( $key ), selected( $current, $key, false ), esc_html( $label ) );
	}
	echo '</select>';
}

function biga_partner_metabox( $post ) {
	wp_nonce_field( 'biga_meta', 'biga_meta_nonce' );
	printf( '<input type="url" name="biga_url" value="%s" placeholder="https://" style="width:100%%">', esc_attr( get_post_meta( $post->ID, '_biga_url', true ) ) );
	echo '<p class="description">Логотип — в поле «Изображение записи» (лучше PNG на прозрачном фоне).</p>';
}

function biga_lead_metabox( $post ) {
	$rows = [
		'Телефон'  => get_post_meta( $post->ID, '_lead_phone', true ),
		'Имя'      => get_post_meta( $post->ID, '_lead_name', true ),
		'Форма'    => get_post_meta( $post->ID, '_lead_form', true ),
		'Язык'     => get_post_meta( $post->ID, '_lead_lang', true ),
		'Страница' => get_post_meta( $post->ID, '_lead_page', true ),
		'Почта'    => get_post_meta( $post->ID, '_lead_mail', true ) ? 'отправлено' : 'не отправлено',
	];
	echo '<table class="widefat striped">';
	foreach ( $rows as $label => $value ) {
		printf( '<tr><th>%s</th><td>%s</td></tr>', esc_html( $label ), 'Страница' === $label ? '<a href="' . esc_url( $value ) . '" target="_blank">' . esc_html( $value ) . '</a>' : esc_html( $value ) );
	}
	echo '</table>';
}

add_action( 'save_post', function ( $post_id ) {
	if ( ! isset( $_POST['biga_meta_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['biga_meta_nonce'] ), 'biga_meta' ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	$type = get_post_type( $post_id );
	if ( 'project' === $type ) {
		foreach ( [ 'city', 'area', 'year' ] as $key ) {
			update_post_meta( $post_id, '_biga_' . $key, sanitize_text_field( wp_unslash( $_POST[ 'biga_' . $key ] ?? '' ) ) );
		}
		update_post_meta( $post_id, '_biga_featured', empty( $_POST['biga_featured'] ) ? '' : '1' );
	} elseif ( 'service' === $type ) {
		update_post_meta( $post_id, '_biga_icon', sanitize_key( $_POST['biga_icon'] ?? '' ) );
	} elseif ( 'partner' === $type ) {
		update_post_meta( $post_id, '_biga_url', esc_url_raw( wp_unslash( $_POST['biga_url'] ?? '' ) ) );
	}
} );

/** Колонки в списке заявок. */
add_filter( 'manage_lead_posts_columns', function ( $cols ) {
	return [
		'cb'         => $cols['cb'],
		'title'      => 'Заявка',
		'lead_phone' => 'Телефон',
		'lead_form'  => 'Форма',
		'date'       => 'Дата',
	];
} );
add_action( 'manage_lead_posts_custom_column', function ( $col, $post_id ) {
	if ( 'lead_phone' === $col ) {
		$phone = get_post_meta( $post_id, '_lead_phone', true );
		printf( '<a href="tel:%s">%s</a>', esc_attr( preg_replace( '/[^\d+]/', '', $phone ) ), esc_html( $phone ) );
	} elseif ( 'lead_form' === $col ) {
		echo esc_html( get_post_meta( $post_id, '_lead_form', true ) );
	}
}, 10, 2 );

/** Новая заявка хранится со статусом pending; после открытия в админке становится «прочитанной» (private). */
add_action( 'load-post.php', function () {
	$post_id = absint( $_GET['post'] ?? 0 );
	if ( $post_id && 'lead' === get_post_type( $post_id ) && 'pending' === get_post_status( $post_id ) ) {
		wp_update_post( [ 'ID' => $post_id, 'post_status' => 'private' ] );
	}
} );

/** Счётчик новых заявок в меню админки. */
add_action( 'admin_menu', function () {
	global $menu;
	$count = (int) wp_count_posts( 'lead' )->pending;
	if ( ! $count ) {
		return;
	}
	foreach ( $menu as $i => $item ) {
		if ( 'edit.php?post_type=lead' === ( $item[2] ?? '' ) ) {
			$menu[ $i ][0] .= ' <span class="awaiting-mod">' . $count . '</span>';
		}
	}
}, 99 );

/** Колонка с миниатюрой для проектов, писем и партнёров. */
foreach ( [ 'project', 'review', 'partner', 'service' ] as $biga_pt ) {
	add_filter( "manage_{$biga_pt}_posts_columns", function ( $cols ) {
		return array_slice( $cols, 0, 1, true ) + [ 'biga_thumb' => '' ] + array_slice( $cols, 1, null, true );
	} );
	add_action( "manage_{$biga_pt}_posts_custom_column", function ( $col, $post_id ) {
		if ( 'biga_thumb' === $col ) {
			echo get_the_post_thumbnail( $post_id, [ 64, 64 ], [ 'style' => 'width:64px;height:48px;object-fit:cover;border-radius:4px' ] );
		}
	}, 10, 2 );
}
add_action( 'admin_head', function () {
	echo '<style>.column-biga_thumb{width:72px}</style>';
} );

/** Список иконок для услуг. */
function biga_service_icons() {
	return [
		'compass'  => 'Проектирование',
		'building' => 'Общестроительные работы',
		'roller'   => 'Отделка',
		'weld'     => 'Металлоконструкции, сварка',
		'pipes'    => 'Инженерные сети',
		'shield'   => 'Системы безопасности',
		'bolt'     => 'Электромонтаж',
		'roof'     => 'Кровля',
		'fan'      => 'Отопление и вентиляция',
		'leaf'     => 'Благоустройство и озеленение',
		'document' => 'Документы',
	];
}
