<?php
/**
 * 404 page.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<section class="error-page">
	<div class="container container--narrow">
		<p class="error-page__code" aria-hidden="true">404</p>
		<h1 class="error-page__title"><?php esc_html_e( 'Halaman tidak ditemukan', 'fresh-consultant' ); ?></h1>
		<p class="error-page__lead"><?php esc_html_e( 'Tautan yang Anda buka mungkin sudah dipindahkan atau tidak pernah ada. Mari kembali ke jalur yang tepat.', 'fresh-consultant' ); ?></p>
		<div class="error-page__actions">
			<a class="btn btn--primary" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Kembali ke Beranda', 'fresh-consultant' ); ?></a>
			<a class="btn btn--ghost" href="<?php echo esc_url( get_post_type_archive_link( 'pelatihan' ) ); ?>"><?php esc_html_e( 'Telusuri Pelatihan', 'fresh-consultant' ); ?></a>
		</div>
	</div>
</section>
<?php
get_footer();
