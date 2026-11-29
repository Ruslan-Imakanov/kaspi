<?php
/**
 * Шапка сайта.
 *
 * @package big-a
 */

$biga_phones = biga_phones();
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php biga_e( 'skip_link' ); ?></a>

<header class="site-header" data-header>
	<div class="container site-header__inner">
		<a class="logo" href="<?php echo esc_url( biga_home_url() ); ?>" aria-label="BIG-A — <?php biga_e( 'nav_home' ); ?>">
			<?php echo biga_logo_svg(); // phpcs:ignore ?>
		</a>

		<nav class="site-nav" aria-label="<?php biga_e( 'menu' ); ?>">
			<?php biga_nav( 'primary', 'nav' ); ?>
		</nav>

		<div class="site-header__actions">
			<?php biga_lang_switcher( 'langs--header' ); ?>
			<?php if ( $biga_phones ) : ?>
				<a class="header-phone" href="<?php echo esc_attr( biga_tel( $biga_phones[0] ) ); ?>">
					<?php echo biga_icon( 'phone' ); // phpcs:ignore ?>
					<span><?php echo esc_html( $biga_phones[0] ); ?></span>
				</a>
			<?php endif; ?>
			<button type="button" class="btn btn--light btn--sm header-cta" data-modal-open="lead"><span><?php biga_e( 'btn_lead' ); ?></span></button>
			<button type="button" class="burger" aria-expanded="false" aria-controls="mobile-menu" data-menu-toggle>
				<span class="burger__lines" aria-hidden="true"><i></i><i></i></span>
				<span class="sr-only"><?php biga_e( 'menu' ); ?></span>
			</button>
		</div>
	</div>
</header>

<div class="mobile-menu" id="mobile-menu" hidden data-mobile-menu>
	<div class="mobile-menu__inner container">
		<nav aria-label="<?php biga_e( 'menu' ); ?>">
			<?php biga_nav( 'primary', 'mobile-nav' ); ?>
		</nav>
		<div class="mobile-menu__foot">
			<?php biga_lang_switcher( 'langs--mobile' ); ?>
			<?php foreach ( $biga_phones as $biga_phone ) : ?>
				<a class="mobile-menu__phone" href="<?php echo esc_attr( biga_tel( $biga_phone ) ); ?>"><?php echo esc_html( $biga_phone ); ?></a>
			<?php endforeach; ?>
			<?php echo biga_lead_btn( 'primary' ); // phpcs:ignore ?>
		</div>
	</div>
</div>

<main id="main" class="site-main" tabindex="-1">
