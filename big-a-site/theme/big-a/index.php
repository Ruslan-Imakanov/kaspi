<?php
/**
 * Лента записей (новости) и запасной шаблон.
 *
 * @package big-a
 */

get_header();
get_template_part( 'template-parts/page-hero', null, [
	'eyebrow' => biga_t( 'eyebrow_news' ),
	'title'   => is_home() ? biga_t( 'news_title' ) : wp_strip_all_tags( get_the_archive_title() ),
	'lead'    => is_archive() ? wp_strip_all_tags( get_the_archive_description() ) : '',
] );
?>
<section class="section section--news section--flush-top">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="news-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article class="news-card" data-reveal>
						<a class="news-card__link" href="<?php the_permalink(); ?>">
							<span class="news-card__media">
								<?php
								if ( has_post_thumbnail() ) {
									the_post_thumbnail( 'biga-card', [ 'loading' => 'lazy', 'alt' => '' ] );
								} else {
									echo '<span class="news-card__placeholder">' . biga_logo_svg( 'news-card__logo' ) . '</span>'; // phpcs:ignore
								}
								?>
							</span>
							<time class="news-card__date" datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
							<h2 class="news-card__title"><?php the_title(); ?></h2>
							<p class="news-card__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
						</a>
					</article>
				<?php endwhile; ?>
			</div>
			<?php
			the_posts_pagination( [
				'mid_size'  => 1,
				'prev_text' => biga_icon( 'chev-l' ) . '<span class="sr-only">' . esc_html( biga_t( 'prev' ) ) . '</span>',
				'next_text' => '<span class="sr-only">' . esc_html( biga_t( 'next' ) ) . '</span>' . biga_icon( 'chev-r' ),
			] );
			?>
		<?php else : ?>
			<p class="empty"><?php biga_e( 'nothing_found' ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php
get_template_part( 'template-parts/cta' );
get_footer();
