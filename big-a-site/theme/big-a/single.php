<?php
/**
 * Новость.
 *
 * @package big-a
 */

get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/page-hero', null, [
		'eyebrow'  => get_the_date(),
		'lead'     => has_excerpt() ? get_the_excerpt() : '',
		'image_id' => get_post_thumbnail_id(),
	] );
	?>
	<article class="section section--content section--flush-top">
		<div class="container"><div class="prose"><?php the_content(); ?></div></div>
	</article>
	<?php
	get_template_part( 'template-parts/cta' );
endwhile;
get_footer();
