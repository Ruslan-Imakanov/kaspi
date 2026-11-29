<?php
/**
 * Формы заявок: вывод, обработка (AJAX и без JS), защита от спама,
 * сохранение в админке, письмо на почту и уведомление в Telegram.
 *
 * @package big-a
 */

defined( 'ABSPATH' ) || exit;

/**
 * Разметка формы.
 *
 * @param string $form    lead — полная форма; callback — только имя и телефон.
 * @param array  $args    id — уникальный префикс полей.
 */
function biga_lead_form( $form = 'lead', $args = [] ) {
	$id   = sanitize_html_class( $args['id'] ?? $form );
	$ts   = time();
	$sig  = hash_hmac( 'sha256', (string) $ts, wp_salt( 'nonce' ) );
	$page = ( is_ssl() ? 'https://' : 'http://' ) . ( $_SERVER['HTTP_HOST'] ?? '' ) . ( $_SERVER['REQUEST_URI'] ?? '' ); // phpcs:ignore
	$sent = isset( $_GET['lead'] ) ? sanitize_key( $_GET['lead'] ) : ''; // phpcs:ignore WordPress.Security.NonceVerification
	?>
	<form class="lead-form lead-form--<?php echo esc_attr( $form ); ?>" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" novalidate data-lead-form>
		<input type="hidden" name="action" value="biga_lead">
		<input type="hidden" name="form" value="<?php echo esc_attr( $form ); ?>">
		<input type="hidden" name="lang" value="<?php echo esc_attr( biga_lang() ); ?>">
		<input type="hidden" name="page" value="<?php echo esc_url( $page ); ?>">
		<input type="hidden" name="ts" value="<?php echo esc_attr( $ts ); ?>">
		<input type="hidden" name="sig" value="<?php echo esc_attr( $sig ); ?>">
		<div class="hp" aria-hidden="true"><label>Website <input type="text" name="website" tabindex="-1" autocomplete="off"></label></div>

		<div class="field">
			<input class="field__input" type="text" id="<?php echo esc_attr( $id ); ?>-name" name="name" autocomplete="name" maxlength="100" required placeholder=" ">
			<label class="field__label" for="<?php echo esc_attr( $id ); ?>-name"><?php biga_e( 'f_name' ); ?></label>
		</div>
		<div class="field">
			<input class="field__input" type="tel" id="<?php echo esc_attr( $id ); ?>-phone" name="phone" autocomplete="tel" inputmode="tel" maxlength="24" required placeholder=" " data-phone>
			<label class="field__label" for="<?php echo esc_attr( $id ); ?>-phone"><?php biga_e( 'f_phone' ); ?></label>
		</div>
		<?php if ( 'callback' !== $form ) : ?>
			<div class="field field--wide">
				<textarea class="field__input" id="<?php echo esc_attr( $id ); ?>-message" name="message" rows="3" maxlength="2000" placeholder=" "></textarea>
				<label class="field__label" for="<?php echo esc_attr( $id ); ?>-message"><?php biga_e( 'f_message' ); ?></label>
			</div>
		<?php endif; ?>
		<label class="check field--wide">
			<input type="checkbox" name="consent" value="1" checked required>
			<span class="check__box" aria-hidden="true"><?php echo biga_icon( 'check' ); // phpcs:ignore ?></span>
			<span class="check__text"><?php biga_e( 'f_consent' ); ?></span>
		</label>
		<div class="lead-form__foot field--wide">
			<button class="btn btn--primary btn--lg" type="submit"><span><?php biga_e( 'f_submit' ); ?></span><?php echo biga_icon( 'arrow', 'btn__icon' ); // phpcs:ignore ?></button>
			<p class="lead-form__status<?php echo 'ok' === $sent ? ' is-ok' : ( 'error' === $sent ? ' is-error' : '' ); ?>" role="status" aria-live="polite"><?php
				if ( 'ok' === $sent ) {
					biga_e( 'f_success' );
				} elseif ( 'error' === $sent ) {
					biga_e( 'f_error' );
				}
			?></p>
		</div>
	</form>
	<?php
}

add_action( 'wp_ajax_biga_lead', 'biga_handle_lead' );
add_action( 'wp_ajax_nopriv_biga_lead', 'biga_handle_lead' );
add_action( 'admin_post_biga_lead', 'biga_handle_lead' );
add_action( 'admin_post_nopriv_biga_lead', 'biga_handle_lead' );

