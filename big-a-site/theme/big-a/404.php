<?php
/**
 * Страница 404.
 *
 * @package big-a
 */

get_header();
?>
<section class="not-found">
	<div class="container not-found__inner">
		<p class="not-found__code" aria-hidden="true">404</p>
		<h1 class="not-found__title"><?php biga_e( 'not_found_title' ); ?></h1>
		<p class="not-found__text"><?php biga_e( 'not_found_text' ); ?></p>
		<div class="not-found__actions">
			<?php echo biga_btn( biga_t( 'btn_home' ), biga_home_url(), 'light', 'arrow' ); // phpcs:ignore ?>
			<?php echo biga_btn( biga_t( 'btn_projects' ), biga_projects_url(), 'ghost', '' ); // phpcs:ignore ?>
		</div>
	</div>
</section>
<?php
get_footer();
