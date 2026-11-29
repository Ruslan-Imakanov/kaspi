<?php
/**
 * Этапы работы.
 *
 * @package big-a
 */

$biga_steps = biga_opt_pairs( 'process_items' );
if ( ! $biga_steps ) {
	return;
}
?>
<section class="section section--process" aria-labelledby="process-title">
	<div class="container">
		<?php biga_section_head( [ 'id' => 'process-title', 'eyebrow' => biga_t( 'eyebrow_process' ), 'title' => biga_t( 'process_title' ) ] ); ?>
		<ol class="steps" style="--steps: <?php echo count( $biga_steps ); ?>">
			<?php foreach ( $biga_steps as $biga_i => $biga_step ) : ?>
				<li class="step" data-reveal data-reveal-delay="<?php echo esc_attr( $biga_i ); ?>">
					<span class="step__num"><?php echo esc_html( sprintf( '%02d', $biga_i + 1 ) ); ?></span>
					<span class="step__label"><?php biga_e( 'step' ); ?> <?php echo esc_html( $biga_i + 1 ); ?></span>
					<h3 class="step__title"><?php echo esc_html( $biga_step['title'] ); ?></h3>
					<p class="step__text"><?php echo esc_html( $biga_step['text'] ); ?></p>
				</li>
			<?php endforeach; ?>
		</ol>
	</div>
</section>
