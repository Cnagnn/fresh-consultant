<?php
/**
 * Shared training archive content.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( is_tax( 'tipe_pelatihan' ) ) {
	$title       = single_term_title( '', false );
	$description = term_description();
	$eyebrow     = __( 'Katalog Pelatihan', 'fresh-consultant' );
} else {
	$title       = __( 'Pelatihan & Sertifikasi', 'fresh-consultant' );
	$description = '<p>' . esc_html__( 'Temukan program pelatihan yang sesuai dengan kebutuhan tim dan standar kompetensi di industri Anda.', 'fresh-consultant' ) . '</p>';
	$eyebrow     = __( 'Katalog Pelatihan', 'fresh-consultant' );
}

if ( isset( $_GET['s'] ) && '' !== trim( (string) wp_unslash( $_GET['s'] ) ) ) {
	/* translators: %s: search term. */
	$title = sprintf( __( 'Hasil pencarian: %s', 'fresh-consultant' ), sanitize_text_field( wp_unslash( $_GET['s'] ) ) );
}

$has_filters = isset( $_GET['s'] ) || isset( $_GET['metode'] ) || isset( $_GET['lokasi'] ) || isset( $_GET['tipe'] ) || isset( $_GET['orderby'] );
?>

<section class="page-hero page-hero--archive">
	<div class="container">
		<?php fc_breadcrumbs(); ?>
		<p class="eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
		<h1 class="page-hero__title"><?php echo esc_html( $title ); ?></h1>
		<div class="page-hero__desc"><?php echo wp_kses_post( $description ); ?></div>
	</div>
</section>

<section class="section section--archive">
	<div class="container">
		<?php get_template_part( 'template-parts/search', 'pelatihan', array( 'compact' => true ) ); ?>

		<div class="archive-toolbar">
			<p class="archive-count">
				<?php
				$found = (int) $GLOBALS['wp_query']->found_posts;
				/* translators: %s: number of trainings. */
				printf( esc_html( _n( '%s pelatihan ditemukan', '%s pelatihan ditemukan', $found, 'fresh-consultant' ) ), esc_html( number_format_i18n( $found ) ) );
				?>
			</p>
			<?php if ( $has_filters ) : ?>
				<a class="link-reset" href="<?php echo esc_url( get_post_type_archive_link( 'pelatihan' ) ); ?>"><?php echo fc_icon( 'close', 14 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><?php esc_html_e( 'Hapus filter', 'fresh-consultant' ); ?></a>
			<?php endif; ?>
		</div>

		<?php if ( have_posts() ) : ?>
			<div class="card-grid card-grid--archive">
				<?php
				$index = 0;
				while ( have_posts() ) :
					the_post();
					get_template_part(
						'template-parts/card',
						'pelatihan',
						array(
							'index' => $index,
						)
					);
					$index++;
				endwhile;
				?>
			</div>

			<?php fc_pagination(); ?>
		<?php else : ?>
			<div class="empty-state empty-state--boxed">
				<span class="empty-state__icon"><?php echo fc_icon( 'search', 28 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<h2><?php esc_html_e( 'Pelatihan tidak ditemukan', 'fresh-consultant' ); ?></h2>
				<p><?php esc_html_e( 'Coba kata kunci lain atau hapus beberapa filter untuk melihat pilihan yang lebih luas.', 'fresh-consultant' ); ?></p>
				<a class="btn btn--primary" href="<?php echo esc_url( get_post_type_archive_link( 'pelatihan' ) ); ?>"><?php esc_html_e( 'Lihat Semua Pelatihan', 'fresh-consultant' ); ?></a>
			</div>
		<?php endif; ?>
	</div>
</section>
