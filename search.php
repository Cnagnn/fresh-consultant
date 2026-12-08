<?php
/**
 * Search results.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<section class="page-hero page-hero--simple">
	<div class="container">
		<?php fc_breadcrumbs(); ?>
		<p class="eyebrow"><?php esc_html_e( 'Pencarian', 'fresh-consultant' ); ?></p>
		<h1 class="page-hero__title">
			<?php
			printf(
				/* translators: %s: search query. */
				esc_html__( 'Hasil untuk “%s”', 'fresh-consultant' ),
				esc_html( get_search_query() )
			);
			?>
		</h1>
		<p class="page-hero__lead">
			<?php
			$found = (int) $GLOBALS['wp_query']->found_posts;
			/* translators: %s: result count. */
			printf( esc_html( _n( '%s hasil ditemukan.', '%s hasil ditemukan.', $found, 'fresh-consultant' ) ), esc_html( number_format_i18n( $found ) ) );
			?>
		</p>
	</div>
</section>

<section class="section section--archive">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="post-grid">
				<?php
				$training_index = 0;
				while ( have_posts() ) :
					the_post();

					if ( 'pelatihan' === get_post_type() ) {
						get_template_part(
							'template-parts/card',
							'pelatihan',
							array(
								'index' => $training_index,
							)
						);
						$training_index++;
					} else {
						get_template_part( 'template-parts/card', 'post' );
					}
				endwhile;
				?>
			</div>
			<?php fc_pagination(); ?>
		<?php else : ?>
			<div class="empty-state empty-state--boxed">
				<span class="empty-state__icon"><?php echo fc_icon( 'search', 28 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<h2><?php esc_html_e( 'Tidak ada hasil', 'fresh-consultant' ); ?></h2>
				<p><?php esc_html_e( 'Coba kata kunci yang lebih umum atau telusuri katalog pelatihan kami.', 'fresh-consultant' ); ?></p>
				<a class="btn btn--primary" href="<?php echo esc_url( get_post_type_archive_link( 'pelatihan' ) ); ?>"><?php esc_html_e( 'Lihat Semua Pelatihan', 'fresh-consultant' ); ?></a>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
