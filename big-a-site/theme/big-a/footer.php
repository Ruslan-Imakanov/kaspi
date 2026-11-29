<?php
/**
 * Подвал сайта, модальные окна заявки и лайтбокс.
 *
 * @package big-a
 */

$biga_phones   = biga_phones();
$biga_emails   = biga_emails();
$biga_services = biga_get( 'service' );
?>
</main>

<footer class="site-footer">
	<div class="container">
		<div class="site-footer__grid">
			<div class="site-footer__brand">
				<a class="logo logo--footer" href="<?php echo esc_url( biga_home_url() ); ?>" aria-label="BIG-A"><?php echo biga_logo_svg(); // phpcs:ignore ?></a>
				<p class="site-footer__text"><?php echo esc_html( biga_opt( 'footer_text' ) ); ?></p>
				<?php if ( $biga_socials = biga_socials() ) : ?>
					<ul class="socials">
						<?php foreach ( $biga_socials as $biga_s ) : ?>
							<li><a href="<?php echo esc_url( $biga_s['url'] ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( $biga_s['label'] ); ?>"><?php echo biga_icon( $biga_s['icon'] ); // phpcs:ignore ?></a></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>

			<div class="site-footer__col">
				<p class="site-footer__title"><?php biga_e( 'footer_nav' ); ?></p>
				<?php
				if ( has_nav_menu( 'footer' ) ) {
					biga_nav( 'footer', 'footer-nav' );
				} else {
					biga_nav( 'primary', 'footer-nav' );
				}
				?>
			</div>

			<?php if ( $biga_services ) : ?>
				<div class="site-footer__col">
					<p class="site-footer__title"><?php biga_e( 'footer_services' ); ?></p>
					<ul class="footer-nav">
						<?php foreach ( $biga_services as $biga_srv ) : ?>
							<li><a href="<?php echo esc_url( get_permalink( $biga_srv ) ); ?>"><?php echo esc_html( get_the_title( $biga_srv ) ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>

			<div class="site-footer__col site-footer__contacts">
				<p class="site-footer__title"><?php biga_e( 'footer_contacts' ); ?></p>
				<ul class="contact-list">
					<li><?php echo biga_icon( 'pin' ); // phpcs:ignore ?><span><?php echo esc_html( biga_opt( 'address' ) ); ?></span></li>
					<?php if ( $biga_phones ) : ?>
						<li><?php echo biga_icon( 'phone' ); // phpcs:ignore ?><span>
							<?php foreach ( array_slice( $biga_phones, 0, 2 ) as $biga_phone ) : ?>
								<a href="<?php echo esc_attr( biga_tel( $biga_phone ) ); ?>"><?php echo esc_html( $biga_phone ); ?></a>
							<?php endforeach; ?>
						</span></li>
					<?php endif; ?>
					<?php if ( $biga_emails ) : ?>
						<li><?php echo biga_icon( 'mail' ); // phpcs:ignore ?><span><a href="mailto:<?php echo esc_attr( $biga_emails[0] ); ?>"><?php echo esc_html( $biga_emails[0] ); ?></a></span></li>
					<?php endif; ?>
					<?php if ( biga_opt( 'hours' ) ) : ?>
						<li><?php echo biga_icon( 'clock' ); // phpcs:ignore ?><span><?php echo esc_html( biga_opt( 'hours' ) ); ?></span></li>
					<?php endif; ?>
				</ul>
			</div>
		</div>

		<div class="site-footer__bottom">
			<p>© <?php echo esc_html( BIGA_FOUNDED . '–' . wp_date( 'Y' ) ); ?> BIG-A. <?php biga_e( 'rights' ); ?>.</p>
			<?php if ( biga_opt( 'presentation' ) ) : ?>
				<a class="link-icon" href="<?php echo esc_url( biga_opt( 'presentation' ) ); ?>" target="_blank" rel="noopener"><?php echo biga_icon( 'download' ); // phpcs:ignore ?><span><?php biga_e( 'btn_presentation' ); ?></span></a>
			<?php endif; ?>
			<button type="button" class="to-top" data-to-top aria-label="<?php biga_e( 'to_top' ); ?>"><?php echo biga_icon( 'arrow' ); // phpcs:ignore ?></button>
		</div>
	</div>
</footer>

<?php foreach ( [ 'lead' => [ 'form_title', 'form_text' ], 'callback' => [ 'callback_title', 'callback_text' ] ] as $biga_form => $biga_txt ) : ?>
	<dialog class="modal" id="modal-<?php echo esc_attr( $biga_form ); ?>" aria-labelledby="modal-<?php echo esc_attr( $biga_form ); ?>-title" data-modal="<?php echo esc_attr( $biga_form ); ?>">
		<div class="modal__box">
			<button type="button" class="modal__close" data-modal-close aria-label="<?php biga_e( 'close' ); ?>"><?php echo biga_icon( 'close' ); // phpcs:ignore ?></button>
			<p class="eyebrow">BIG-A</p>
			<h2 class="modal__title" id="modal-<?php echo esc_attr( $biga_form ); ?>-title"><?php biga_e( $biga_txt[0] ); ?></h2>
			<p class="modal__text"><?php biga_e( $biga_txt[1] ); ?></p>
			<?php biga_lead_form( $biga_form, [ 'id' => 'm-' . $biga_form ] ); ?>
		</div>
	</dialog>
<?php endforeach; ?>

<?php wp_footer(); ?>
</body>
</html>
