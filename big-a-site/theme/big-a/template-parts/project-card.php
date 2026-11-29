<?php
/**
 * Карточка проекта.
 *
 * @var array $args post, size, class, heading
 * @package big-a
 */

$biga_p    = get_post( $args['post'] ?? null );
$biga_meta = biga_project_meta( $biga_p->ID );
$biga_tag  = $args['heading'] ?? 'h3';
$biga_cats = wp_get_post_terms( $biga_p->ID, 'project_cat', [ 'fields' => 'slugs' ] );
?>
<article class="project-card <?php echo esc_attr( $args['class'] ?? '' ); ?>" data-cats="<?php echo esc_attr( implode( ' ', is_wp_error( $biga_cats ) ? [] : $biga_cats ) ); ?>" data-reveal>
	<a class="project-card__link" href="<?php echo esc_url( get_permalink( $biga_p ) ); ?>">
		<div class="project-card__media">
			<?php echo get_the_post_thumbnail( $biga_p, $args['size'] ?? 'biga-card', [ 'loading' => 'lazy', 'decoding' => 'async', 'alt' => esc_attr( get_the_title( $biga_p ) ) ] ); ?>
			<span class="project-card__arrow" aria-hidden="true"><?php echo biga_icon( 'arrow-ur' ); // phpcs:ignore ?></span>
		</div>
		<div class="project-card__body">
			<?php if ( $biga_meta['cat'] ) : ?>
				<span class="project-card__cat"><?php echo esc_html( $biga_meta['cat']->name ); ?></span>
			<?php endif; ?>
			<<?php echo tag_escape( $biga_tag ); ?> class="project-card__title"><?php echo esc_html( get_the_title( $biga_p ) ); ?></<?php echo tag_escape( $biga_tag ); ?>>
			<?php if ( $biga_line = biga_project_meta_line( $biga_p->ID ) ) : ?>
				<p class="project-card__meta"><?php echo esc_html( $biga_line ); ?></p>
			<?php endif; ?>
		</div>
	</a>
</article>
