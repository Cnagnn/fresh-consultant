<?php
/**
 * The header.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
	<script>document.documentElement.classList.add('js');</script>
</head>

<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e( 'Lewati ke konten utama', 'fresh-consultant' ); ?></a>

<header id="masthead" class="site-header <?php echo is_front_page() ? 'site-header--overlay' : 'site-header--solid'; ?>">
	<div class="container site-header__inner">
		<?php fc_site_logo( is_front_page() ? 'light' : 'dark' ); ?>

		<nav id="site-navigation" class="primary-nav" aria-label="<?php esc_attr_e( 'Navigasi utama', 'fresh-consultant' ); ?>">
			<button class="nav-close js-nav-close" type="button" aria-label="<?php esc_attr_e( 'Tutup menu', 'fresh-consultant' ); ?>">
				<?php echo fc_icon( 'close', 22 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>

			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'menu',
					'fallback_cb'    => 'fc_menu_fallback',
					'depth'          => 2,
				)
			);
			?>

			<a class="btn btn--primary nav-cta" href="<?php echo esc_url( fc_contact_url() ); ?>"><?php esc_html_e( 'Hubungi Kami', 'fresh-consultant' ); ?></a>
			<a class="nav-phone" href="tel:<?php echo esc_attr( preg_replace( '/\D/', '', fc_option( 'phone_link' ) ) ); ?>">
				<?php echo fc_icon( 'phone', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php echo esc_html( fc_option( 'phone' ) ); ?>
			</a>
		</nav>

		<div class="header-actions">
			<button class="icon-btn js-search-toggle" type="button" aria-expanded="false" aria-controls="header-search" aria-label="<?php esc_attr_e( 'Buka pencarian', 'fresh-consultant' ); ?>">
				<?php echo fc_icon( 'search', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>

			<a class="btn btn--primary header-cta" href="<?php echo esc_url( fc_contact_url() ); ?>"><?php esc_html_e( 'Hubungi Kami', 'fresh-consultant' ); ?></a>

			<button class="nav-toggle js-nav-toggle" type="button" aria-expanded="false" aria-controls="site-navigation" aria-label="<?php esc_attr_e( 'Buka menu', 'fresh-consultant' ); ?>">
				<?php echo fc_icon( 'menu', 24 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>
		</div>
	</div>

	<div id="header-search" class="header-search" hidden>
		<div class="container">
			<form class="header-search__form" role="search" method="get" action="<?php echo esc_url( get_post_type_archive_link( 'pelatihan' ) ); ?>">
				<input type="hidden" name="post_type" value="pelatihan">
				<label class="screen-reader-text" for="header-search-input"><?php esc_html_e( 'Cari pelatihan', 'fresh-consultant' ); ?></label>
				<span class="header-search__icon"><?php echo fc_icon( 'search', 20 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<input id="header-search-input" type="search" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Cari pelatihan atau kualifikasi…', 'fresh-consultant' ); ?>">
				<button class="btn btn--primary" type="submit"><?php esc_html_e( 'Cari', 'fresh-consultant' ); ?></button>
			</form>
		</div>
	</div>
</header>

<div class="nav-backdrop" hidden></div>

<main id="main" class="site-main">