function biga_handle_lead() {
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- публичная форма защищена подписью времени, ловушкой и лимитом.
	$ajax = wp_doing_ajax();
	$lang = sanitize_key( $_POST['lang'] ?? 'ru' );
	$lang = isset( biga_supported_langs()[ $lang ] ) ? $lang : 'ru';
	$page = esc_url_raw( wp_unslash( $_POST['page'] ?? '' ) );

	$respond = function ( $ok, $key, $field = '' ) use ( $ajax, $lang, $page ) {
		if ( $ajax ) {
			wp_send_json( [ 'ok' => $ok, 'message' => biga_t( $key, $lang ), 'field' => $field ], $ok ? 200 : 422 );
		}
		$back = $page && wp_validate_redirect( $page, false ) ? $page : home_url( '/' );
		wp_safe_redirect( add_query_arg( 'lead', $ok ? 'ok' : 'error', remove_query_arg( 'lead', $back ) ) . '#lead' );
		exit;
	};

	// Ловушка для ботов: «тихий» успех.
	if ( ! empty( $_POST['website'] ) ) {
		$respond( true, 'f_success' );
	}
	$ts  = (int) ( $_POST['ts'] ?? 0 );
	$sig = sanitize_text_field( wp_unslash( $_POST['sig'] ?? '' ) );
	if ( ! hash_equals( hash_hmac( 'sha256', (string) $ts, wp_salt( 'nonce' ) ), $sig ) ) {
		$respond( false, 'f_error' );
	}
	if ( time() - $ts < 3 ) {
		$respond( true, 'f_success' );
	}

	$name    = mb_substr( sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) ), 0, 100 );
	$phone   = mb_substr( sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) ), 0, 24 );
	$message = mb_substr( sanitize_textarea_field( wp_unslash( $_POST['message'] ?? '' ) ), 0, 2000 );
	$form    = 'callback' === ( $_POST['form'] ?? '' ) ? 'callback' : 'lead';

	if ( mb_strlen( $name ) < 2 ) {
		$respond( false, 'f_err_name', 'name' );
	}
	if ( strlen( preg_replace( '/\D/', '', $phone ) ) < 10 ) {
		$respond( false, 'f_err_phone', 'phone' );
	}
	if ( empty( $_POST['consent'] ) ) {
		$respond( false, 'f_err_consent', 'consent' );
	}

	// Не более 5 заявок с одного IP за 15 минут.
	$ip  = sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ?? '' ) );
	$key = 'biga_rl_' . md5( $ip );
	$hit = (int) get_transient( $key );
	if ( $hit >= 5 ) {
		$respond( false, 'f_err_spam' );
	}
	set_transient( $key, $hit + 1, 15 * MINUTE_IN_SECONDS );
	// phpcs:enable

	$form_label = 'callback' === $form ? 'Обратный звонок' : 'Заявка';
	$lead_id    = wp_insert_post( [
		'post_type'    => 'lead',
		'post_status'  => 'pending',
		'post_title'   => $name . ' — ' . $phone,
		'post_content' => $message,
	] );
	if ( $lead_id && ! is_wp_error( $lead_id ) ) {
		update_post_meta( $lead_id, '_lead_name', $name );
		update_post_meta( $lead_id, '_lead_phone', $phone );
		update_post_meta( $lead_id, '_lead_form', $form_label );
		update_post_meta( $lead_id, '_lead_lang', strtoupper( $lang ) );
		update_post_meta( $lead_id, '_lead_page', $page );
	}

	// Письмо.
	$to   = array_filter( array_map( 'trim', explode( ',', (string) biga_opt( 'lead_email' ) ) ), 'is_email' );
	$to   = $to ?: [ get_option( 'admin_email' ) ];
	$rows = [
		'Имя'       => $name,
		'Телефон'   => '<a href="' . esc_attr( biga_tel( $phone ) ) . '">' . esc_html( $phone ) . '</a>',
		'Сообщение' => nl2br( esc_html( $message ) ),
		'Форма'     => $form_label,
		'Язык'      => strtoupper( $lang ),
		'Страница'  => '<a href="' . esc_url( $page ) . '">' . esc_html( $page ) . '</a>',
	];
	$body = '<h2 style="font-family:Arial,sans-serif">' . esc_html( $form_label ) . ' с сайта ' . esc_html( wp_parse_url( home_url(), PHP_URL_HOST ) ) . '</h2><table cellpadding="8" style="border-collapse:collapse;font-family:Arial,sans-serif;font-size:14px">';
	foreach ( $rows as $label => $value ) {
		if ( '' !== trim( wp_strip_all_tags( $value ) ) ) {
			$body .= '<tr><td style="border-bottom:1px solid #eee;color:#666">' . esc_html( $label ) . '</td><td style="border-bottom:1px solid #eee">' . ( in_array( $label, [ 'Телефон', 'Страница', 'Сообщение' ], true ) ? $value : esc_html( $value ) ) . '</td></tr>';
		}
	}
	$body .= '</table>';
	$mailed = wp_mail( $to, $form_label . ' с сайта: ' . $name . ', ' . $phone, $body, [ 'Content-Type: text/html; charset=UTF-8' ] );
	if ( $lead_id && ! is_wp_error( $lead_id ) ) {
		update_post_meta( $lead_id, '_lead_mail', $mailed ? '1' : '' );
	}

	// Telegram.
	biga_telegram( "🏗 <b>{$form_label}</b> с сайта\n👤 " . esc_html( $name ) . "\n📞 " . esc_html( $phone ) . ( $message ? "\n💬 " . esc_html( $message ) : '' ) . "\n🌐 " . strtoupper( $lang ) . ' · ' . esc_html( $page ) );

	do_action( 'biga_lead_created', $lead_id, compact( 'name', 'phone', 'message', 'form', 'lang', 'page' ) );
	$respond( true, 'f_success' );
}

/** Отправка сообщения в Telegram (если заданы токен бота и chat_id). */
function biga_telegram( $text ) {
	$token = trim( (string) biga_opt( 'tg_token' ) );
	$chat  = trim( (string) biga_opt( 'tg_chat' ) );
	if ( ! $chat || ! preg_match( '/^\d+:[A-Za-z0-9_-]+$/', $token ) ) {
		return false;
	}
	$res = wp_remote_post( 'https://api.telegram.org/bot' . $token . '/sendMessage', [
		'timeout' => 8,
		'body'    => [
			'chat_id'                  => $chat,
			'text'                     => $text,
			'parse_mode'               => 'HTML',
			'disable_web_page_preview' => 'true',
		],
	] );
	return ! is_wp_error( $res ) && 200 === wp_remote_retrieve_response_code( $res );
}
