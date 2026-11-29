<?php
/**
 * Цифры компании.
 *
 * @var array $args class
 * @package big-a
 */
?>
<dl class="stats <?php echo esc_attr( $args['class'] ?? '' ); ?>">
	<?php for ( $biga_i = 1; $biga_i <= 3; $biga_i++ ) : ?>
		<?php
		$biga_value = biga_opt( 'stat' . $biga_i . '_value' );
		if ( ! $biga_value ) {
			continue;
		}
		?>
		<div class="stats__item" data-reveal data-reveal-delay="<?php echo esc_attr( $biga_i ); ?>">
			<dt class="stats__value" data-count><?php echo esc_html( $biga_value ); ?></dt>
			<dd class="stats__label"><?php echo esc_html( biga_opt( 'stat' . $biga_i . '_label' ) ); ?></dd>
		</div>
	<?php endfor; ?>
</dl>
