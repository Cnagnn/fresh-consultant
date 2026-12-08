<?php
/**
 * The footer.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
</main>

<footer class="site-footer">
	<div class="container">
		<div class="footer-grid">
			<div class="footer-brand">
				<?php fc_site_logo( 'light' ); ?>

				<h2 class="footer-company"><?php echo esc_html( fc_option( 'company_name' ) ); ?></h2>
				<p class="footer-address"><?php echo esc_html( fc_option( 'address' ) ); ?></p>

				<div class="footer-badges">
					<div class="footer-badge">
						<span class="footer-badge__label"><?php esc_html_e( 'Terdaftar di', 'fresh-consultant' ); ?></span>
						<span class="cert-badge"><span class="cert-badge__mark">K3</span> KEMNAKER<br>RI</span>
					</div>
					<div class="footer-badge">
						<span class="footer-badge__label"><?php esc_html_e( 'Tersertifikasi', 'fresh-consultant' ); ?></span>
						<span class="cert-badge cert-badge--round">BNSP</span>
						<span class="cert-badge cert-badge--round">LSP</span>
					</div>
				</div>
			</div>

			<div class="footer-nav">
				<h2 class="footer-heading"><?php esc_html_e( 'Navigasi', 'fresh-consultant' ); ?></h2>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'menu_class'     => 'footer-menu',
						'fallback_cb'    => 'fc_footer_menu_fallback',
						'depth'          => 1,
					)
				);
				?>
			</div>

			<div class="footer-help">
				<h2 class="footer-heading"><?php esc_html_e( 'Butuh bantuan?', 'fresh-consultant' ); ?></h2>

				<ul class="footer-contact">
					<li>
						<span class="footer-contact__icon"><?php echo fc_icon( 'phone', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<span>
							<a href="tel:<?php echo esc_attr( preg_replace( '/\D/', '', fc_option( 'phone_link' ) ) ); ?>"><?php echo esc_html( fc_option( 'phone' ) ); ?></a>
							<small><?php esc_html_e( 'Telepon / WhatsApp', 'fresh-consultant' ); ?></small>
						</span>
					</li>
					<li>
						<span class="footer-contact__icon"><?php echo fc_icon( 'mail', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<span>
							<a href="mailto:<?php echo esc_attr( fc_option( 'email' ) ); ?>"><?php echo esc_html( fc_option( 'email' ) ); ?></a>
							<small><?php esc_html_e( 'Email', 'fresh-consultant' ); ?></small>
						</span>
					</li>
				</ul>
			</div>
		</div>

		<div class="footer-bottom">
			<p class="footer-copyright">
				<?php
				printf(
					/* translators: 1: current year, 2: company name. */
					esc_html__( 'Copyright %1$s. %2$s', 'fresh-consultant' ),
					esc_html( gmdate( 'Y' ) ),
					esc_html( fc_option( 'company_name' ) )
				);
				?>
			</p>
			<?php fc_social_links(); ?>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
