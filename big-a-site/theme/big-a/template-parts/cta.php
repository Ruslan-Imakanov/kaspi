<?php
/**
 * Блок заявки с формой (перед подвалом).
 *
 * @var array $args title, text
 * @package big-a
 */

$biga_phones = biga_phones();
?>
<section class="section section--cta" id="lead" aria-labelledby="cta-title">
	<div class="container">
		<div class="cta" data-reveal>
			<div class="cta__bg" aria-hidden="true"><?php echo biga_opt_img( 'cta_image', 'biga-wide', 'cta.jpg' ); // phpcs:ignore ?></div>
			<div class="cta__content">
				<p class="eyebrow"><?php biga_e( 'btn_discuss' ); ?></p>
				<h2 class="cta__title" id="cta-title"><?php echo esc_html( $args['title'] ?? biga_opt( 'cta_title' ) ); ?></h2>
				<p class="cta__text"><?php echo esc_html( $args['text'] ?? biga_opt( 'cta_text' ) ); ?></p>
				<?php if ( $biga_phones ) : ?>
					<div class="cta__phones">
						<?php foreach ( array_slice( $biga_phones, 0, 2 ) as $biga_phone ) : ?>
							<a href="<?php echo esc_attr( biga_tel( $biga_phone ) ); ?>"><?php echo biga_icon( 'phone' ); // phpcs:ignore ?><span><?php echo esc_html( $biga_phone ); ?></span></a>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
			<div class="cta__form">
				<?php biga_lead_form( 'lead', [ 'id' => 'cta' ] ); ?>
			</div>
		</div>
	</div>
</section>
