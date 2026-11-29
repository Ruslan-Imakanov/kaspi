<?php
/**
 * Template Name: Услуги
 *
 * @package big-a
 */

get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/page-hero', null, [
		'eyebrow'  => biga_t( 'eyebrow_services' ),
		'lead'     => has_excerpt() ? get_the_excerpt() : biga_t( 'services_text' ),
		'image_id' => get_post_thumbnail_id(),
	] );
	?>
	<section class="section section--services section--flush-top">
		<div class="container">
			<?php get_template_part( 'template-parts/services-list', null, [ 'heading' => 'h2' ] ); ?>
		</div>
	</section>
	<?php if ( trim( get_the_content() ) ) : ?>
		<section class="section section--content">
			<div class="container"><div class="prose prose--wide" data-reveal><?php the_content(); ?></div></div>
		</section>
	<?php endif; ?>
	<?php
	get_template_part( 'template-parts/process' );
	get_template_part( 'template-parts/cta' );
endwhile;
get_footer();
