<?php
/**
 * Страница услуги.
 *
 * @package big-a
 */

get_header();
while ( have_posts() ) :
	the_post();
	$biga_icon = get_post_meta( get_the_ID(), '_biga_icon', true ) ?: 'building';
	get_template_part( 'template-parts/page-hero', null, [
		'eyebrow'  => biga_t( 'service' ),
		'lead'     => has_excerpt() ? get_the_excerpt() : '',
		'image_id' => get_post_thumbnail_id(),
		'after'    => biga_lead_btn( 'light', biga_t( 'btn_discuss' ) ) . biga_btn( biga_t( 'btn_projects' ), biga_projects_url(), 'ghost', '' ),
	] );
	?>
	<section class="section section--service">
		<div class="container service-layout">
			<div class="prose" data-reveal>
				<?php the_content(); ?>
			</div>
			<aside class="service-aside" data-reveal="right">
				<?php if ( has_post_thumbnail() ) : ?>
					<figure class="service-aside__img"><?php the_post_thumbnail( 'biga-card', [ 'loading' => 'eager', 'alt' => esc_attr( get_the_title() ) ] ); ?></figure>
				<?php endif; ?>
				<div class="card service-aside__card">
					<span class="service-aside__icon"><?php echo biga_icon( $biga_icon ); // phpcs:ignore ?></span>
					<p class="service-aside__title"><?php biga_e( 'project_cta' ); ?></p>
					<p class="service-aside__text"><?php biga_e( 'project_cta_text' ); ?></p>
					<?php echo biga_lead_btn( 'primary' ); // phpcs:ignore ?>
					<?php if ( $biga_phones = biga_phones() ) : ?>
						<a class="service-aside__phone" href="<?php echo esc_attr( biga_tel( $biga_phones[0] ) ); ?>"><?php echo biga_icon( 'phone' ); // phpcs:ignore ?><?php echo esc_html( $biga_phones[0] ); ?></a>
					<?php endif; ?>
				</div>
			</aside>
		</div>
	</section>

	<section class="section section--services">
		<div class="container">
			<?php
			biga_section_head( [ 'eyebrow' => biga_t( 'eyebrow_services' ), 'title' => biga_t( 'other_services' ) ] );
			get_template_part( 'template-parts/services-list', null, [ 'exclude' => [ get_the_ID() ] ] );
			?>
		</div>
	</section>
	<?php
	get_template_part( 'template-parts/cta' );
endwhile;
get_footer();
