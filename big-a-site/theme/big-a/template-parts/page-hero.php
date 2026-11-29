<?php
/**
 * Заголовок внутренней страницы: крошки, надзаголовок, H1, лид и (если есть) обложка.
 *
 * @var array $args eyebrow, title, lead, image_id, class
 * @package big-a
 */

$biga_img = (int) ( $args['image_id'] ?? 0 );
// Фоном на весь экран ставим только достаточно крупные изображения (иначе будет «мыло»).
if ( $biga_img ) {
	$biga_meta = wp_get_attachment_metadata( $biga_img );
	if ( empty( $biga_meta['width'] ) || $biga_meta['width'] < 1400 ) {
		$biga_img = 0;
	}
}
?>
<section class="page-hero<?php echo $biga_img ? ' page-hero--image' : ''; ?> <?php echo esc_attr( $args['class'] ?? '' ); ?>">
	<?php if ( $biga_img ) : ?>
		<div class="page-hero__bg" aria-hidden="true" data-parallax><?php echo biga_img( $biga_img, 'biga-hero', [ 'loading' => 'eager', 'alt' => '' ] ); // phpcs:ignore ?></div>
	<?php endif; ?>
	<div class="container page-hero__inner">
		<?php biga_breadcrumbs(); ?>
		<?php if ( ! empty( $args['eyebrow'] ) ) : ?>
			<p class="eyebrow" data-reveal><?php echo esc_html( $args['eyebrow'] ); ?></p>
		<?php endif; ?>
		<h1 class="page-hero__title" data-reveal data-reveal-delay="1"><?php echo esc_html( $args['title'] ?? get_the_title() ); ?></h1>
		<?php if ( ! empty( $args['lead'] ) ) : ?>
			<p class="page-hero__lead" data-reveal data-reveal-delay="2"><?php echo esc_html( $args['lead'] ); ?></p>
		<?php endif; ?>
		<?php if ( ! empty( $args['after'] ) ) : ?>
			<div class="page-hero__after" data-reveal data-reveal-delay="3"><?php echo $args['after']; // phpcs:ignore ?></div>
		<?php endif; ?>
	</div>
</section>
