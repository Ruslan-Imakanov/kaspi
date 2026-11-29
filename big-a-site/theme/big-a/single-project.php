<?php
/**
 * Страница проекта: обложка, параметры, описание, галерея и соседние проекты.
 *
 * @package big-a
 */

get_header();
while ( have_posts() ) :
	the_post();
	$biga_meta    = biga_project_meta( get_the_ID() );
	$biga_gallery = biga_project_gallery_ids( get_post() );
	if ( ! $biga_gallery ) {
		$biga_gallery = array_keys( get_attached_media( 'image', get_the_ID() ) );
	}
	if ( ! $biga_gallery && has_post_thumbnail() ) {
		$biga_gallery = [ get_post_thumbnail_id() ];
	}
	$biga_text = biga_content_without_gallery( get_post() );
	$biga_rows = array_filter( [
		biga_t( 'meta_category' ) => $biga_meta['cat'] ? '<a href="' . esc_url( get_term_link( $biga_meta['cat'] ) ) . '">' . esc_html( $biga_meta['cat']->name ) . '</a>' : '',
		biga_t( 'meta_city' )     => esc_html( $biga_meta['city'] ),
		biga_t( 'meta_area' )     => $biga_meta['area'] ? esc_html( number_format_i18n( (float) $biga_meta['area'] ) . ' ' . biga_t( 'sqm' ) ) : '',
		biga_t( 'meta_year' )     => esc_html( $biga_meta['year'] ),
	] );
	?>
	<section class="project-hero">
		<?php if ( has_post_thumbnail() ) : ?>
			<div class="project-hero__ambient" aria-hidden="true"><?php the_post_thumbnail( 'medium', [ 'loading' => 'eager', 'alt' => '' ] ); ?></div>
		<?php endif; ?>
		<div class="container project-hero__inner">
			<div class="project-hero__text">
				<?php biga_breadcrumbs(); ?>
				<?php if ( $biga_meta['cat'] ) : ?>
					<p class="eyebrow" data-reveal><?php echo esc_html( $biga_meta['cat']->name ); ?></p>
				<?php endif; ?>
				<h1 class="project-hero__title" data-reveal data-reveal-delay="1"><?php the_title(); ?></h1>
				<?php if ( $biga_line = biga_project_meta_line( get_the_ID() ) ) : ?>
					<p class="project-hero__meta" data-reveal data-reveal-delay="2"><?php echo esc_html( $biga_line ); ?></p>
				<?php endif; ?>
				<div class="project-hero__actions" data-reveal data-reveal-delay="3">
					<?php echo biga_lead_btn( 'light', biga_t( 'btn_discuss' ) ); // phpcs:ignore ?>
				</div>
			</div>
			<?php if ( has_post_thumbnail() ) : ?>
				<a class="project-hero__cover" href="<?php echo esc_url( get_the_post_thumbnail_url( null, 'full' ) ); ?>" data-lightbox data-caption="<?php the_title_attribute(); ?>" data-reveal="right" data-reveal-delay="2">
					<?php the_post_thumbnail( 'biga-card', [ 'loading' => 'eager', 'fetchpriority' => 'high', 'alt' => esc_attr( get_the_title() ) ] ); ?>
				</a>
			<?php endif; ?>
		</div>
	</section>

	<section class="section section--project">
		<div class="container project-layout">
			<?php if ( $biga_rows ) : ?>
				<dl class="facts" data-reveal>
					<?php foreach ( $biga_rows as $biga_label => $biga_value ) : ?>
						<div class="facts__row"><dt><?php echo esc_html( $biga_label ); ?></dt><dd><?php echo $biga_value; // phpcs:ignore -- экранировано выше ?></dd></div>
					<?php endforeach; ?>
				</dl>
			<?php endif; ?>
			<div class="project-layout__main">
				<?php if ( $biga_text ) : ?>
					<div class="prose" data-reveal><?php echo $biga_text; // phpcs:ignore ?></div>
				<?php endif; ?>
				<?php if ( $biga_gallery ) : ?>
					<?php
					// Крупные фото — первое на всю ширину; небольшие — ровной сеткой, чтобы не растягивать.
					$biga_first = wp_get_attachment_metadata( $biga_gallery[0] );
					$biga_hires = ! empty( $biga_first['width'] ) && $biga_first['width'] >= 1200;
					?>
					<h2 class="gallery-title"><?php biga_e( 'photos' ); ?> <sup><?php echo esc_html( count( $biga_gallery ) ); ?></sup></h2>
					<ul class="gallery gallery--<?php echo $biga_hires ? 'hires' : 'lores'; ?> gallery--n<?php echo esc_attr( min( count( $biga_gallery ), 4 ) ); ?>" data-lightbox-group>
						<?php foreach ( $biga_gallery as $biga_i => $biga_img ) : ?>
							<li class="gallery__item" data-reveal data-reveal-delay="<?php echo esc_attr( $biga_i % 3 ); ?>">
								<a href="<?php echo esc_url( wp_get_attachment_image_url( $biga_img, 'full' ) ); ?>" data-lightbox data-caption="<?php echo esc_attr( get_the_title() ); ?>" aria-label="<?php echo esc_attr( biga_t( 'open_photo' ) . ' ' . ( $biga_i + 1 ) ); ?>">
									<?php echo biga_img( $biga_img, ( 0 === $biga_i && $biga_hires ) ? 'biga-wide' : 'biga-card', [ 'alt' => esc_attr( get_the_title() . ' — ' . ( $biga_i + 1 ) ) ] ); // phpcs:ignore ?>
									<span class="gallery__zoom" aria-hidden="true"><?php echo biga_icon( 'expand' ); // phpcs:ignore ?></span>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
		</div>
	</section>

	<?php
	// Портфолио идёт от новых к старым: «следующий» — более ранний по дате.
	$biga_prev = get_adjacent_post( false, '', false );
	$biga_next = get_adjacent_post( false, '', true );
	if ( $biga_prev || $biga_next ) :
		?>
		<nav class="section section--pager" aria-label="<?php biga_e( 'nav_projects' ); ?>">
			<div class="container pager">
				<?php foreach ( [ 'prev' => $biga_prev, 'next' => $biga_next ] as $biga_dir => $biga_adj ) : ?>
					<?php if ( $biga_adj ) : ?>
						<a class="pager__item pager__item--<?php echo esc_attr( $biga_dir ); ?>" href="<?php echo esc_url( get_permalink( $biga_adj ) ); ?>" data-reveal>
							<span class="pager__img"><?php echo get_the_post_thumbnail( $biga_adj, 'biga-card', [ 'loading' => 'lazy', 'alt' => '' ] ); ?></span>
							<span class="pager__label"><?php biga_e( 'prev' === $biga_dir ? 'prev_project' : 'next_project' ); ?></span>
							<span class="pager__title"><?php echo esc_html( get_the_title( $biga_adj ) ); ?></span>
						</a>
					<?php else : ?>
						<span class="pager__item pager__item--empty"></span>
					<?php endif; ?>
				<?php endforeach; ?>
			</div>
			<div class="container pager__all"><?php echo biga_btn( biga_t( 'btn_back_projects' ), biga_projects_url(), 'ghost', 'arrow' ); // phpcs:ignore ?></div>
		</nav>
	<?php endif; ?>
	<?php
	get_template_part( 'template-parts/cta', null, [ 'title' => biga_t( 'project_cta' ), 'text' => biga_t( 'project_cta_text' ) ] );
endwhile;
get_footer();
