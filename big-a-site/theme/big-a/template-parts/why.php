<?php
/**
 * Преимущества.
 *
 * @package big-a
 */

$biga_items = biga_opt_pairs( 'why_items' );
if ( ! $biga_items ) {
	return;
}
?>
<section class="section section--why" aria-labelledby="why-title">
	<div class="container">
		<?php biga_section_head( [ 'id' => 'why-title', 'eyebrow' => biga_t( 'eyebrow_why' ), 'title' => biga_t( 'why_title' ) ] ); ?>
		<ul class="why-grid">
			<?php foreach ( $biga_items as $biga_i => $biga_item ) : ?>
				<li class="why-card" data-reveal data-reveal-delay="<?php echo esc_attr( $biga_i % 3 ); ?>">
					<span class="why-card__icon"><?php echo biga_icon( biga_why_icon( $biga_i ) ); // phpcs:ignore ?></span>
					<h3 class="why-card__title"><?php echo esc_html( $biga_item['title'] ); ?></h3>
					<p class="why-card__text"><?php echo esc_html( $biga_item['text'] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ul>
	</div>
</section>
