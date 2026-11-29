<?php
/**
 * Блок «О компании»: текст, пункты и изображение.
 *
 * @var array $args link (bool) — показывать кнопку «Подробнее о компании»
 * @package big-a
 */

$biga_points = biga_opt_lines( 'about_points' );
?>
<section class="section section--about" aria-labelledby="about-title">
	<div class="container about">
		<div class="about__content">
			<p class="eyebrow" data-reveal><?php biga_e( 'eyebrow_about' ); ?></p>
			<h2 class="section-title" id="about-title" data-reveal data-reveal-delay="1"><?php echo esc_html( biga_opt( 'about_title' ) ); ?></h2>
			<p class="about__text" data-reveal data-reveal-delay="2"><?php echo esc_html( biga_opt( 'about_text' ) ); ?></p>
			<?php if ( $biga_points ) : ?>
				<ul class="checklist">
					<?php foreach ( $biga_points as $biga_i => $biga_point ) : ?>
						<?php $biga_parts = array_map( 'trim', explode( '—', $biga_point, 2 ) ); ?>
						<li data-reveal data-reveal-delay="<?php echo esc_attr( $biga_i + 2 ); ?>">
							<span class="checklist__icon"><?php echo biga_icon( 'check' ); // phpcs:ignore ?></span>
							<span><?php if ( isset( $biga_parts[1] ) ) : ?><strong><?php echo esc_html( $biga_parts[0] ); ?></strong> — <?php echo esc_html( $biga_parts[1] ); ?><?php else : ?><?php echo esc_html( $biga_point ); ?><?php endif; ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
			<?php if ( ! empty( $args['link'] ) && biga_page_by_template( 'about' ) ) : ?>
				<div class="about__actions" data-reveal><?php echo biga_btn( biga_t( 'btn_about' ), biga_page_url( 'about' ), 'ghost' ); // phpcs:ignore ?></div>
			<?php endif; ?>
		</div>
		<figure class="about__media" data-reveal="clip">
			<?php echo biga_opt_img( 'about_image', 'biga-card', 'about.jpg' ); // phpcs:ignore ?>
			<figcaption class="about__badge">
				<span class="about__badge-value"><?php echo esc_html( BIGA_FOUNDED ); ?></span>
				<span class="about__badge-label"><?php echo esc_html( [ 'ru' => 'год основания', 'kz' => 'құрылған жылы', 'en' => 'founded' ][ biga_lang() ] ); ?></span>
			</figcaption>
		</figure>
	</div>
</section>
