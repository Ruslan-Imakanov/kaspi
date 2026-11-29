<?php
/**
 * Template Name: Контакты
 *
 * @package big-a
 */

get_header();
$biga_phones = biga_phones();
$biga_emails = biga_emails();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/page-hero', null, [
		'eyebrow' => biga_t( 'eyebrow_contacts' ),
		'title'   => get_the_title(),
		'lead'    => has_excerpt() ? get_the_excerpt() : biga_opt( 'cta_text' ),
	] );
	?>
	<section class="section section--contacts section--flush-top" id="lead">
		<div class="container contacts">
			<div class="contacts__info">
				<ul class="contact-cards">
					<li class="contact-card" data-reveal>
						<span class="contact-card__icon"><?php echo biga_icon( 'pin' ); // phpcs:ignore ?></span>
						<span class="contact-card__label"><?php biga_e( 'c_address' ); ?></span>
						<span class="contact-card__value"><?php echo esc_html( biga_opt( 'address' ) ); ?></span>
						<?php if ( biga_opt( 'route_url' ) ) : ?>
							<a class="link-icon" href="<?php echo esc_url( biga_opt( 'route_url' ) ); ?>" target="_blank" rel="noopener"><span><?php biga_e( 'c_route' ); ?></span><?php echo biga_icon( 'arrow-ur' ); // phpcs:ignore ?></a>
						<?php endif; ?>
					</li>
					<?php if ( $biga_phones ) : ?>
						<li class="contact-card" data-reveal data-reveal-delay="1">
							<span class="contact-card__icon"><?php echo biga_icon( 'phone' ); // phpcs:ignore ?></span>
							<span class="contact-card__label"><?php biga_e( 'c_phones' ); ?></span>
							<span class="contact-card__value contact-card__value--list">
								<?php foreach ( $biga_phones as $biga_phone ) : ?>
									<a href="<?php echo esc_attr( biga_tel( $biga_phone ) ); ?>"><?php echo esc_html( $biga_phone ); ?></a>
								<?php endforeach; ?>
							</span>
						</li>
					<?php endif; ?>
					<?php if ( $biga_emails ) : ?>
						<li class="contact-card" data-reveal data-reveal-delay="2">
							<span class="contact-card__icon"><?php echo biga_icon( 'mail' ); // phpcs:ignore ?></span>
							<span class="contact-card__label"><?php biga_e( 'c_email' ); ?></span>
							<span class="contact-card__value contact-card__value--list">
								<?php foreach ( $biga_emails as $biga_email ) : ?>
									<a href="mailto:<?php echo esc_attr( $biga_email ); ?>"><?php echo esc_html( $biga_email ); ?></a>
								<?php endforeach; ?>
							</span>
						</li>
					<?php endif; ?>
					<?php if ( biga_opt( 'hours' ) ) : ?>
						<li class="contact-card" data-reveal data-reveal-delay="3">
							<span class="contact-card__icon"><?php echo biga_icon( 'clock' ); // phpcs:ignore ?></span>
							<span class="contact-card__label"><?php biga_e( 'c_hours' ); ?></span>
							<span class="contact-card__value"><?php echo esc_html( biga_opt( 'hours' ) ); ?></span>
						</li>
					<?php endif; ?>
					<?php if ( $biga_socials = biga_socials() ) : ?>
						<li class="contact-card" data-reveal data-reveal-delay="3">
							<span class="contact-card__label"><?php biga_e( 'c_social' ); ?></span>
							<ul class="socials">
								<?php foreach ( $biga_socials as $biga_s ) : ?>
									<li><a href="<?php echo esc_url( $biga_s['url'] ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( $biga_s['label'] ); ?>"><?php echo biga_icon( $biga_s['icon'] ); // phpcs:ignore ?></a></li>
								<?php endforeach; ?>
							</ul>
						</li>
					<?php endif; ?>
				</ul>
			</div>
			<div class="contacts__form card" data-reveal="right">
				<h2 class="contacts__title"><?php biga_e( 'form_title' ); ?></h2>
				<p class="contacts__text"><?php biga_e( 'form_text' ); ?></p>
				<?php biga_lead_form( 'lead', [ 'id' => 'contacts' ] ); ?>
			</div>
		</div>
	</section>

	<?php if ( biga_opt( 'map_url' ) ) : ?>
		<section class="section section--map section--flush-top" aria-label="<?php biga_e( 'c_map' ); ?>">
			<div class="container">
				<div class="map" data-map="<?php echo esc_url( biga_opt( 'map_url' ) ); ?>" data-reveal>
					<button type="button" class="map__placeholder" data-map-load>
						<?php echo biga_icon( 'pin' ); // phpcs:ignore ?>
						<span class="map__address"><?php echo esc_html( biga_opt( 'address' ) ); ?></span>
						<span class="btn btn--light btn--sm"><span><?php biga_e( 'c_map' ); ?></span></span>
					</button>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( trim( get_the_content() ) ) : ?>
		<section class="section section--content">
			<div class="container"><div class="prose"><?php the_content(); ?></div></div>
		</section>
	<?php endif; ?>
	<?php
endwhile;
get_footer();
