<?php
/**
 * Портфолио: все проекты с фильтром по типу объекта.
 * Используется и для страниц типов (taxonomy-project_cat.php).
 *
 * @package big-a
 */

get_header();

$biga_current = is_tax( 'project_cat' ) ? get_queried_object() : null;
$biga_terms   = get_terms( [ 'taxonomy' => 'project_cat', 'hide_empty' => true, 'orderby' => 'count', 'order' => 'DESC' ] );
$biga_total   = (int) $GLOBALS['wp_query']->found_posts;

get_template_part( 'template-parts/page-hero', null, [
	'eyebrow' => biga_t( 'eyebrow_portfolio' ),
	'title'   => $biga_current ? $biga_current->name : biga_t( 'nav_projects' ),
	'lead'    => $biga_current && $biga_current->description ? $biga_current->description : biga_t( 'projects_text' ),
] );
?>
<section class="section section--portfolio section--flush-top">
	<div class="container">
		<?php if ( ! is_wp_error( $biga_terms ) && count( $biga_terms ) > 1 ) : ?>
			<nav class="filters" aria-label="<?php biga_e( 'meta_category' ); ?>" data-filters data-reveal>
				<a class="filter<?php echo $biga_current ? '' : ' is-active'; ?>" href="<?php echo esc_url( biga_projects_url() ); ?>" data-filter="*" <?php echo $biga_current ? '' : 'aria-current="page"'; ?>>
					<?php biga_e( 'filter_all' ); ?>
				</a>
				<?php foreach ( $biga_terms as $biga_term ) : ?>
					<?php $biga_on = $biga_current && $biga_current->term_id === $biga_term->term_id; ?>
					<a class="filter<?php echo $biga_on ? ' is-active' : ''; ?>" href="<?php echo esc_url( get_term_link( $biga_term ) ); ?>" data-filter="<?php echo esc_attr( $biga_term->slug ); ?>" <?php echo $biga_on ? 'aria-current="page"' : ''; ?>>
						<?php echo esc_html( $biga_term->name ); ?> <sup><?php echo esc_html( $biga_term->count ); ?></sup>
					</a>
				<?php endforeach; ?>
			</nav>
		<?php endif; ?>

		<?php if ( have_posts() ) : ?>
			<div class="projects-grid projects-grid--archive" data-filter-grid>
				<?php
				$biga_i = 0;
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/project-card', null, [
						'post'    => get_post(),
						'heading' => 'h2',
						'size'    => 'biga-card',
					] );
					$biga_i++;
				endwhile;
				?>
			</div>
			<p class="portfolio-count" data-reveal><strong><?php echo esc_html( $biga_total ); ?></strong> <?php biga_e( 'projects_count' ); ?></p>
		<?php else : ?>
			<p class="empty"><?php biga_e( 'nothing_found' ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php
get_template_part( 'template-parts/cta', null, [ 'title' => biga_t( 'project_cta' ), 'text' => biga_t( 'project_cta_text' ) ] );
get_footer();
