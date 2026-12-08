<?php
/**
 * Blog index.
 *
 * @package Fresh_Consultant
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();

$blog_page_id = (int) get_option( 'page_for_posts' );
$blog_title   = $blog_page_id ? get_the_title( $blog_page_id ) : __( 'Artikel & Wawasan', 'fresh-consultant' );
?>
<section class="page-hero page-hero--simple">
	<div class="container">
		<?php fc_breadcrumbs(); ?>
		<p class="eyebrow"><?php esc_html_e( 'Informasi & Inspirasi', 'fresh-consultant' ); ?></p>
		<h1 class="page-hero__title"><?php echo esc_html( $blog_title ); ?></h1>
		<p class="page-hero__lead"><?php esc_html_e( 'Wawasan seputar keselamatan kerja, pengembangan kompetensi, dan kabar terbaru dari FRESH Consultant.', 'fresh-consultant' ); ?></p>
	</div>
</section>

<section class="section section--archive">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="post-grid">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/card', 'post' );
				endwhile;
				?>
			</div>
			<?php fc_pagination(); ?>
		<?php else : ?>
			<div class="empty-state empty-state--boxed">
				<h2><?php esc_html_e( 'Belum ada artikel', 'fresh-consultant' ); ?></h2>
				<p><?php esc_html_e( 'Konten akan segera hadir. Silakan kembali lagi nanti.', 'fresh-consultant' ); ?></p>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php
get_footer();
