<?php
/**
 * Список услуг: номер, иконка, название, описание; на десктопе — превью фото при наведении.
 *
 * @var array $args exclude, limit, heading
 * @package big-a
 */

$biga_services = biga_get( 'service', [
	'exclude'     => (array) ( $args['exclude'] ?? [] ),
	'numberposts' => $args['limit'] ?? -1,
] );
if ( ! $biga_services ) {
	return;
}
$biga_tag = $args['heading'] ?? 'h3';
?>
<ul class="services" data-hover-preview>
	<?php foreach ( $biga_services as $biga_i => $biga_s ) : ?>
		<?php $biga_icon = get_post_meta( $biga_s->ID, '_biga_icon', true ) ?: 'building'; ?>
		<li class="service-row" data-reveal>
			<a class="service-row__link" href="<?php echo esc_url( get_permalink( $biga_s ) ); ?>" <?php if ( has_post_thumbnail( $biga_s ) ) : ?>data-preview="<?php echo esc_url( get_the_post_thumbnail_url( $biga_s, 'biga-card' ) ); ?>"<?php endif; ?>>
				<span class="service-row__num"><?php echo esc_html( sprintf( '%02d', $biga_i + 1 ) ); ?></span>
				<span class="service-row__icon"><?php echo biga_icon( $biga_icon ); // phpcs:ignore ?></span>
				<span class="service-row__main">
					<<?php echo tag_escape( $biga_tag ); ?> class="service-row__title"><?php echo esc_html( get_the_title( $biga_s ) ); ?></<?php echo tag_escape( $biga_tag ); ?>>
					<?php if ( has_excerpt( $biga_s ) ) : ?>
						<span class="service-row__text"><?php echo esc_html( get_the_excerpt( $biga_s ) ); ?></span>
					<?php endif; ?>
				</span>
				<span class="service-row__arrow" aria-hidden="true"><?php echo biga_icon( 'arrow-ur' ); // phpcs:ignore ?></span>
			</a>
		</li>
	<?php endforeach; ?>
</ul>
<div class="hover-preview" aria-hidden="true" data-preview-box><img alt="" decoding="async"></div>
