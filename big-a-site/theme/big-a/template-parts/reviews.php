<?php
/**
 * Рекомендательные письма (лента со скроллом + лайтбокс).
 *
 * @package big-a
 */

$biga_reviews = biga_get( 'review' );
if ( ! $biga_reviews ) {
	return;
}
?>
<section class="section section--light section--reviews" aria-labelledby="reviews-title">
	<div class="container">
		<header class="section-head">
			<div class="section-head__main">
				<p class="eyebrow" data-reveal><?php biga_e( 'eyebrow_reviews' ); ?></p>
				<h2 class="section-title" id="reviews-title" data-reveal data-reveal-delay="1"><?php biga_e( 'reviews_title' ); ?></h2>
				<p class="section-lead" data-reveal data-reveal-delay="2"><?php biga_e( 'reviews_text' ); ?></p>
			</div>
			<div class="section-head__aside slider-nav" data-reveal data-reveal-delay="2">
				<button type="button" class="round-btn" data-slider-prev="reviews" aria-label="<?php biga_e( 'prev' ); ?>"><?php echo biga_icon( 'chev-l' ); // phpcs:ignore ?></button>
				<button type="button" class="round-btn" data-slider-next="reviews" aria-label="<?php biga_e( 'next' ); ?>"><?php echo biga_icon( 'chev-r' ); // phpcs:ignore ?></button>
			</div>
		</header>
		<ul class="letters" data-slider="reviews" data-lightbox-group>
			<?php foreach ( $biga_reviews as $biga_r ) : ?>
				<?php
				$biga_tid = get_post_thumbnail_id( $biga_r );
				if ( ! $biga_tid ) {
					continue;
				}
				?>
				<li class="letter" data-reveal>
					<a class="letter__link" href="<?php echo esc_url( wp_get_attachment_image_url( $biga_tid, 'full' ) ); ?>" data-lightbox data-caption="<?php echo esc_attr( get_the_title( $biga_r ) ); ?>">
						<span class="letter__paper"><?php echo biga_img( $biga_tid, 'medium_large', [ 'alt' => esc_attr( get_the_title( $biga_r ) ) ] ); // phpcs:ignore ?></span>
						<span class="letter__title"><?php echo esc_html( get_the_title( $biga_r ) ); ?></span>
						<span class="letter__zoom" aria-hidden="true"><?php echo biga_icon( 'expand' ); // phpcs:ignore ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
