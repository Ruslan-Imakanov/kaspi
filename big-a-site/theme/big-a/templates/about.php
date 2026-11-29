<?php
/**
 * Template Name: О компании
 *
 * @package big-a
 */

get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/page-hero', null, [
		'eyebrow'  => biga_t( 'eyebrow_about' ),
		'lead'     => has_excerpt() ? get_the_excerpt() : '',
		'image_id' => get_post_thumbnail_id(),
	] );
	?>
	<section class="section section--intro">
		<div class="container">
			<?php get_template_part( 'template-parts/stats', null, [ 'class' => 'stats--page' ] ); ?>
		</div>
	</section>
	<?php
	get_template_part( 'template-parts/about' );
	if ( trim( get_the_content() ) ) :
		?>
		<section class="section section--content">
			<div class="container"><div class="prose" data-reveal><?php the_content(); ?></div></div>
		</section>
		<?php
	endif;
	get_template_part( 'template-parts/why' );
	get_template_part( 'template-parts/process' );
	get_template_part( 'template-parts/reviews' );
	get_template_part( 'template-parts/partners' );
	get_template_part( 'template-parts/cta' );
endwhile;
get_footer();
