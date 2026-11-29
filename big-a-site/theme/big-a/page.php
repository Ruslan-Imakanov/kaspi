<?php
/**
 * Обычная страница.
 *
 * @package big-a
 */

get_header();
while ( have_posts() ) :
	the_post();
	get_template_part( 'template-parts/page-hero', null, [
		'lead'     => has_excerpt() ? get_the_excerpt() : '',
		'image_id' => get_post_thumbnail_id(),
	] );
	?>
	<section class="section section--content section--flush-top">
		<div class="container"><div class="prose"><?php the_content(); ?></div></div>
	</section>
	<?php
	get_template_part( 'template-parts/cta' );
endwhile;
get_footer();
