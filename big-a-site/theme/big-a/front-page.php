<?php
/**
 * Главная страница.
 *
 * @package big-a
 */

get_header();

$biga_card     = biga_featured_project();
$biga_projects = biga_get( 'project', [
	'numberposts' => 7,
	'exclude'     => $biga_card ? [ $biga_card->ID ] : [],
	'meta_key'    => '_biga_featured', // phpcs:ignore WordPress.DB.SlowDBQuery
	'meta_value'  => '1', // phpcs:ignore WordPress.DB.SlowDBQuery
] );
if ( count( $biga_projects ) < 4 ) {
	$biga_projects = biga_get( 'project', [ 'numberposts' => 7, 'exclude' => $biga_card ? [ $biga_card->ID ] : [] ] );
}
// В большую карточку ставим проект с самым крупным фото — так она не будет «мыльной».
$biga_projects = array_slice( $biga_projects, 0, 6 );
usort( $biga_projects, function ( $a, $b ) {
	$wa = (int) ( wp_get_attachment_metadata( get_post_thumbnail_id( $a ) )['width'] ?? 0 );
	$wb = (int) ( wp_get_attachment_metadata( get_post_thumbnail_id( $b ) )['width'] ?? 0 );
	return ( $wb >= 900 ) <=> ( $wa >= 900 ) ?: $a->menu_order <=> $b->menu_order;
} );
?>

<section class="hero" aria-labelledby="hero-title">
	<div class="hero__bg" aria-hidden="true" data-parallax>
		<?php echo biga_opt_img( 'hero_image', 'biga-hero', 'hero.jpg', [ 'loading' => 'eager', 'alt' => '' ] ); // phpcs:ignore ?>
	</div>
	<div class="container hero__inner">
		<div class="hero__content">
			<p class="eyebrow eyebrow--hero" data-reveal><?php echo esc_html( biga_opt( 'hero_eyebrow' ) ); ?></p>
			<h1 class="hero__title" id="hero-title" data-reveal data-reveal-delay="1"><?php echo esc_html( biga_opt( 'hero_title' ) ); ?></h1>
			<p class="hero__text" data-reveal data-reveal-delay="2"><?php echo esc_html( biga_opt( 'hero_text' ) ); ?></p>
			<?php if ( $biga_chips = biga_opt_lines( 'hero_chips' ) ) : ?>
				<ul class="chips" data-reveal data-reveal-delay="3">
					<?php foreach ( $biga_chips as $biga_chip ) : ?>
						<li class="chip"><?php echo esc_html( $biga_chip ); ?></li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
			<div class="hero__actions" data-reveal data-reveal-delay="4">
				<?php echo biga_lead_btn( 'light' ); // phpcs:ignore ?>
				<?php echo biga_btn( biga_t( 'btn_projects' ), biga_projects_url(), 'ghost', '' ); // phpcs:ignore ?>
			</div>
			<p class="hero__note" data-reveal data-reveal-delay="5"><?php echo esc_html( biga_opt( 'hero_note' ) ); ?></p>
		</div>

		<?php if ( $biga_card ) : ?>
			<?php $biga_cm = biga_project_meta( $biga_card->ID ); ?>
			<a class="hero-card" href="<?php echo esc_url( get_permalink( $biga_card ) ); ?>" data-reveal="right" data-reveal-delay="3">
				<span class="hero-card__top">
					<span><?php echo esc_html( implode( ', ', array_filter( [ $biga_cm['cat'] ? $biga_cm['cat']->name : '', $biga_cm['city'] ] ) ) ); ?></span>
					<?php if ( $biga_cm['year'] ) : ?><span class="tag"><?php echo esc_html( $biga_cm['year'] ); ?></span><?php endif; ?>
				</span>
				<span class="hero-card__img"><?php echo get_the_post_thumbnail( $biga_card, 'biga-card', [ 'loading' => 'eager', 'alt' => esc_attr( get_the_title( $biga_card ) ) ] ); ?></span>
				<span class="hero-card__bottom">
					<span class="hero-card__title"><?php echo esc_html( get_the_title( $biga_card ) ); ?></span>
					<span class="hero-card__more"><?php biga_e( 'btn_more' ); ?> <?php echo biga_icon( 'arrow-ur' ); // phpcs:ignore ?></span>
				</span>
			</a>
		<?php endif; ?>
	</div>
	<div class="container hero__stats">
		<?php get_template_part( 'template-parts/stats', null, [ 'class' => 'stats--hero' ] ); ?>
	</div>
</section>

<?php if ( $biga_projects ) : ?>
	<section class="section section--projects" aria-labelledby="projects-title">
		<div class="container">
			<?php
			biga_section_head( [
				'id'         => 'projects-title',
				'eyebrow'    => biga_t( 'eyebrow_portfolio' ),
				'title'      => biga_t( 'projects_title' ),
				'text'       => biga_t( 'projects_text' ),
				'link'       => biga_projects_url(),
				'link_label' => biga_t( 'btn_all_projects' ),
			] );
			?>
			<div class="projects-grid projects-grid--home">
				<?php
				foreach ( array_slice( $biga_projects, 0, 6 ) as $biga_i => $biga_p ) {
					get_template_part( 'template-parts/project-card', null, [
						'post'  => $biga_p,
						'size'  => 0 === $biga_i ? 'biga-wide' : 'biga-card',
						'class' => 0 === $biga_i ? 'project-card--wide' : '',
					] );
				}
				?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php get_template_part( 'template-parts/about', null, [ 'link' => true ] ); ?>

<section class="section section--services" aria-labelledby="services-title">
	<div class="container">
		<?php
		biga_section_head( [
			'id'         => 'services-title',
			'eyebrow'    => biga_t( 'eyebrow_services' ),
			'title'      => biga_t( 'services_title' ),
			'text'       => biga_t( 'services_text' ),
			'link'       => biga_page_by_template( 'services' ) ? biga_page_url( 'services' ) : '',
			'link_label' => biga_t( 'btn_all_services' ),
		] );
		get_template_part( 'template-parts/services-list' );
		?>
	</div>
</section>

<?php
get_template_part( 'template-parts/why' );
get_template_part( 'template-parts/process' );
get_template_part( 'template-parts/reviews' );
get_template_part( 'template-parts/partners' );
get_template_part( 'template-parts/cta' );
get_footer();
