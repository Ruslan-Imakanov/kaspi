<?php
/**
 * Логотипы партнёров (бегущая строка).
 *
 * @package big-a
 */

$biga_partners = array_filter( biga_get( 'partner' ), 'has_post_thumbnail' );
if ( ! $biga_partners ) {
	return;
}
$biga_logos = '';
foreach ( $biga_partners as $biga_p ) {
	$biga_img = biga_img( get_post_thumbnail_id( $biga_p ), 'biga-logo', [ 'alt' => esc_attr( get_the_title( $biga_p ) ) ] );
	$biga_url = get_post_meta( $biga_p->ID, '_biga_url', true );
	$biga_logos .= '<li class="marquee__item">' . ( $biga_url ? '<a href="' . esc_url( $biga_url ) . '" target="_blank" rel="noopener">' . $biga_img . '</a>' : $biga_img ) . '</li>';
}
?>
<section class="section section--light section--partners" aria-labelledby="partners-title">
	<div class="container">
		<p class="eyebrow eyebrow--center" id="partners-title" data-reveal><?php biga_e( 'partners_title' ); ?></p>
	</div>
	<div class="marquee" data-reveal>
		<ul class="marquee__track"><?php echo $biga_logos; // phpcs:ignore ?></ul>
		<ul class="marquee__track" aria-hidden="true"><?php echo $biga_logos; // phpcs:ignore ?></ul>
	</div>
</section>
